<?php

namespace App\Http\Controllers\Salesadm;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AkunController extends Controller
{
    public function edit()
    {
        return view('salesadm.akun');
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        
        $data = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'foto_profil' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ]);

        // Update nama dan email
        $user->name = $data['nama_lengkap'];
        $user->email = $data['email'];
        $user->no_hp = $data['no_hp'];

        // Handle foto profil upload
        if ($request->hasFile('foto_profil')) {
            $image = $request->file('foto_profil');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('storage/foto_profil'), $imageName);
            
            // Delete old photo if exists
            if ($user->foto_profil && file_exists(public_path('storage/' . $user->foto_profil))) {
                unlink(public_path('storage/' . $user->foto_profil));
            }
            
            $user->foto_profil = 'foto_profil/' . $imageName;
        }

        $user->save();

        return redirect()->route('salesadm.akun')->with('success', 'Data akun berhasil diperbarui!');
    }
}
