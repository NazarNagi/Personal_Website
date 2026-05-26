<?php

require_once __DIR__ . '/../../Services/UserServices/CertificationService.php';

/**
 * Controller structured like UserProjectController: thin layer delegating to CertificationService.
 * Flow: Model -> Repository -> Service -> Controller.
 */
class UserCertificationController
{
    private $certificationService;

    public function __construct(CertificationService $certificationService)
    {
        $this->certificationService = $certificationService;
    }

    public function getCertificationService()
    {
        return $this->certificationService;
    }

    public function index()
    {
        if (session_status() === PHP_SESSION_NONE)
            session_start();
        $userId = $_SESSION['user_id'] ?? null;

        if (!$userId) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }

        $certifications = $this->certificationService->getCertificationsByUser($userId);

        echo json_encode(['status' => 'success', 'data' => $certifications]);
    }

    public function create()
    {
        if (session_status() === PHP_SESSION_NONE)
            session_start();
        if (empty($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }

        require_once __DIR__ . '/../../Views/user/OwnerView/Certification/crud.php';
    }

    public function edit($certId)
    {
        if (session_status() === PHP_SESSION_NONE)
            session_start();
        $userId = $_SESSION['user_id'] ?? null;

        if (!$userId) {
            header("Location: index.php?action=login");
            exit;
        }

        try {
            $certification = $this->certificationService->getCertificationById($certId);
            if (!$certification || $certification->getUserId() !== (int) $userId) {
                die("Not Authorized or Certification not found.");
            }
            // Pass $certification to the view
            require_once __DIR__ . '/../../Views/user/OwnerView/Certification/crud.php';
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    public function store($request)
    {
        if (session_status() === PHP_SESSION_NONE)
            session_start();
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }

        try {
            $certification = $this->certificationService->createCertification($request, $userId);

            // Media upload logic (if you want to attach certificate files later)

            header('Location: index.php?action=dashboard&page=certifications&success=' . urlencode('Certification created successfully.'));
            exit;
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function update($certId, $request)
    {
        if (session_status() === PHP_SESSION_NONE)
            session_start();
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }

        try {
            $certification = $this->certificationService->updateCertification($certId, $request, $userId);

            header('Location: index.php?action=dashboard&page=certifications&success=' . urlencode('Certification updated successfully.'));
            exit;
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function destroy($certId)
    {
        if (session_status() === PHP_SESSION_NONE)
            session_start();
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId)
            throw new Exception('Unauthorized');

        try {
            $this->certificationService->deleteCertification($certId, $userId);
            header('Location: index.php?action=dashboard&page=certifications&success=' . urlencode('Certification deleted successfully.'));
            exit;
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function validateGetMethod()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            http_response_code(405);
            echo json_encode(['status' => 'error', 'message' => 'Method Not allowed, Only GET method is accepted.']);
            exit;
            return false;
        }

        return true;
    }

    public function validatePostMethod()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['status' => 'error', 'message' => 'Method Not allowed, Only POST method is accepted']);
            exit;
            return false;
        }

        return true;
    }
}
