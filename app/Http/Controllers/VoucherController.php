<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    // gets all vouchers and shows them in the table
    public function index()
    {
        $vouchers = Voucher::all();
        return view('radit_vouchers.index', compact('vouchers'));
    }

    //creates new voucher
    public function create()
    {
        return view('radit_vouchers.form');
    }

    //creates new voucher
    public function store(Request $request)
    {
        Voucher::create($request->all());
        return redirect()->route('vouchers.index');
    }

    
    public function edit(Voucher $voucher)
    {
        return view('radit_vouchers.form', compact('voucher'));
    }

    
    public function update(Request $request, Voucher $voucher)
    {
        $voucher->update($request->all());
        return redirect()->route('vouchers.index');
    }

    public function destroy(Voucher $voucher)
    {
        $voucher->delete();
        return redirect()->route('vouchers.index');
    }
}