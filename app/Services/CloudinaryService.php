<?php

namespace App\Services;

use Cloudinary\Cloudinary;
use Cloudinary\Configuration\Configuration;

class CloudinaryService
{
    protected $cloudinary;

    public function __construct()
    {
        $cloudName = env('CLOUDINARY_CLOUD_NAME');
        $apiKey = env('CLOUDINARY_API_KEY');
        $apiSecret = env('CLOUDINARY_API_SECRET');

        if ($cloudName && $apiKey && $apiSecret) {
            Configuration::instance([
                'cloud' => [
                    'cloud_name' => $cloudName,
                    'api_key' => $apiKey,
                    'api_secret' => $apiSecret,
                ],
                'url' => [
                    'secure' => true,
                ],
            ]);

            $this->cloudinary = new Cloudinary;
        }
    }

    public function isConfigured()
    {
        return $this->cloudinary !== null;
    }

    /**
     * Upload a file to Cloudinary.
     *
     * @param  string  $file  The temporary file path or file content.
     * @param  string  $folder  The folder to upload to.
     * @param  string|null  $resourceType  'image', 'video', or 'auto'.
     * @return array
     */
    public function upload($file, $folder = 'rshop', $resourceType = 'auto')
    {
        // Increase execution time to prevent fatal timeout errors while waiting for Cloudinary
        set_time_limit(300);

        try {
            if (! $this->isConfigured()) {
                throw new \Exception('Cloudinary is not configured.');
            }

            return $this->cloudinary->uploadApi()->upload($file, [
                'folder' => $folder,
                'resource_type' => $resourceType,
            ])->getArrayCopy();

        } catch (\Throwable $e) {
            // Fallback to local storage if Cloudinary fails (e.g. cURL error, timeout)
            \Illuminate\Support\Facades\Log::error('Cloudinary upload failed: '.$e->getMessage());

            $folder = str_replace(' ', '_', $folder);
            $destinationPath = public_path("uploads/{$folder}");

            if (! file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            // Generate a unique filename with correct extension
            $extension = 'jpg'; // Default
            if ($file instanceof \Illuminate\Http\UploadedFile) {
                $extension = $file->getClientOriginalExtension();
            } elseif (is_string($file) && file_exists($file)) {
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mimeType = finfo_file($finfo, $file);
                finfo_close($finfo);
                
                $mimes = [
                    'video/mp4' => 'mp4',
                    'video/quicktime' => 'mov',
                    'video/x-msvideo' => 'avi',
                    'video/x-ms-wmv' => 'wmv',
                    'audio/mpeg' => 'mp3',
                    'audio/wav' => 'wav',
                    'application/pdf' => 'pdf',
                    'image/png' => 'png',
                    'image/jpeg' => 'jpg',
                    'image/gif' => 'gif',
                    'image/svg+xml' => 'svg',
                    'image/webp' => 'webp',
                    'image/avif' => 'avif'
                ];
                $extension = $mimes[$mimeType] ?? 'bin';
            }

            $filename = uniqid('local_').'_'.time().'.'.$extension;

            // If $file is an UploadedFile object
            if ($file instanceof \Illuminate\Http\UploadedFile) {
                $file->move($destinationPath, $filename);
            }
            // If $file is a path (string)
            elseif (is_string($file) && file_exists($file)) {
                copy($file, $destinationPath.'/'.$filename);
            }

            return [
                'secure_url' => asset("uploads/{$folder}/{$filename}"),
                'public_id' => 'local_'.pathinfo($filename, PATHINFO_FILENAME),
                'resource_type' => $resourceType,
            ];
        }
    }

    /**
     * Delete a file from Cloudinary.
     *
     * @param  string  $publicId
     * @param  string  $resourceType
     * @return array
     */
    public function delete($publicId, $resourceType = 'image')
    {
        if (! $this->isConfigured()) {
            return ['result' => 'not configured'];
        }

        return $this->cloudinary->uploadApi()->destroy($publicId, [
            'resource_type' => $resourceType,
        ])->getArrayCopy();
    }
}
