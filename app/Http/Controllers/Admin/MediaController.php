<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class MediaController extends Controller
{
    public function index()
    {
        $uploadPath = public_path('uploads');
        if (! File::exists($uploadPath)) {
            File::makeDirectory($uploadPath, 0755, true);
        }

        $files = File::allFiles($uploadPath);

        $media = [];
        foreach ($files as $file) {
            // Get path relative to public/uploads
            $fullPath = $file->getRealPath();
            $baseUploadPath = public_path('uploads');

            // Ensure we use the correct separator for replacement
            $relativeToUploads = str_replace($baseUploadPath.DIRECTORY_SEPARATOR, '', $fullPath);

            // For URL, we need path relative to public/
            $relativeToPublic = 'uploads/'.str_replace(DIRECTORY_SEPARATOR, '/', $relativeToUploads);
            $url = asset($relativeToPublic);

            $media[] = [
                'name' => $file->getFilename(),
                'id' => $relativeToUploads, // Use this for delete/replace
                'url' => $url,
                'size' => $this->formatBytes($file->getSize()),
                'time' => date('Y-m-d H:i:s', $file->getMTime()),
                'extension' => $file->getExtension(),
            ];
        }

        // Sort by time descending
        usort($media, function ($a, $b) {
            return strtotime($b['time']) - strtotime($a['time']);
        });

        return view('admin.media.index', compact('media'));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);

            return back()->with('success', 'Image uploaded successfully!');
        }

        return back()->with('error', 'Failed to upload image.');
    }

    public function replace(Request $request, $id)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        $path = public_path('uploads'.DIRECTORY_SEPARATOR.$id);
        $basePath = realpath(public_path('uploads'));
        $targetPath = realpath($path);

        if ($targetPath && strpos($targetPath, $basePath) === 0) {
            if (File::exists($targetPath)) {
                if ($request->hasFile('file')) {
                    // Delete old file
                    File::delete($targetPath);

                    // Move new file to the same location
                    $file = $request->file('file');

                    // Get the directory part of the ID
                    $directory = dirname($id);
                    $filename = basename($id);

                    $destinationPath = public_path('uploads');
                    if ($directory !== '.') {
                        $destinationPath .= DIRECTORY_SEPARATOR.$directory;
                    }

                    $file->move($destinationPath, $filename);

                    return back()->with('success', 'Image replaced successfully!');
                }
            }
        }

        return back()->with('error', 'File not found or unauthorized access.');
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->input('filenames'); // These are relative paths now
        if (empty($ids)) {
            return back()->with('error', 'No images selected.');
        }

        $deletedCount = 0;
        foreach ($ids as $id) {
            $path = public_path('uploads'.DIRECTORY_SEPARATOR.$id);

            if (File::exists($path)) {
                // Security check
                $realPath = realpath($path);
                $baseUploadPath = realpath(public_path('uploads'));

                if ($realPath && strpos($realPath, $baseUploadPath) === 0) {
                    File::delete($path);
                    $deletedCount++;
                }
            }
        }

        return back()->with('success', "$deletedCount images deleted successfully!");
    }

    public function destroy($id)
    {
        $path = public_path('uploads'.DIRECTORY_SEPARATOR.$id);

        // Security check
        $basePath = realpath(public_path('uploads'));
        $targetPath = realpath($path);

        if ($targetPath && strpos($targetPath, $basePath) === 0) {
            if (File::exists($targetPath)) {
                File::delete($targetPath);

                return back()->with('success', 'Image deleted successfully!');
            }
        }

        return back()->with('error', 'File not found or unauthorized access.');
    }

    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);

        return round($bytes, $precision).' '.$units[$pow];
    }
}
