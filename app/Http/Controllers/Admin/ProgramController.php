<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProgramController extends Controller
{
    public function index()
    {
        $programs = Program::latest()->paginate(10);
        return view('admin.program.index', compact('programs'));
    }

    public function create()
    {
        return view('admin.program.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_program' => ['required','string','max:255'],
            'gambar_program' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'mulai_program' => ['nullable','date'],
            'akhir_program' => ['nullable','date','after_or_equal:mulai_program'],
        ]);

        if ($request->hasFile('gambar_program')) {
            $data['gambar_program'] = $request->file('gambar_program')->store('program', 'public');
        }

        Program::create($data);
        return redirect()->route('admin.program.index')->with('status','Program berhasil dibuat');
    }

    public function edit(Program $program)
    {
        return view('admin.program.edit', compact('program'));
    }

    public function update(Request $request, Program $program)
    {
        $data = $request->validate([
            'nama_program' => ['required','string','max:255'],
            'gambar_program' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'mulai_program' => ['nullable','date'],
            'akhir_program' => ['nullable','date','after_or_equal:mulai_program'],
        ]);

        if ($request->hasFile('gambar_program')) {
            if ($program->gambar_program && Storage::disk('public')->exists($program->gambar_program)) {
                Storage::disk('public')->delete($program->gambar_program);
            }
            $data['gambar_program'] = $request->file('gambar_program')->store('program', 'public');
        }

        $program->update($data);
        return redirect()->route('admin.program.index')->with('status','Program berhasil diupdate');
    }

    public function destroy(Program $program)
    {
        if ($program->gambar_program && Storage::disk('public')->exists($program->gambar_program)) {
            Storage::disk('public')->delete($program->gambar_program);
        }
        $program->delete();
        return redirect()->route('admin.program.index')->with('status','Program berhasil dihapus');
    }
}
