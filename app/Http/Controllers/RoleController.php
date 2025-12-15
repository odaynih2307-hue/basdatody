<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    public function index()
    {
        $role = DB::select('SELECT * FROM view_role_all');
        return view('role.index', compact('role'));
    }

    public function create()
    {
        return view('role.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_role' => 'required|max:50'
        ]);

        DB::insert("INSERT INTO Role (nama_role) VALUES (?)", [
            $request->nama_role
        ]);

        return redirect()->route('role.index')->with('success', 'Role berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $role = DB::select("SELECT * FROM Role WHERE idrole = ?", [$id]);

        if (!$role) {
            abort(404);
        }

        return view('role.edit', ['role' => $role[0]]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_role' => 'required|max:50'
        ]);

        DB::update("UPDATE Role SET nama_role = ? WHERE idrole = ?", [
            $request->nama_role,
            $id
        ]);

        return redirect()->route('role.index')->with('success', 'Role berhasil diperbarui!');
    }

    public function delete($id)
    {
        DB::delete("DELETE FROM Role WHERE idrole = ?", [$id]);

        return redirect()->route('role.index')->with('success', 'Role berhasil dihapus!');
    }
}
