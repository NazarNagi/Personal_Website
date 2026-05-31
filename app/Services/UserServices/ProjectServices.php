<?php
require_once __DIR__ . '/../../Models/ModelsRepository/ProjectRepository.php';
require_once __DIR__ . '/../../Models/ModelsRepository/MediaRepository.php';
require_once __DIR__ . '/../../Models/ModelsRepository/PivotRepository.php';
require_once __DIR__ . '/../../Models/Project.php';

/**
 * Service layer for project-related domain logic.
 * Flow matches AuthServices:
 * Model -> Repository -> Service -> Controller.
 */
class ProjectServices
{
    private $projectRepository;
    private $mediaRepository;
    private $pivotRepository;

    public function __construct(ProjectRepository $projectRepository, MediaRepository $mediaRepository, PivotRepository $pivotRepository)
    {
        $this->projectRepository = $projectRepository;
        $this->mediaRepository = $mediaRepository;
        $this->pivotRepository = $pivotRepository;
    }

    public function getProjectRepository()
    {
        return $this->projectRepository;
    }

    // Service-level validation for create/update payload.
    // Controller calls this first, then the service calls repository methods.
    public function validateProjectData(array $data)
    {
        $name = trim($data['name'] ?? '');
        if ($name === '') {
            throw new InvalidArgumentException('Project name is required.');
        }

        $sanitized = [
            'name' => $name,
            'description' => isset($data['description']) ? trim($data['description']) : null,
            'repository_url' => isset($data['repository_url']) ? filter_var(trim($data['repository_url']), FILTER_SANITIZE_URL) : null,
            'live_url' => isset($data['live_url']) ? filter_var(trim($data['live_url']), FILTER_SANITIZE_URL) : null,
            'start_date' => isset($data['start_date']) ? trim($data['start_date']) : null,
            'end_date' => isset($data['end_date']) ? trim($data['end_date']) : null,
            'project_status' => isset($data['project_status']) ? (int)$data['project_status'] : 1,
        ];

        // If this is an update, verify project exists and (optionally) ownership
        if (!empty($data['project_id'])) {
            $project = $this->projectRepository->findById((int)$data['project_id']);
            if ($project === null) {
                throw new RuntimeException('Project not found.');
            }
            if (
                !empty($data['user_id']) &&
                $project->getUserId() !== $data['user_id']
            ) {
                throw new RuntimeException('Not authorized to modify this project.');
            }
            $sanitized['project_id'] = (int)$data['project_id'];
        }

        return $sanitized;
    }

    // Map to Project::softDelete() and ProjectRepository::softDeleteProject().
    public function disableProject($projectId, $userId)
    {
        $project = $this->getOwnedProject((int)$projectId, (int)$userId);
        $project->softDelete();

        // Persist deleted state. Use repository method that performs the soft-delete SQL
        // to ensure deleted_at is set consistently.
        return $this->projectRepository->softDeleteProject($projectId);
    }


    // Returns Project model or throws
    private function getOwnedProject(int $projectId, int $userId)
    {
        $project = $this->projectRepository->findById($projectId);
        if ($project === null) {
            throw new RuntimeException('Project not found.');
        }
        if ($project->getUserId() !== $userId) {
            throw new RuntimeException('Not authorized to access this project.');
        }
        return $project;
    }

    public function createProject(array $data, $userId)
    {
        // Flow:

        // Controller -> Service -> Repository -> Model
        // 1. Validate incoming data
        $sanitized = $this->validateProjectData($data);

        // 2. Build Project model object
        $project = new Project(
            $userId,
            $sanitized['name'],
            $sanitized['description'] ?? null,
            $sanitized['repository_url'] ?? null,
            $sanitized['live_url'] ?? null,
            $sanitized['start_date'] ?? null,
            $sanitized['end_date'] ?? null
        );

        // 3. Persist via repository
        $created = $this->projectRepository->createProject($project);
        if (!$created) {
            throw new RuntimeException('Unable to create project.');
        }

        // 4. Optionally handle media uploads here (not implemented)
        // If needed, you have $project->getProjectId() available now.

        // 5. Return created Project model
        return $project;
    }

