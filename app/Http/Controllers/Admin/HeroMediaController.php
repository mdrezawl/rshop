<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroMedia;
use App\Services\CloudinaryService;
use Illuminate\Http\Request;

class HeroMediaController extends Controller
{
    // protected $cloudinaryService; // Removed property

    /*
    public function __construct(CloudinaryService $cloudinaryService)
    {
        $this->cloudinaryService = $cloudinaryService;
    }
    */

    public function index()
    {
        $heroMedia = HeroMedia::orderBy('slot')->orderBy('sort_order')->get();

        return view('admin.hero-media.index', compact('heroMedia'));
    }

    public function create()
    {
        return view('admin.hero-media.create');
    }

    public function store(Request $request, CloudinaryService $cloudinaryService)
    {
        $request->validate([
            'slot' => 'required|in:slider,left,center,right',
            'image' => 'nullable|image|max:2048',
            'mobile_image' => 'nullable|image|max:2048',
            'image_2' => 'nullable|image|max:2048',
            'image_3' => 'nullable|image|max:2048',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'badge_1_text' => 'nullable|string|max:50',
            'badge_2_text' => 'nullable|string|max:50',
            'link_url' => 'nullable|string|max:255',
            'video_url' => 'nullable|string|max:255',
            'bg_color' => 'nullable|string|max:20',
            'background_image' => 'nullable|image|max:2048',
            'sort_order' => 'nullable|integer',
        ]);

        $data = $request->all();
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            $result = $cloudinaryService->upload($request->file('image')->getRealPath(), 'hero-media');
            $data['image'] = $result['secure_url'];
        }
        if ($request->hasFile('mobile_image')) {
            $result = $cloudinaryService->upload($request->file('mobile_image')->getRealPath(), 'hero-media');
            $data['mobile_image'] = $result['secure_url'];
        }
        if ($request->hasFile('image_2')) {
            $result = $cloudinaryService->upload($request->file('image_2')->getRealPath(), 'hero-media');
            $data['image_2'] = $result['secure_url'];
        }
        if ($request->hasFile('image_3')) {
            $result = $cloudinaryService->upload($request->file('image_3')->getRealPath(), 'hero-media');
            $data['image_3'] = $result['secure_url'];
        }
        if ($request->hasFile('background_image')) {
            $result = $cloudinaryService->upload($request->file('background_image')->getRealPath(), 'hero-media');
            $data['background_image'] = $result['secure_url'];
        }

        HeroMedia::create($data);

