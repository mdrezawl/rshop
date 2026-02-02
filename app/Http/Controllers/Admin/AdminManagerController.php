<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminManagerController extends Controller
{
    public function index()
    {
        // Only super admin can manage managers
        if (! auth()->guard('admin')->user()->is_super_admin) {
            abort(403);
        }

        $admins = \App\Models\Admin::where('is_super_admin', false)->latest()->paginate(10);

        return view('admin.managers.index', compact('admins'));
    }

    public function create()
    {
        if (! auth()->guard('admin')->user()->is_super_admin) {
            abort(403);
        }

        return view('admin.managers.create');
    }

    public function store(Request $request)
    {
        if (! auth()->guard('admin')->user()->is_super_admin) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:admins',
            'password' => 'required|string|min:8|confirmed',
            'permissions' => 'nullable|array',
        ]);

        $admin = \App\Models\Admin::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'role' => 'sub_admin',
            'permissions' => $request->permissions ?? [], // Store simple array or Map
            'is_super_admin' => false,
        ]);

        return redirect()->route('admin.managers.index')->with('success', 'Manager created successfully.');
    }

    public function edit($id)
    {
        if (! auth()->guard('admin')->user()->is_super_admin) {
            abort(403);
        }

        $admin = \App\Models\Admin::findOrFail($id);

        // Prevent editing super admin via this controller
        if ($admin->is_super_admin) {
            return redirect()->route('admin.managers.index')->with('error', 'Cannot edit super admin here.');
        }

        return view('admin.managers.edit', compact('admin'));
    }

    public function update(Request $request, $id)
    {
        if (! auth()->guard('admin')->user()->is_super_admin) {
            abort(403);
        }

        $admin = \App\Models\Admin::findOrFail($id);

        if ($admin->is_super_admin) {
            return redirect()->route('admin.managers.index')->with('error', 'Cannot edit super admin here.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:admins,email,'.$id,
            'password' => 'nullable|string|min:8|confirmed',
            'permissions' => 'nullable|array',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'permissions' => $request->permissions ?? [],
        ];

        if ($request->filled('password')) {
            $data['password'] = \Illuminate\Support\Facades\Hash::make($request->password);
        }

        $admin->update($data);

        return redirect()->route('admin.managers.index')->with('success', 'Manager updated successfully.');
    }

    public function destroy($id)
    {
        if (! auth()->guard('admin')->user()->is_super_admin) {
            abort(403);
        }

        $admin = \App\Models\Admin::findOrFail($id);

        if ($admin->is_super_admin) {
            return back()->with('error', 'Cannot delete super admin.');
        }

        $admin->delete();

        return redirect()->route('admin.managers.index')->with('success', 'Manager deleted successfully.');
    }
}
