<?php
require_once __DIR__ . '/../../Models/ModelsRepository/ProjectRepository.php';
require_once __DIR__ . '/../../Models/ModelsRepository/MediaRepository.php';
require_once __DIR__ . '/../../Models/ModelsRepository/PivotRepository.php';
require_once __DIR__ . '/../../Models/Project.php';
require_once __DIR__ . '/SanitizerService.php';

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
    private $mediaService;

    public function __construct(ProjectRepository $projectRepository, MediaRepository $mediaRepository, PivotRepository $pivotRepository, MediaService $mediaService = null)
    {
        $this->projectRepository = $projectRepository;
        $this->mediaRepository = $mediaRepository;
        $this->pivotRepository = $pivotRepository;
        $this->mediaService = $mediaService;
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
            'description' => isset($data['description']) ? SanitizerService::cleanHtml($data['description']) : null,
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

    public function createProject(array $data, $userId, array $files = [])
    {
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

        // 4. Handle media uploads
        $this->handleProjectMediaUploads($project->getProjectId(), $files);

        // 5. Return created Project model
        return $project;
    }

    public function updateProject($projectId, array $data, $userId, array $files = [])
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

        // 5. Handle media updates
        $this->handleProjectMediaUploads($projectId, $files);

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
    private function handleProjectMediaUploads($projectId, array $files)
    {
        if ($this->mediaService && $this->pivotRepository) {
            // Handle Main Cover
            if (!empty($files['main_cover']) && $files['main_cover']['error'] === UPLOAD_ERR_OK) {
                // Remove existing main cover if any
                $existingMedia = $this->pivotRepository->listProjectMedia($projectId);
                foreach ($existingMedia as $m) {
                    if ($m->getMediaRole() === 'main_cover') {
                        $this->pivotRepository->detachMediaFromProject($projectId, $m->getMediaId());
                    }
                }

                $media = $this->mediaService->uploadMedia($files['main_cover']);
                if ($media) {
                    $this->pivotRepository->attachMediaToProject($projectId, $media->getMediaId(), 'main_cover');
                }
            }

            // Handle Gallery Images
            if (!empty($files['gallery_images']) && is_array($files['gallery_images']['name'])) {
                $count = count($files['gallery_images']['name']);
                for ($i = 0; $i < $count; $i++) {
                    if ($files['gallery_images']['error'][$i] === UPLOAD_ERR_OK) {
                        $fileArray = [
                            'name' => $files['gallery_images']['name'][$i],
                            'type' => $files['gallery_images']['type'][$i],
                            'tmp_name' => $files['gallery_images']['tmp_name'][$i],
                            'error' => $files['gallery_images']['error'][$i],
                            'size' => $files['gallery_images']['size'][$i]
                        ];
                        
                        $media = $this->mediaService->uploadMedia($fileArray);
                        if ($media) {
                            $this->pivotRepository->attachMediaToProject($projectId, $media->getMediaId(), 'gallery');
                        }
                    }
                }
            }
        }
    }
}
