<?php

namespace App\Http\Controllers\Salesadm;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Kategori;

class PlanBeatsController extends Controller
{
    public function index()
    {
        $produks = Produk::with('kategori')->orderBy('nama')->get();
        
        // If no products in database, provide dummy data for testing
        if ($produks->isEmpty()) {
            $dummyProduks = collect([
                (object)['nama' => 'Paket Premium', 'kategori' => (object)['nama' => 'Enterprise']],
                (object)['nama' => 'Paket Standar', 'kategori' => (object)['nama' => 'Professional']],
                (object)['nama' => 'Paket Basic', 'kategori' => (object)['nama' => 'Starter']],
                (object)['nama' => 'Add-on Service', 'kategori' => (object)['nama' => 'Additional']],
                (object)['nama' => 'Custom Solution', 'kategori' => (object)['nama' => 'Custom']],
            ]);
            $produks = $dummyProduks;
        }
        
        $kategoris = Kategori::orderBy('nama')->get();
        
        // If no categories in database, provide dummy data
        if ($kategoris->isEmpty()) {
            $dummyKategoris = collect([
                (object)['nama' => 'Enterprise'],
                (object)['nama' => 'Professional'],
                (object)['nama' => 'Starter'],
                (object)['nama' => 'Additional'],
                (object)['nama' => 'Custom'],
            ]);
            $kategoris = $dummyKategoris;
        }
        
        return view('salesadm.planbeats', compact('produks', 'kategoris'));
    }
}
