<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::with('parent')
            ->orderBy('location')
            ->orderBy('parent_id')
            ->orderBy('order_no')
            ->paginate(15);
        $parents = Menu::orderBy('title')->get();
        return view('admin.menu.index', compact('menus','parents'));
    }

    public function create()
    {
        $parents = Menu::orderBy('title')->get();
        return view('admin.menu.create', compact('parents'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required','string','max:255'],
            'url' => ['nullable','string','max:255'],
            'target' => ['nullable','in:_self,_blank'],
            'order_no' => ['nullable','integer','min:0'],
            'is_active' => ['nullable','boolean'],
            'location' => ['required','in:market,admin'],
            'parent_id' => ['nullable','exists:menus,id'],
        ]);
        $data['is_active'] = (bool) ($data['is_active'] ?? false);
        Menu::create($data);
        return redirect()->route('admin.menus.index')->with('status','Menu ditambahkan');
    }

    public function edit(Menu $menu)
    {
        $parents = Menu::where('id','!=',$menu->id)->orderBy('title')->get();
        return view('admin.menu.edit', compact('menu','parents'));
    }

    public function update(Request $request, Menu $menu)
    {
        $data = $request->validate([
            'title' => ['required','string','max:255'],
            'url' => ['nullable','string','max:255'],
            'target' => ['nullable','in:_self,_blank'],
            'order_no' => ['nullable','integer','min:0'],
            'is_active' => ['nullable','boolean'],
            'location' => ['required','in:market,admin'],
            'parent_id' => ['nullable','exists:menus,id'],
        ]);
        $data['is_active'] = (bool) ($data['is_active'] ?? false);
        $menu->update($data);
        return redirect()->route('admin.menus.index')->with('status','Menu diupdate');
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();
        return redirect()->route('admin.menus.index')->with('status','Menu dihapus');
    }
}
