<?php

namespace App\Http\Controllers\Salesadm;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CustomerBarang;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = CustomerBarang::latest()->paginate(10);
        return view('salesadm.customer.index', compact('customers'));
    }

    public function create()
    {
        return view('salesadm.customer.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'foto_barang' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'jumlah_barang' => 'required|integer|min:1',
            'harga' => 'required|numeric|min:0',
        ]);

        // Handle file upload
        if ($request->hasFile('foto_barang')) {
            $image = $request->file('foto_barang');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('storage/customer_barang'), $imageName);
            
            // Save to database
            CustomerBarang::create([
                'nama_barang' => $request->nama_barang,
                'foto_barang' => 'customer_barang/' . $imageName,
                'jumlah_barang' => $request->jumlah_barang,
                'harga' => $request->harga,
            ]);
        }

        return redirect()->route('salesadm.customer.index')
            ->with('success', 'Data barang berhasil ditambahkan!');
    }
}
