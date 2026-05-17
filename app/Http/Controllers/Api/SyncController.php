<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Outlet;
use App\Models\Service;
use App\Models\MembershipPackage;
use App\Models\Member;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;

class SyncController extends Controller
{
    private function validateToken(Request $request)
    {
        // Cek apakah request datang dari User yang terautentikasi (via Sanctum)
        if ($user = auth('sanctum')->user()) {
            if ($user->role === 'superadmin') {
                // Superadmin bisa mengakses semua outlet, ambil dari header X-Outlet-ID jika ada
                $outletId = $request->header('X-Outlet-ID');
                return $outletId ? Outlet::find($outletId) : Outlet::first();
            }
            
            // Manager atau Kasir hanya bisa akses outlet yang ditugaskan ke mereka
            $outletId = $request->header('X-Outlet-ID');
            if ($outletId) {
                return $user->outlets()->where('outlets.id', $outletId)->first();
            }
            return $user->outlets()->first();
        }

        // Fallback: Gunakan Access Token Outlet (cara lama)
        $token = $request->bearerToken();
        if (!$token) return null;
        return Outlet::where('access_token', $token)->first();
    }

    public function getMasterData(Request $request)
    {
        $outlet = $this->validateToken($request);
        if (!$outlet) return response()->json(['message' => 'Unauthorized'], 401);

        // Auto-Heal Migrations
        if (!\Illuminate\Support\Facades\Schema::hasTable('payment_methods') || !\Illuminate\Support\Facades\Schema::hasTable('vouchers') || !\Illuminate\Support\Facades\Schema::hasColumn('transactions', 'discount')) {
            \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        }

        return response()->json([
            'outlet' => $outlet,
            'services' => Service::whereHas('outlets', function($q) use ($outlet) {
                $q->where('outlets.id', $outlet->id);
            })->get(),
            'membership_packages' => MembershipPackage::whereHas('outlets', function($q) use ($outlet) {
                $q->where('outlets.id', $outlet->id);
            })->get(),
            'members' => Member::all(),
            'payment_methods' => \App\Models\PaymentMethod::where('is_active', true)->where(function($q) use ($outlet) {
                $q->whereNull('outlet_id')->orWhere('outlet_id', $outlet->id);
            })->get(),
            'vouchers' => \App\Models\Voucher::where('is_active', true)->where(function($q) use ($outlet) {
                $q->whereNull('outlet_id')->orWhere('outlet_id', $outlet->id);
            })->get(),
            'transactions' => Transaction::where('outlet_id', $outlet->id)->latest()->take(100)->get(),
        ]);
    }

    public function updateOutlet(Request $request)
    {
        $outlet = $this->validateToken($request);
        if (!$outlet) return response()->json(['message' => 'Unauthorized'], 401);

        $data = $request->all();
        $outlet->update([
            'name' => $data['name'],
            'address' => $data['address'],
            'phone' => $data['phone'],
        ]);

        return response()->json(['message' => 'Outlet updated', 'outlet' => $outlet]);
    }

    public function uploadService(Request $request)
    {
        $outlet = $this->validateToken($request);
        if (!$outlet) return response()->json(['message' => 'Unauthorized'], 401);

        $services = $request->all();
        foreach ($services as $s) {
            $service = Service::updateOrCreate(
                ['name' => $s['name'], 'category' => $s['category'] ?? 'Lainnya', 'unit' => $s['unit'] ?? 'Kg'],
                ['price' => $s['price']]
            );
            
            // Link to this outlet if not already linked
            if (!$service->outlets()->where('outlets.id', $outlet->id)->exists()) {
                $service->outlets()->attach($outlet->id);
            }
        }

        return response()->json(['message' => 'Services synced']);
    }

