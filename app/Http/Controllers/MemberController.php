<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\MembershipPackage;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::all();
        return view('members.index', compact('members'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required', 'phone' => 'required']);
        Member::create($request->all());
        return redirect()->route('members.index')->with('success', 'Member berhasil didaftarkan!');
    }

    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $request->validate(['name' => 'required', 'phone' => 'required']);
        $member->update($request->all());
        return redirect()->route('members.index')->with('success', 'Data member diperbarui!');
    }

    public function destroy(Member $member)
    {
        $member->delete();
        return redirect()->route('members.index')->with('success', 'Member dihapus!');
    }

    public function subscribe(Member $member)
    {
        $packages = MembershipPackage::all();
        return view('members.subscribe', compact('member', 'packages'));
    }

    public function processSubscribe(Request $request, Member $member)
    {
        $request->validate(['package_id' => 'required|exists:membership_packages,id']);
        $package = MembershipPackage::find($request->package_id);

        if ($package->category == 'Kiloan') {
            $member->balance_kiloan += $package->quota;
        } else {
            $member->balance_satuan += $package->quota;
        }
        
        $member->save();

        return redirect()->route('members.index')->with('success', "Member {$member->name} berhasil berlangganan paket {$package->name}!");
    }
}
