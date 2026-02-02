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
    public function upload($file, $folder = 'rubbyn', $resourceType = 'auto')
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

            $destinationPath = public_path("uploads/{$folder}");

            if (! file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            // Generate a unique filename
            $filename = uniqid('local_').'_'.time().'.jpg'; // Defaulting to jpg for safety if ext unknown

            // If $file is a path (string)
            if (is_string($file)) {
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
