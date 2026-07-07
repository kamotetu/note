<?php

namespace App\Http\Applications;

use App\Models\Paper;
use App\Models\User;
use App\Repositories\PaperRepository;
use App\Services\FileService;
use Illuminate\Http\UploadedFile;

class PaperApplication
{
    private PaperRepository $paperRepository;

    private FileService $fileService;

    public function __construct(
        PaperRepository $paperRepository,
        FileService $fileService
    )
    {
        $this->paperRepository = $paperRepository;
        $this->fileService = $fileService;
    }

    public function findLatestPaper(
        int $paper_id
    ): ?Paper
    {
        return $this->paperRepository->findLatest($paper_id);
    }

    public function handleCreateHtml(
        int $user_id,
        string $title,
        string $html_content
    ): Paper
    {
        $rank = $this->paperRepository->getMaxRank();
        $next_rank = $rank + 1;
        $paper = $this->paperRepository->createHtml(
            $user_id,
            $title,
            $html_content,
            $next_rank
        );
        return $paper;
    }

    public function handleUpdateHtml(
        int $paper_id,
        int $user_id,
        string $title,
        string $html_content
    ): ?Paper
    {
        $paper = $this->paperRepository->findLatest($paper_id);
        $is_dirty = false;
        $new_version = $paper->version;
        if (
            $paper->title !== $title ||
            $paper->html !== $html_content
        ) {
            $is_dirty = true;
            $new_version = $paper->version + 1;
        }
        $local_id = $paper->local_id;
        $rank = $paper->rank;
        
        return $this->paperRepository->updateHtml(
            $local_id,
            $new_version,
            $user_id,
            $title,
            $html_content,
            $is_dirty,
            $rank
        );
    }

    public function handleUploadImageFile(
        UploadedFile $file,
        User $user
    )
    {
        $file_name = null;
        $extension = $file->getClientOriginalExtension();
        while (true) {
            $file_name = $this->fileService->createFileName($extension);
            $blog_temp_file_directory = $this->fileService->htmlTempFileDirectory(
                $user->id
            );
            if (!$this->fileService->htmlExists($blog_temp_file_directory . '/' . $file_name)) {
                break;
            }
        }

        $result = $this->fileService->htmlUpload(
            $file,
            $file_name,
            $blog_temp_file_directory
        );
        return $this->fileService->htmlTempFilePath($file_name, $user->id);
    }
}