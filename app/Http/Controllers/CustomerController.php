<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::all();
        return view('customers.index', compact('customers'));
    }

    public function store(Request $request)
    {
        Customer::create($request->except('_token'));
        return redirect()->back();
    }

   
   
    public function destroy($id)
    {
        Customer::find($id)->delete();
        return redirect()->back();
    }
}
