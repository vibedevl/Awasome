<?php

use Illuminate\Http\UploadedFile;

if (!function_exists('upload_to_cloudinary')) {
    /**
     * Upload a new image to Cloudinary.
     */
    function upload_to_cloudinary(UploadedFile $file, string $folder = 'uploads'): array
    {
        $response = cloudinary()->upload($file->getRealPath(), [
            'folder' => $folder,
            'transformation' => [
                'quality' => 'auto',
                'fetch_format' => 'auto',
            ],
        ]);

        return [
            'url' => $response->getSecurePath(),
            'public_id' => $response->getPublicId(),
        ];
    }
}

if (!function_exists('delete_from_cloudinary')) {
    /**
     * Delete an existing image from Cloudinary by its public ID.
     */
    function delete_from_cloudinary(?string $publicId): void
    {
        if ($publicId) {
            cloudinary()->destroy($publicId);
        }
    }
}

if (!function_exists('replace_on_cloudinary')) {
    /**
     * Upload a new image and delete the old one from Cloudinary.
     */
    function replace_on_cloudinary(UploadedFile $newFile, ?string $oldPublicId, string $folder = 'uploads'): array
    {
        // 1. Upload the new file first (so if it fails, you don't lose the old image)
        $uploaded = upload_to_cloudinary($newFile, $folder);

        // 2. Delete the old file if an old public_id exists
        delete_from_cloudinary($oldPublicId);

        return $uploaded;
    }
}

