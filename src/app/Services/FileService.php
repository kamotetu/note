<?php

namespace App\Services;

use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;

class FileService
{
    public const PROFILE_DIRECTORY = 'profile';

    public const HTML_DIRECTORY = 'html';

    public const HTML_TEMP_DIRECTORY = 'temp';

    public function __construct()
    {

    }

    public function deleteProfileImage(User $user)
    {
        return Storage::disk(config('const.html_file_disk'))
            ->deleteDirectory(self::PROFILE_DIRECTORY . '/user_' . $user->id);
    }

    public function uploadProfileImage(
        UploadedFile $file,
        User $user
    )
    {
        $child_directory = 'user_' . $user->id;
        $file_name = $this->createFileName($file->getClientOriginalExtension());
        $result = Storage::disk(config('const.html_file_disk'))
            ->putFileAs(
                self::PROFILE_DIRECTORY . '/' . $child_directory,
                $file,
                $file_name,
                'public'
            );
        return $file_name;
    }

    public function createFileName(string $extension)
    {
        return CarbonImmutable::now()->format('YmdHis') . '_' . Str::random(8) . '.' . $extension;
    }

    public function htmlExists(string $file_path)
    {
        return Storage::disk(config('const.html_file_disk'))
            ->exists($file_path);
    }

    public function htmlTempFilePath(
        string $file_name,
        int $user_id
    )
    {
        return Storage::disk(config('const.html_file_disk'))
            ->url(self::HTML_DIRECTORY . '/' . self::HTML_TEMP_DIRECTORY . '/user_' . $user_id . '/' . $file_name);
    }

    public function htmlTempFileDirectory(
        int $user_id
    )
    {
        return self::HTML_DIRECTORY . '/' . self::HTML_TEMP_DIRECTORY . '/user_' . $user_id;
    }

    public function htmlUpload(
        UploadedFile $file,
        string $file_name,
        string $file_directory_path
    )
    {
        return Storage::disk(config('const.html_file_disk'))
            ->putFileAs($file_directory_path, $file, $file_name, 'public');
    }

    public function deleteHtml(string $path)
    {
        return Storage::disk(config('const.html_file_disk'))
            ->delete($path);
    }
}