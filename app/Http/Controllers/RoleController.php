<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Roles;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $roles = Roles::paginate(10); // 10 items per page
        if ($request->ajax()) {
            return view('tabel_roles', compact('roles'))->render();
        }
        return view('role', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'role' => 'required|string|max:255|unique:roles,role',
        ]);

        $role = \App\Models\Roles::create([
            'role' => $request->role,
        ]);

        if($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Role berhasil ditambahkan',
                'data' => $role
            ]);
        }

        return redirect()->route('roles.index')->with('success', 'Role berhasil ditambahkan');
    }
    public function update(Request $request, $id)
    {
        $role = \App\Models\Roles::findOrFail($id);
        $role->role = $request->role;
        $role->save();
        return response()->json(['success' => true]);
    }
    public function destroy($id)
    {
        try {
            $role = \App\Models\Roles::findOrFail($id);
            $role->delete();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal menghapus role'], 500);
        }
    }
}
