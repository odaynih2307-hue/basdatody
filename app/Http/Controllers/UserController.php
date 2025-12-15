<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        $user = DB::select('SELECT * FROM view_user_all');
        return view('user.index', compact('user'));
    }

    public function create()
{
    $role = DB::select('SELECT * FROM view_role_all');
    return view('user.create', compact('role'));
}

public function store(Request $req)
{
    DB::insert("INSERT INTO User (username, password, idrole) VALUES (?, ?, ?)", [
        $req->username,
        $req->password,
        $req->idrole
    ]);

    return redirect('user')->with('success', 'User berhasil ditambahkan!');
}

public function edit($id)
{
    $user = DB::selectOne('SELECT * FROM User WHERE iduser = ?', [$id]);
    $role = DB::select('SELECT * FROM view_role_all');
    return view('user.edit', compact('user', 'role'));
}

public function update(Request $req, $id)
{
    DB::update("UPDATE User SET username=?, password=?, idrole=? WHERE iduser=?", [
        $req->username,
        $req->password,
        $req->idrole,
        $id
    ]);

    return redirect('user')->with('success', 'User berhasil diperbarui!');
}

public function delete($id)
{
    DB::delete("DELETE FROM User WHERE iduser=?", [$id]);
    return redirect('user')->with('success', 'User berhasil dihapus!');
}

}
