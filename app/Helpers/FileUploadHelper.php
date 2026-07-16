<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class FileUploadHelper
{
    /**
     * Upload a file to the specified directory with a unique name.
     *
     * @param UploadedFile $file
     * @param string $directory
     * @param string|null $prefix
     * @return string|null The path of the uploaded file
     */
    public static function upload(UploadedFile $file, string $directory, ?string $prefix = null): ?string
    {
        $extension = $file->getClientOriginalExtension();
        $filename = ($prefix ? $prefix . '_' : '') . time() . '_' . uniqid() . '.' . $extension;

        $path = $file->storeAs($directory, $filename, 'public');

        return $path ?: null;
    }

    /**
     * Delete a file from storage.
     *
     * @param string|null $path
     * @return bool
     */
    public static function delete(?string $path): bool
    {
        if (!$path) {
            return false;
        }

        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->delete($path);
        }

        return false;
    }

    /**
     * Get the full URL for a stored file.
     *
     * @param string|null $path
     * @return string|null
     */
    public static function url(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        return Storage::disk('public')->url($path);
    }

    /**
     * Get allowed mime types for document files.
     */
    public static function documentRules(): string
    {
        return 'mimes:pdf,jpg,jpeg,png|max:2048';
    }

    /**
     * Get allowed mime types for image files.
     */
    public static function imageRules(): string
    {
        return 'mimes:jpg,jpeg,png,svg|max:2048';
    }

    /**
     * Get allowed mime types for company profile.
     */
    public static function profileRules(): string
    {
        return 'mimes:pdf|max:5120';
    }
}