    public function uploadTransaction(Request $request)
    {
        $outlet = $this->validateToken($request);
        if (!$outlet) return response()->json(['message' => 'Unauthorized'], 401);

        $data = $request->all();

        try {
            // Auto-heal column if missing
            if (!\Illuminate\Support\Facades\Schema::hasColumn('transactions', 'intake_image_path')) {
                \Illuminate\Support\Facades\Schema::table('transactions', function ($table) {
                    $table->string('intake_image_path')->nullable()->after('proof_image_path');
                });
            }

            return DB::transaction(function () use ($data, $outlet) {
                $transaction = Transaction::updateOrCreate(
                    ['invoice_number' => $data['invoice_number']],
                    [
                        'outlet_id' => $outlet->id,
                        'customer_name' => $data['customer_name'] ?? 'Pelanggan',
                        'customer_phone' => $data['customer_phone'],
                        'total_amount' => $data['total_amount'] ?? 0,
                        'discount' => $data['discount'] ?? 0,
                        'voucher_code' => $data['voucher_code'] ?? null,
                        'payment_status' => $data['payment_status'] ?? 'Unpaid',
                        'payment_method' => $data['payment_method'] ?? 'Tunai',
                        'order_status' => $data['order_status'] ?? 'Received',
                        'proof_image_path' => $data['proof_image_path'] ?? null,
                        'intake_image_path' => $data['intake_image_path'] ?? null,
                        'created_at' => $data['created_at'] ?? now(),
                    ]
                );

                if (isset($data['items'])) {
                    $transaction->items()->delete();
                    
                    foreach ($data['items'] as $item) {
                        // Pastikan service_id valid di database MySQL
                        $serviceExists = Service::find($item['service_id']);
                        if ($serviceExists) {
                            $transaction->items()->create([
                                'service_id' => $item['service_id'],
                                'qty' => $item['qty'] ?? 1,
                                'subtotal' => $item['subtotal'] ?? 0,
                            ]);
                        } else {
                            Log::warning("Service ID {$item['service_id']} not found in MySQL. Skipping item.");
                        }
                    }
                }

                return response()->json(['message' => 'Transaction synced', 'id' => $transaction->id]);
            });
        } catch (\Exception $e) {
            Log::error("Sync Error: " . $e->getMessage());
            return response()->json(['message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    public function uploadProofImage(Request $request)
    {
        $outlet = $this->validateToken($request);
        if (!$outlet) return response()->json(['message' => 'Unauthorized'], 401);

        $request->validate([
            'invoice_number' => 'required',
            'image' => 'required|image|max:5120', // Max 5MB
        ]);

        $transaction = Transaction::where('invoice_number', $request->invoice_number)
            ->where('outlet_id', $outlet->id)
            ->first();

        if (!$transaction) {
            return response()->json(['message' => 'Transaction not found'], 404);
        }

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = $request->invoice_number . '_' . time() . '.' . $file->getClientOriginalExtension();
            
            // Pastikan folder public/proofs ada
            if (!File::exists(public_path('proofs'))) {
                File::makeDirectory(public_path('proofs'), 0755, true);
            }
            
            // Simpan langsung ke folder public untuk menghindari masalah symlink
            $file->move(public_path('proofs'), $filename);
            
            // Update transaction with the public path
            $transaction->proof_image_path = 'proofs/' . $filename;
            $transaction->save();

            return response()->json([
                'message' => 'Proof image uploaded successfully',
                'url' => asset($transaction->proof_image_path)
            ]);
        }

        return response()->json(['message' => 'No image provided'], 400);
    }

    public function uploadIntakeImage(Request $request)
    {
        $outlet = $this->validateToken($request);
        if (!$outlet) return response()->json(['message' => 'Unauthorized'], 401);

        $request->validate([
            'invoice_number' => 'required',
            'image' => 'required|image|max:5120', // Max 5MB
        ]);

        // Auto-heal column if missing
        if (!\Illuminate\Support\Facades\Schema::hasColumn('transactions', 'intake_image_path')) {
            \Illuminate\Support\Facades\Schema::table('transactions', function ($table) {
                $table->string('intake_image_path')->nullable()->after('proof_image_path');
            });
        }

        $transaction = Transaction::where('invoice_number', $request->invoice_number)
            ->where('outlet_id', $outlet->id)
            ->first();

        if (!$transaction) {
            return response()->json(['message' => 'Transaction not found'], 404);
        }

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = $request->invoice_number . '_' . time() . '.' . $file->getClientOriginalExtension();
            
            // Pastikan folder public/intakes ada
            if (!\Illuminate\Support\Facades\File::exists(public_path('intakes'))) {
                \Illuminate\Support\Facades\File::makeDirectory(public_path('intakes'), 0755, true);
            }
            
            // Simpan langsung ke folder public untuk menghindari masalah symlink
            $file->move(public_path('intakes'), $filename);
            
            // Update transaction with the public path
            $transaction->intake_image_path = 'intakes/' . $filename;
            $transaction->save();

            return response()->json([
                'message' => 'Intake image uploaded successfully',
                'url' => asset($transaction->intake_image_path)
            ]);
        }

        return response()->json(['message' => 'No image provided'], 400);
    }

    public function uploadMember(Request $request)
    {
        $outlet = $this->validateToken($request);
        if (!$outlet) return response()->json(['message' => 'Unauthorized'], 401);

        $data = $request->all();
        $member = Member::updateOrCreate(
            ['phone' => $data['phone']],
            [
                'name' => $data['name'],
                'address' => $data['address'] ?? null,
                'balance_kiloan' => $data['balance_kiloan'] ?? 0,
                'balance_satuan' => $data['balance_satuan'] ?? 0,
            ]
        );

        return response()->json(['message' => 'Member synced', 'id' => $member->id]);
    }

    public function uploadExpense(Request $request)
    {
        $outlet = $this->validateToken($request);
        if (!$outlet) return response()->json(['message' => 'Unauthorized'], 401);

        $data = $request->all();
        $expense = \App\Models\Expense::create([
            'outlet_id' => $outlet->id,
            'category' => $data['category'],
            'amount' => $data['amount'],
            'notes' => $data['notes'] ?? null,
            'date' => $data['date'] ?? now()->toDateString(),
        ]);

        return response()->json(['message' => 'Expense synced', 'id' => $expense->id]);
    }

    public function uploadShift(Request $request)
    {
        $outlet = $this->validateToken($request);
        if (!$outlet) return response()->json(['message' => 'Unauthorized'], 401);

        if (!\Illuminate\Support\Facades\Schema::hasTable('cashier_shifts')) {
            \Illuminate\Support\Facades\Schema::create('cashier_shifts', function ($table) {
                $table->id();
                $table->unsignedBigInteger('outlet_id')->nullable();
                $table->string('cashier_name');
                $table->dateTime('start_time');
                $table->dateTime('end_time')->nullable();
                $table->decimal('starting_cash', 15, 2);
                $table->decimal('sold_cash', 15, 2)->default(0.00);
                $table->decimal('sold_non_cash', 15, 2)->default(0.00);
                $table->decimal('expected_closing_cash', 15, 2)->default(0.00);
                $table->decimal('actual_closing_cash', 15, 2)->nullable();
                $table->decimal('difference', 15, 2)->nullable();
                $table->text('notes')->nullable();
                $table->string('status')->default('open');
                $table->timestamps();
            });
        }

        $data = $request->all();
        
        $shift = \App\Models\CashierShift::updateOrCreate(
            [
                'outlet_id' => $outlet->id,
                'cashier_name' => $data['cashier_name'],
                'start_time' => $data['start_time'],
            ],
            [
                'end_time' => $data['end_time'] ?? null,
                'starting_cash' => $data['starting_cash'] ?? 0,
                'sold_cash' => $data['sold_cash'] ?? 0,
                'sold_non_cash' => $data['sold_non_cash'] ?? 0,
                'expected_closing_cash' => $data['expected_closing_cash'] ?? 0,
                'actual_closing_cash' => $data['actual_closing_cash'] ?? null,
                'difference' => $data['difference'] ?? null,
                'notes' => $data['notes'] ?? null,
                'status' => $data['status'] ?? 'open',
            ]
        );

        return response()->json(['message' => 'Shift synced', 'id' => $shift->id]);
    }
}
