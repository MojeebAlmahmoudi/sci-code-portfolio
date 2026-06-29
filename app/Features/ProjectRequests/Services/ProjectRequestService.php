<?php

declare(strict_types=1);

namespace App\Features\ProjectRequests\Services;

use App\Features\ProjectRequests\Models\ProjectRequest;
use App\Features\ProjectRequests\Repositories\ProjectRequestRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProjectRequestService
{
    protected ProjectRequestRepositoryInterface $repository;

    /**
     * Injected Repository constructor.
     */
    public function __construct(ProjectRequestRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Create a new project request.
     *
     * @param array $data
     * @param UploadedFile|null $file
     * @return ProjectRequest
     * @throws \Exception
     */
    public function createRequest(array $data, ?UploadedFile $file = null): ProjectRequest
    {
        return DB::transaction(function () use ($data, $file) {
            $filePath = null;

            if ($file) {
                // Store file on local public disk
                $filePath = $file->store('project_briefs', 'public');
                if (!$filePath) {
                    throw new \Exception('Failed to store the uploaded file.');
                }
            }

            // Map frontend file to database column file_path
            unset($data['file']);
            $data['file_path'] = $filePath;
            $data['status'] = 'pending';

            Log::info('Creating project request database record via Repository.', [
                'email' => $data['email'] ?? null,
                'file_path' => $filePath
            ]);

            return $this->repository->create($data);
        });
    }
}
