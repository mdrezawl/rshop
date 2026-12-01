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

        $admins = \App\Models\Admin::latest()->paginate(10);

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
            'role' => $request->is_super_admin ? 'super_admin' : 'sub_admin',
            'permissions' => $request->permissions ?? [],
            'is_super_admin' => $request->boolean('is_super_admin'),
        ]);

        return redirect()->route('admin.managers.index')->with('success', 'Admin account created successfully.');
    }

    public function edit($id)
    {
        if (! auth()->guard('admin')->user()->is_super_admin) {
            abort(403);
        }

        $admin = \App\Models\Admin::findOrFail($id);

        // Allow editing all admins

        return view('admin.managers.edit', compact('admin'));
    }

    public function update(Request $request, $id)
    {
        if (! auth()->guard('admin')->user()->is_super_admin) {
            abort(403);
        }

        $admin = \App\Models\Admin::findOrFail($id);

        // Allow updating all admins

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
            'is_super_admin' => $request->boolean('is_super_admin'),
            'role' => $request->is_super_admin ? 'super_admin' : 'sub_admin',
        ];

        if ($request->filled('password')) {
            $data['password'] = \Illuminate\Support\Facades\Hash::make($request->password);
        }

        $admin->update($data);

        return redirect()->route('admin.managers.index')->with('success', 'Admin updated successfully.');
    }

    public function destroy($id)
    {
        if (! auth()->guard('admin')->user()->is_super_admin) {
            abort(403);
        }

        $admin = \App\Models\Admin::findOrFail($id);

        if ($admin->id === auth()->guard('admin')->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $admin->delete();

        return redirect()->route('admin.managers.index')->with('success', 'Manager deleted successfully.');
    }
}
