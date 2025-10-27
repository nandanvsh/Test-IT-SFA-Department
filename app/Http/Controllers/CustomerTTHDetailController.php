<?php

namespace App\Http\Controllers;

use App\Models\CustomerTTHDetail;
use Illuminate\Http\Request;

class CustomerTTHDetailController extends Controller
{
    public function store(Request $request)
    {
        $d = CustomerTTHDetail::create([
            'TTHNo' => $request->TTHNo,
            'TTOTTPNo' => $request->TTOTTPNo,
            'Jenis' => $request->Jenis,
            'Qty' => $request->Qty,
            'Unit' => strtolower($request->Jenis) == 'emas' ? 'Buah' : 'Lembar'
        ]);
        return back()->with('success','Detail hadiah berhasil ditambahkan!');
    }

    

    // public function update(Request $request, $id)
    // {
    //     $detail = CustomerTTHDetail::findOrFail($id);

    //     $detail->Jenis = $request->Jenis;
    //     $detail->Qty = $request->Qty;
    //     $detail->Unit = strtolower($request->Jenis) == 'emas' ? 'Buah' : 'Lembar';
    //     $detail->save();

    //     return back()->with('success', 'Detail hadiah berhasil diperbarui.');
    // }

public function update(Request $request, $id)
{
    $request->validate([
        'Jenis' => 'required|in:Emas,Voucher',
        'Qty' => 'required|integer|min:1',
    ]);

    $detail = CustomerTTHDetail::findOrFail($id);

    $unit = strtolower($request->Jenis) == 'emas' ? 'Buah' : 'Lembar';

    $detail->update([
        'Jenis' => $request->Jenis,
        'Qty' => $request->Qty,
        'Unit' => $unit,
    ]);

    return redirect()->back()->with('success', 'Detail TTH berhasil diperbarui!');
}

public function destroy($id)
{
    CustomerTTHDetail::findOrFail($id)->delete();
    return redirect()->back()->with('success', 'Detail TTH berhasil dihapus!');
}
}
