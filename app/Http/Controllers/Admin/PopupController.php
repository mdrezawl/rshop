<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Popup;
use App\Services\CloudinaryService;
use Illuminate\Http\Request;

class PopupController extends Controller
{
    protected $cloudinaryService;

    public function __construct(CloudinaryService $cloudinaryService)
    {
        $this->cloudinaryService = $cloudinaryService;
    }

    public function index()
    {
        $popups = Popup::latest()->paginate(20);

        return view('admin.popups.index', compact('popups'));
    }

    public function create()
    {
        return view('admin.popups.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|max:2048',
            'mobile_image' => 'nullable|image|max:2048',
            'link' => 'nullable|string|max:255',
            'mobile_link' => 'nullable|string|max:255',
            'page_route' => 'nullable|string|max:255',
        ]);

        $data = $request->only(['title', 'link', 'mobile_link', 'page_route']);
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            try {
                $result = $this->cloudinaryService->upload($request->file('image')->getRealPath(), 'popups');
                $data['image'] = $result['secure_url'];
            } catch (\Exception $e) {
                return back()->withInput()->with('error', $e->getMessage());
            }
        }

        if ($request->hasFile('mobile_image')) {
            try {
                $result = $this->cloudinaryService->upload($request->file('mobile_image')->getRealPath(), 'popups');
                $data['mobile_image'] = $result['secure_url'];
            } catch (\Exception $e) {
                return back()->withInput()->with('error', $e->getMessage());
            }
        }

        Popup::create($data);

        return redirect()->route('admin.popups.index')
            ->with('success', 'Popup created successfully!');
    }

    public function edit($id)
    {
        $popup = Popup::findOrFail($id);

        return view('admin.popups.edit', compact('popup'));
    }

    public function update(Request $request, $id)
    {
        $popup = Popup::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
            'mobile_image' => 'nullable|image|max:2048',
            'link' => 'nullable|string|max:255',
            'mobile_link' => 'nullable|string|max:255',
            'page_route' => 'nullable|string|max:255',
        ]);

        $data = $request->only(['title', 'link', 'mobile_link', 'page_route']);
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            try {
                $result = $this->cloudinaryService->upload($request->file('image')->getRealPath(), 'popups');
                $data['image'] = $result['secure_url'];
            } catch (\Exception $e) {
                return back()->withInput()->with('error', $e->getMessage());
            }
        }

        if ($request->hasFile('mobile_image')) {
            try {
                $result = $this->cloudinaryService->upload($request->file('mobile_image')->getRealPath(), 'popups');
                $data['mobile_image'] = $result['secure_url'];
            } catch (\Exception $e) {
                return back()->withInput()->with('error', $e->getMessage());
            }
        }

        $popup->update($data);

        return redirect()->route('admin.popups.index')
            ->with('success', 'Popup updated successfully!');
    }

    public function destroy($id)
    {
        $popup = Popup::findOrFail($id);
        $popup->delete();

        return redirect()->route('admin.popups.index')
            ->with('success', 'Popup deleted successfully!');
    }

    public function toggleStatus($id)
    {
        $popup = Popup::findOrFail($id);
        $popup->is_active = !$popup->is_active;
        $popup->save();

        return back()->with('success', 'Popup status updated successfully!');
    }
}