        return redirect()->route('admin.hero-media.index')
            ->with('success', 'Hero media created successfully!');
    }

    public function edit($id)
    {
        $heroMedia = HeroMedia::findOrFail($id);

        return view('admin.hero-media.edit', compact('heroMedia'));
    }

    public function update(Request $request, CloudinaryService $cloudinaryService, $id)
    {
        $heroMedia = HeroMedia::findOrFail($id);

        $request->validate([
            'slot' => 'required|in:slider,left,center,right',
            'image' => 'nullable|image|max:2048',
            'mobile_image' => 'nullable|image|max:2048',
            'image_2' => 'nullable|image|max:2048',
            'image_3' => 'nullable|image|max:2048',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'badge_1_text' => 'nullable|string|max:50',
            'badge_2_text' => 'nullable|string|max:50',
            'link_url' => 'nullable|string|max:255',
            'video_url' => 'nullable|string|max:255',
            'bg_color' => 'nullable|string|max:20',
            'background_image' => 'nullable|image|max:2048',
            'sort_order' => 'nullable|integer',
        ]);

        $data = $request->all();
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            $result = $cloudinaryService->upload($request->file('image')->getRealPath(), 'hero-media');
            $data['image'] = $result['secure_url'];
        }
        if ($request->hasFile('mobile_image')) {
            $result = $cloudinaryService->upload($request->file('mobile_image')->getRealPath(), 'hero-media');
            $data['mobile_image'] = $result['secure_url'];
        }
        if ($request->hasFile('image_2')) {
            $result = $cloudinaryService->upload($request->file('image_2')->getRealPath(), 'hero-media');
            $data['image_2'] = $result['secure_url'];
        }
        if ($request->hasFile('image_3')) {
            $result = $cloudinaryService->upload($request->file('image_3')->getRealPath(), 'hero-media');
            $data['image_3'] = $result['secure_url'];
        }
        if ($request->hasFile('background_image')) {
            $result = $cloudinaryService->upload($request->file('background_image')->getRealPath(), 'hero-media');
            $data['background_image'] = $result['secure_url'];
        }

        $heroMedia->update($data);

        return redirect()->route('admin.hero-media.index')
            ->with('success', 'Hero media updated successfully!');
    }

    public function destroy($id)
    {
        $heroMedia = HeroMedia::findOrFail($id);
        // If we had the public_id, we'd delete from Cloudinary here.
        $heroMedia->delete();

        return redirect()->route('admin.hero-media.index')
            ->with('success', 'Hero media deleted successfully!');
    }

    public function toggleStatus($id)
    {
        $heroMedia = HeroMedia::findOrFail($id);
        $heroMedia->is_active = !$heroMedia->is_active;
        $heroMedia->save();

        return back()->with('success', 'Status updated successfully!');
    }

    public function deleteImage(Request $request, $id)
    {
        $heroMedia = HeroMedia::findOrFail($id);
        $field = $request->input('field');

        if (in_array($field, ['image', 'mobile_image', 'image_2', 'image_3', 'background_image'])) {
            $heroMedia->$field = null;
            $heroMedia->save();

            return response()->json(['success' => true, 'message' => 'Image removed successfully']);
        }

        return response()->json(['success' => false, 'message' => 'Invalid field'], 400);
    }

    public function sort(Request $request)
    {
        $items = $request->items;
        foreach ($items as $item) {
            HeroMedia::where('id', $item['id'])->update(['sort_order' => $item['sort_order']]);
        }

        return response()->json(['success' => true]);
    }

    public function banners()
    {
        // Debugging
        // dd('Reached banners method');

        $leftBanner = HeroMedia::firstOrCreate(
            ['slot' => HeroMedia::SLOT_LEFT],
            ['is_active' => true, 'sort_order' => 1, 'image' => '']
        );

        $rightBanner = HeroMedia::firstOrCreate(
            ['slot' => HeroMedia::SLOT_RIGHT],
            ['is_active' => true, 'sort_order' => 1, 'image' => '']
        );

        $centerBanner = HeroMedia::firstOrCreate(
            ['slot' => HeroMedia::SLOT_CENTER],
            ['is_active' => true, 'sort_order' => 1, 'image' => '']
        );

        return view('admin.hero-media.banners', compact('leftBanner', 'rightBanner', 'centerBanner'));
    }

    public function updateBanners(Request $request, CloudinaryService $cloudinaryService)
    {
        $request->validate([
            'banners' => 'required|array',
            'banners.*.image' => 'nullable|image|max:2048',
            'banners.*.mobile_image' => 'nullable|image|max:2048',
            'banners.*.background_image' => 'nullable|image|max:2048',
        ]);

        foreach ($request->banners as $slot => $data) {
            $banner = HeroMedia::where('slot', $slot)->firstOrFail();

            // Handle image upload
            if ($request->hasFile("banners.{$slot}.image")) {
                $result = $cloudinaryService->upload($request->file("banners.{$slot}.image")->getRealPath(), 'hero-media');
                $data['image'] = $result['secure_url'];
            }

            // Handle mobile image upload
            if ($request->hasFile("banners.{$slot}.mobile_image")) {
                $result = $cloudinaryService->upload($request->file("banners.{$slot}.mobile_image")->getRealPath(), 'hero-media');
                $data['mobile_image'] = $result['secure_url'];
            }

            // Handle background image upload
            if ($request->hasFile("banners.{$slot}.background_image")) {
                $result = $cloudinaryService->upload($request->file("banners.{$slot}.background_image")->getRealPath(), 'hero-media');
                $data['background_image'] = $result['secure_url'];
            }

            // Clean up data (remove nulls if not needed, but keep existing image if not replaced)
            if (!isset($data['image'])) {
                unset($data['image']);
            }

            // Handle is_active checkbox
            $data['is_active'] = isset($data['is_active']);

            $banner->update($data);
        }

        return back()->with('success', 'Banners updated successfully!');
    }
}
