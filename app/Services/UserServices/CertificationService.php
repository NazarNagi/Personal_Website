<?php
require_once __DIR__ . '/../../Models/ModelsRepository/CertificationRepository.php';
require_once __DIR__ . '/../../Models/Certification.php';

/**
 * Service layer for certification-related domain logic.
 * Flow matches ProjectServices: Model -> Repository -> Service -> Controller.
 */
class CertificationService
{
    private $certificationRepository;
    private $mediaService;
    private $pivotRepository;

    public function __construct(CertificationRepository $certificationRepository, MediaService $mediaService = null, PivotRepository $pivotRepository = null)
    {
        $this->certificationRepository = $certificationRepository;
        $this->mediaService = $mediaService;
        $this->pivotRepository = $pivotRepository;
    }

    public function getCertificationRepository()
    {
        return $this->certificationRepository;
    }

    public function validateCertificationData(array $data)
    {
        $name = trim($data['name'] ?? '');
        $issuingOrg = trim($data['issuing_organization'] ?? '');
        $issueDate = trim($data['issue_date'] ?? '');

        if ($name === '') {
            throw new InvalidArgumentException('Certification name is required.');
        }
        if ($issuingOrg === '') {
            throw new InvalidArgumentException('Issuing organization is required.');
        }
        if ($issueDate === '') {
            throw new InvalidArgumentException('Issue date is required.');
        }

        $sanitized = [
            'name' => $name,
            'issuing_organization' => $issuingOrg,
            'issue_date' => $issueDate,
            'expiration_date' => !empty(trim($data['expiration_date'] ?? '')) ? trim($data['expiration_date']) : null,
            'cert_url' => isset($data['cert_url']) ? filter_var(trim($data['cert_url']), FILTER_SANITIZE_URL) : null,
        ];

        // Verification for updates
        if (!empty($data['cert_id'])) {
            $cert = $this->certificationRepository->findById((int) $data['cert_id']);
            if ($cert === null) {
                throw new RuntimeException('Certification not found.');
            }
            if (!empty($data['user_id']) && $cert->getUserId() !== (int) $data['user_id']) {
                throw new RuntimeException('Not authorized to modify this certification.');
            }
            $sanitized['cert_id'] = (int) $data['cert_id'];
        }

        return $sanitized;
    }

    public function disableCertification($certId, $userId)
    {
        $cert = $this->getOwnedCertification((int) $certId, (int) $userId);
        $cert->softDelete();
        return $this->certificationRepository->softDeleteCertification($certId);
    }

    private function getOwnedCertification(int $certId, int $userId)
    {
        $cert = $this->certificationRepository->findById($certId);
        if ($cert === null) {
            throw new RuntimeException('Certification not found.');
        }
        if ($cert->getUserId() !== $userId) {
            throw new RuntimeException('Not authorized to access this certification.');
        }
        return $cert;
    }

    public function createCertification(array $data, $userId, array $files = [])
    {
        $sanitized = $this->validateCertificationData($data);

        $cert = new Certification(
            $userId,
            $sanitized['name'],
            $sanitized['issuing_organization'],
            $sanitized['issue_date'],
            $sanitized['expiration_date'],
            $sanitized['cert_url']
        );

        if (isset($data['certification_status'])) {
            $cert->setCertificationStatus((int) $data['certification_status']);
        }

        $created = $this->certificationRepository->createCertification($cert);
        if (!$created) {
            throw new RuntimeException('Unable to create certification.');
        }

        $this->handleCertificationMediaUploads($cert->getCertId(), $files);

        return $cert;
    }

    public function updateCertification($certId, array $data, $userId, array $files = [])
    {
        $cert = $this->getOwnedCertification((int) $certId, (int) $userId);

        $sanitized = $this->validateCertificationData(array_merge($data, ['cert_id' => $certId, 'user_id' => $userId]));

        $cert->setName($sanitized['name']);
        $cert->setIssuingOrganization($sanitized['issuing_organization']);
        $cert->setIssueDate($sanitized['issue_date']);
        $cert->setExpirationDate($sanitized['expiration_date']);
        $cert->setCertUrl($sanitized['cert_url']);

        if (isset($data['certification_status'])) {
            $cert->setCertificationStatus((int) $data['certification_status']);
        }

        $updated = $this->certificationRepository->updateCertification($certId, $cert);
        if (!$updated) {
            throw new RuntimeException('Unable to update certification.');
        }

        $this->handleCertificationMediaUploads($certId, $files);

        return $cert;
    }

    public function deleteCertification($certId, $userId)
    {
        $this->getOwnedCertification((int) $certId, (int) $userId);
        return $this->certificationRepository->softDeleteCertification($certId);
    }

    public function restoreCertification($certId, $userId)
    {
        return $this->certificationRepository->restoreCertification($certId);
    }

    public function getCertificationById($certId)
    {
        return $this->certificationRepository->findById($certId);
    }

    public function getCertificationsByUser($userId)
    {
        return $this->certificationRepository->findByUser($userId);
    }

    private function handleCertificationMediaUploads($certId, array $files)
    {
        if ($this->mediaService && $this->pivotRepository) {
            if (!empty($files['certificate_file']) && $files['certificate_file']['error'] === UPLOAD_ERR_OK) {
                $existingMedia = $this->pivotRepository->listCertificationMedia($certId);
                foreach ($existingMedia as $m) {
                    if ($m->getMediaRole() === 'certificate_file') {
                        $this->pivotRepository->detachMediaFromCertification($certId, $m->getMediaId());
                    }
                }

                $media = $this->mediaService->uploadMedia($files['certificate_file']);
                if ($media) {
                    $this->pivotRepository->attachMediaToCertification($certId, $media->getMediaId(), 'certificate_file');
                }
            }
        }
    }
}