    public function updateProject($projectId, array $data, $userId)
    {
        // 1. Load existing Project and verify ownership
        $project = $this->getOwnedProject((int)$projectId, (int)$userId);

        // 2. Validate/normalize incoming data
        $sanitized = $this->validateProjectData(array_merge($data, ['project_id' => $projectId, 'user_id' => $userId]));

        // 3. Update model fields
        $project->setName($sanitized['name']);
        $project->setDescription($sanitized['description'] ?? null);
        $project->setRepositoryUrl($sanitized['repository_url'] ?? null);
        $project->setLiveUrl($sanitized['live_url'] ?? null);
        $project->setStartDate($sanitized['start_date'] ?? null);
        $project->setEndDate($sanitized['end_date'] ?? null);
        if (isset($sanitized['project_status'])) {
            $project->setProjectStatus($sanitized['project_status']);
        }

        // 4. Persist changes
        $updated = $this->projectRepository->updateProject($projectId, $project);
        if (!$updated) {
            throw new RuntimeException('Unable to update project.');
        }

        // 5. Handle media updates if needed (not implemented)

        return $project;
    }

    public function deleteProject($projectId, $userId)
    {
        // Ensure project exists and user owns it, then soft-delete via repository SQL
        $this->getOwnedProject((int)$projectId, (int)$userId);
        // Perform permanent removal from the database
        return $this->projectRepository->permanentlyDelete($projectId);
    }

    public function restoreProject($projectId, $userId)
    {
        $project = $this->projectRepository->findTrashedById($projectId);

        if ($project === null) {
            throw new RuntimeException('Trashed project not found.');
        }
        if ($project->getUserId() !== (int)$userId) {
            throw new RuntimeException('Not authorized to restore this project.');
        }

        return $this->projectRepository->restoreProject($projectId);
    }

    public function getProjectById($projectId)
    {
        // Service simply delegates read operations to the repository.
        // Repository maps the database row back into a Project model.
        return $this->projectRepository->findById($projectId);
    }

    public function getProjectsByUser($userId)
    {
        // Controller asks service, service asks repository, repository returns Project models.
        return $this->projectRepository->findByUser($userId);
    }

    // Helpers for media processing
    private function createMediaFromUpload($uploadedFile)
    {
        // Build Media model with correct constructor order: (file_url, file_name, media_type, file_size_bytes, media_id)
        $media = new Media(
            $uploadedFile['file_url'] ?? null,
            $uploadedFile['file_name'] ?? null,
            $uploadedFile['media_type'] ?? null,
            $uploadedFile['file_size_bytes'] ?? null,
            $uploadedFile['media_id'] ?? null
        );

        // Persist media and return inserted media_id
        $createdId = $this->mediaRepository->createMedia($media);
        if ($createdId === false) {
            throw new RuntimeException('Failed to save uploaded media.');
        }

        return $createdId;
    }

    private function attachGalleryMedia($projectId, array $mediaIds, $userId)
    {
        // 1. Verify project ownership before modifying ties
        $this->getOwnedProject($projectId, $userId);

        $results = [
            'attached' => 0,
            'failed' => 0
        ];

        // 2. Attach each media ID using PivotRepository
        foreach ($mediaIds as $mediaId) {
            // Verify media exists? Usually implicit by DB constraint, 
            // but you could add a findById on mediaRepo for safety.
            try {
                $success = $this->pivotRepository->attachMediaToProject($projectId, $mediaId, 'gallery');
                if ($success) {
                    $results['attached']++;
                } else {
                    $results['failed']++;
                }
            } catch (Exception $e) {
                // Ignore unique constraint violations (already attached)
                // In production, log $e->getMessage()
                $results['failed']++;
            }
        }

        return $results;
    }

    public function handleProjectMedia($projectId, array $files, $userId)
    {
        // Verify ownership 
        $this->getOwnedProject($projectId, $userId);

        // Define and create target directory if missing
        $targetDir = __DIR__ . '/../../../public/uploads/projects/';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        foreach ($files as $file) {
            // Check if upload was successful before doing anything
            if (isset($file['error']) && $file['error'] === UPLOAD_ERR_OK) {

                $fileName = $file['name'];
                $extension = pathinfo($fileName, PATHINFO_EXTENSION);
                $newName = uniqid() . '.' . $extension;
                $targetPath = $targetDir . $newName;

                // Move file from temporary location
                if (move_uploaded_file($file['tmp_name'], $targetPath)) {

                    // Construct data array matching createMediaFromUpload expectations
                    $mediaData = [
                        'file_url' => '/public/uploads/projects/' . $newName,
                        'file_name' => $fileName,
                        'media_type' => $file['type'] ?? null,
                        'file_size_bytes' => $file['size'] ?? null
                    ];

                    // Create Media record in DB
                    $mediaId = $this->createMediaFromUpload($mediaData);

                    // Attach via pivot table
                    if ($mediaId) {
                        try {
                            $this->pivotRepository->attachMediaToProject($projectId, $mediaId, 'gallery');
                        } catch (Exception $e) {
                            // Suppress unique constraint violations or log them
                        }
                    }
                }
            }
        }
    }
}
