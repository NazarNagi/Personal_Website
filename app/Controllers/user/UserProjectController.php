<?php

require_once __DIR__ . '/../../Services/UserServices/ProjectServices.php';

/**
 * Controller structured like AuthController: thin layer delegating to ProjectServices.
 * Flow: Model -> Repository -> Service -> Controller.
 */
class UserProjectController
{
    private $projectServices; // ProjectServices

    public function __construct(ProjectServices $projectServices)
    {
        $this->projectServices = $projectServices;
    }

    public function getProjectServices()
    {
        return $this->projectServices;
    }

    /*
	 * List projects for the current user
     * Controller -> Service -> Repository -> Model
	 */
    public function index()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $userId = $_SESSION['user_id'] ?? null;

        if (!$userId) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }

        $projects = $this->projectServices->getProjectsByUser($userId);
        
        // Either return JSON or include a view (if index view exists)
        // require_once __DIR__ . '/../../Views/user/OwnerView/Project/index.php';
        echo json_encode(['status' => 'success', 'data' => $projects]);
    }

    /*
	 * Show create form
		 * Controller only prepares the page, service can provide defaults if needed.
	 */
    public function create()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (empty($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }

        require_once __DIR__ . '/../../Views/user/OwnerView/Project/crud.php';
    }

    /*
     * Show single project for editing
     * Controller -> Service -> Repository -> Model
     */
    public function edit($projectId)
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $userId = $_SESSION['user_id'] ?? null;
        
        if (!$userId) {
            header("Location: index.php?action=login");
            exit;
        }

        try {
            // Note: Currently getProjectById doesn't check owner. The service should ideally use getOwnedProject here if necessary, 
            // but for simple loading, we can defer ownership to the update method.
            $project = $this->projectServices->getProjectById($projectId);
            if (!$project || $project->getUserId() !== (int)$userId) {
                die("Not Authorized or Project not found.");
            }
            // Pass $project to the view
            require_once __DIR__ . '/../../Views/user/OwnerView/Project/crud.php';
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    /*
	 * Store new project
		 * Controller -> Service -> Repository -> Model
	 */
    public function store($request)
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }

        try {
            $data = $this->validate($request);
            $project = $this->projectServices->createProject($data, $userId);
            
            // Re-array the $_FILES to handle single vs multiple easily if necessary
            // Or pass directly to Service if form matches expectations
            if (!empty($_FILES)) {
                
                // Assuming your form has a file input named something like "gallery" or multiple inputs
                // For this example, we pass the whole $_FILES array and let the service process it.
                // You might need to adjust what exactly you pass depending on your HTML form naming.
                $this->projectServices->handleProjectMedia($project->getProjectId(), $_FILES, $userId);
            }

            header('Location: index.php?action=dashboard&page=projects&success=' . urlencode('Project created successfully.'));
            exit;
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }


    /*
	 * Update project
		 * Controller -> Service -> Repository -> Model
	 */
    public function update($projectId, $request)
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }

        try {
            $data = $this->validate($request);
            $project = $this->projectServices->updateProject($projectId, $data, $userId);

            if (!empty($_FILES)) {
                $this->projectServices->handleProjectMedia($projectId, $_FILES, $userId);
            }

            header('Location: index.php?action=dashboard&page=projects&success=' . urlencode('Project updated successfully.'));
            exit;
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    /*
	 * Soft-delete project
	 */
    public function destroy($projectId)
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) throw new Exception('Unauthorized');

        try {
            $this->projectServices->deleteProject($projectId, $userId);
            header('Location: index.php?action=dashboard&page=projects&success=' . urlencode('Project deleted successfully.'));
            exit;
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    /*
	 * Restore soft-deleted project
	 */
    public function restore($projectId)
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) throw new Exception('Unauthorized');

        return $this->projectServices->restoreProject($projectId, $userId);
    }

    /*
	 * Helper: validate request input (return sanitized array or throw)
	 */
    private function validate($request)
    {
        // Controller should delegate validation rules to the service layer.
        return $this->projectServices->validateProjectData($request);
    }

    public function validateGetMethod() //
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            http_response_code(405);
            echo json_encode(['status' => 'error', 'message' => 'Method Not allowed, Only GET method is accepted.']);
            exit;
            return false;
        }

        return true;
    }

    public function validatePostMethod() //
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['status' => 'error', 'message' => 'Method Not allowed, Only POST method is accepted']);
            exit;
            return false;
        }

        return true;
    }

    /*
	 * Helper: process uploaded main cover file
	 * - save file to public storage
	 * - create Media record and return media_id
	 */
    private function processMainCoverUpload($file)
    {
        // This belongs in the service layer, not the controller.
        return null;
    }

    /*
	 * Helper: process gallery uploads
	 * - for each file: save, create Media, attach via PivotRepository->attachMediaToProject(projectId, mediaId, 'gallery')
	 */
    private function processGalleryUploads($projectId, $files)
    {
        // This belongs in the service layer, not the controller.
        return null;
    }

    /*
	 * Permissions: ensure the current user owns this project
	 */
    private function authorizeOwnership($userId, $project)
    {
        // This check can be done in service before repository updates.
        if ($project === null)
            return false;
        return $project->getUserId() === $userId;
    }
}
