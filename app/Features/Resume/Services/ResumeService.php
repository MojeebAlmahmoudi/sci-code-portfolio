<?php

namespace App\Features\Resume\Services;

use App\Core\Services\BaseService;
use App\Features\Resume\Contracts\ResumeRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ResumeService extends BaseService
{
    public function __construct(ResumeRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function uploadResume(UploadedFile $file, ?string $title = null)
    {
        $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $file->getClientOriginalName());
        $filePath = $file->storeAs('resumes', $fileName, 'public');

        return $this->repository->create([
            'title' => $title ?? 'Resume ' . date('Y-m-d'),
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $filePath,
        ]);
    }
}
