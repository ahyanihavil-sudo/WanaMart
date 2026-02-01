<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CustomerController extends Controller
{
    public function create()
    {
        return view('customer.register');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','max:255','unique:customers,email'],
            'password' => ['required','string','min:6','confirmed'],
            'phone' => ['nullable','string','max:50'],
            'address' => ['nullable','string','max:255'],
        ]);
        $data['password'] = Hash::make($data['password']);
        Customer::create($data);
        return redirect()->route('market.index')->with('status','Registrasi berhasil, silakan login.');
    }
}
