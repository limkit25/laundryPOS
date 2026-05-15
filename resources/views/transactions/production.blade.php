@extends('layouts.app')
@section('title', 'Order Produksi - SYSDOS DRY')
@section('content')
<h1 class="h3 mb-3"><strong>Order</strong> Produksi</h1>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header pb-0">
                <ul class="nav nav-tabs card-header-tabs" id="productionTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link {{ $status == 'Received' ? 'active' : '' }}" href="{{ route('transactions.production', ['status' => 'Received']) }}">
                            Antrian <span class="badge bg-danger ms-1">{{ $counts['Received'] }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $status == 'Production' ? 'active' : '' }}" href="{{ route('transactions.production', ['status' => 'Production']) }}">
                            Proses <span class="badge bg-warning ms-1">{{ $counts['Production'] }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $status == 'Finished' ? 'active' : '' }}" href="{{ route('transactions.production', ['status' => 'Finished']) }}">
                            Selesai <span class="badge bg-success ms-1">{{ $counts['Finished'] }}</span>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No. Nota</th>
                                <th>Outlet</th>
                                <th>Pelanggan</th>
                                <th>Layanan</th>
                                <th>Deadline</th>
                                <th>Status Bayar</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transactions as $trx)
                            <tr>
                                <td><strong>#{{ $trx->invoice_number }}</strong></td>
                                <td>{{ $trx->outlet->name ?? '-' }}</td>
                                <td>
                                    <div>{{ $trx->customer_name }}</div>
                                    <small class="text-muted">{{ $trx->customer_phone }}</small>
                                </td>
                                <td>
                                    @foreach($trx->items as $item)
                                        <div class="small">- {{ $item->service->name }} ({{ $item->quantity }} {{ $item->unit }})</div>
                                    @endforeach
                                </td>
                                <td>
                                    @if($trx->estimation_date)
                                        <span class="text-{{ \Carbon\Carbon::parse($trx->estimation_date)->isPast() ? 'danger' : 'dark' }}">
                                            {{ \Carbon\Carbon::parse($trx->estimation_date)->format('d/m/Y H:i') }}
                                        </span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $trx->payment_status == 'Paid' ? 'bg-success' : 'bg-danger' }}">
                                        {{ $trx->payment_status }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('transactions.show', $trx->id) }}" class="btn btn-sm btn-primary">Detail</a>
                                </td>
                            </tr>
                            @endforeach
                            @if($transactions->isEmpty())
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="align-middle me-2" data-feather="info"></i> Tidak ada pesanan di tahap ini.
                                    </div>
                                </td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    {{ $transactions->appends(['status' => $status])->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
