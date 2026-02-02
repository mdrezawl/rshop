<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Redirect;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class RedirectController extends Controller
{
    public function index()
    {
        $redirects = Redirect::latest()->paginate(20);

        return view('admin.seo.redirects.index', compact('redirects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'from_path' => 'required|string|unique:redirects,from_path',
            'to_url' => 'required|string',
            'type' => 'required|in:301,302',
        ]);

        $path = '/'.ltrim($request->from_path, '/');

        Redirect::create([
            'from_path' => $path,
            'to_url' => $request->to_url,
            'type' => $request->type,
            'enabled' => true,
        ]);

        Cache::forget("redirect:{$path}");

        return back()->with('success', 'Redirect created successfully.');
    }

    public function update(Request $request, Redirect $redirect)
    {
        $request->validate([
            'from_path' => 'required|string|unique:redirects,from_path,'.$redirect->id,
            'to_url' => 'required|string',
            'type' => 'required|in:301,302',
        ]);

        $path = '/'.ltrim($request->from_path, '/');

        $redirect->update([
            'from_path' => $path,
            'to_url' => $request->to_url,
            'type' => $request->type,
            'enabled' => $request->has('enabled'),
        ]);

        Cache::forget("redirect:{$path}");

        return back()->with('success', 'Redirect updated successfully.');
    }

    public function destroy(Redirect $redirect)
    {
        $path = $redirect->from_path;
        $redirect->delete();
        Cache::forget("redirect:{$path}");

        return back()->with('success', 'Redirect deleted successfully.');
    }
}
