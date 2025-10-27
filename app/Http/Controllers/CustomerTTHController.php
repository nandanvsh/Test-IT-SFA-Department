<?php

namespace App\Http\Controllers;

use App\Models\CustomerTTH;
use App\Models\Customer;
use App\Models\CustomerTTHDetail;
use Illuminate\Http\Request;

class CustomerTTHController extends Controller
{
    public function index()
    {
        $tths = CustomerTTH::with('customer','details')->get();
        return view('tth.index', compact('tths'));
    }

    public function create()
{
    $customers = Customer::all();
    // dd($customers);
    return view('tth.create', compact('customers'));
}

    public function store(Request $request)
{
    $request->validate([
        'TTHNo' => 'required',
        'CustID' => 'required|exists:customers,CustID',
        'details' => 'required|array|min:1',
        'details.*.Jenis' => 'required|string',
        'details.*.Qty' => 'required|integer|min:1',
        'details.*.TTOTTPNo' => 'nullable|string',
    ]);

    // Buat TTH utama
    $tth = CustomerTTH::create([
        'TTHNo' => $request->TTHNo,
        'CustID' => $request->CustID,
        'DocDate' => $request->DocDate ?? now(),
        'SalesID' => $request->SalesID ?? '',
        'TTOTTPNo' => $request->TTOTTPNo ?? '',
    ]);

    foreach ($request->details as $d) {
        CustomerTTHDetail::create([
            'tth_id' => $tth->id, 
            'TTOTTPNo' => $d['TTOTTPNo'] ?? '',
            'Jenis' => $d['Jenis'],
            'Qty' => $d['Qty'],
            'Unit' => str_contains(strtolower($d['Jenis']), 'emas') ? 'Buah' : 'Lembar',
        ]);
    }

    return redirect()->route('tths.index')->with('success', 'TTH berhasil ditambahkan!');
}

    

    public function show($id)
    {
        $tth = CustomerTTH::with('details', 'customer')->findOrFail($id);
        return redirect()->route('tths.show', $tth->id); // ✅ dengan id
        // return view('tth.detail', compact('tth'));
    }

    
    public function destroy($id)
{
    $tth = CustomerTTH::findOrFail($id); 
    $tth->details()->delete(); 
    $tth->delete(); 
    return redirect()->route('tths.index')->with('success','TTH berhasil dihapus');
}

}
