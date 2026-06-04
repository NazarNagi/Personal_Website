<?php
require_once __DIR__ . '/../Certification.php';

// findById(id)
// findByUser(userId)
// findActiveByDate(today)
// createCertification(data)
// updateCertification(id, data)
// softDeleteCertification(id), restoreCertification(id)



class CertificationRepository
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function findById($id)
    {
        $sql = 'SELECT * FROM certification 
                WHERE cert_id = :cert_id 
                AND deleted_at IS NULL
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':cert_id' => $id]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            return null;
        }

        return $this->mapRowToCertification($result);
    }

    public function findByUser($userId)
    {
        $sql = 'SELECT * FROM certification 
                WHERE user_id = :user_id 
                AND deleted_at IS NULL 
                ORDER BY issue_date DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':user_id' => $userId]);

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $certs = [];
        foreach ($results as $row) {
            $certs[] = $this->mapRowToCertification($row);
        }

        return $certs;
    }

    public function findActiveByDate($today, $userId = null)
    {
        // Finds certs that are NOT expired (expiration_date is NULL or >= today)
        $sql = 'SELECT * FROM certification 
                WHERE certification_status = 1 
                AND deleted_at IS NULL 
                AND user_id = :user_id
                AND (expiration_date IS NULL OR expiration_date >= :today)';

        $params = [':today' => $today];

        // Optional: Filter by specific user if a userId is provided
        if ($userId !== null) {
            $sql .= ' AND user_id = :user_id';
            $params[':user_id'] = $userId;
        }

        $sql .= ' ORDER BY issue_date DESC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $certs = [];
        foreach ($results as $row) {
            $certs[] = $this->mapRowToCertification($row);
        }

        return $certs;
    }
    public function findActiveByUser($userId)
    {
        // Finds certs that are NOT expired (expiration_date is NULL or >= today)
        $sql = 'SELECT * FROM certification 
                WHERE certification_status = 1 
                AND deleted_at IS NULL 
                AND user_id = :user_id';
        $stmt = $this->pdo->prepare($sql);


        $stmt->bindValue(':user_id', (int) $userId, PDO::PARAM_INT);
        $stmt->execute();

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);


        $certs = [];
        foreach ($results as $row) {
            $certs[] = $this->mapRowToCertification($row);
        }

        return $certs;
    }

    public function createCertification(Certification $cert)
    {
        // DB handles cert_id, status (default 1), created_at, and deleted_at
        $sql = 'INSERT INTO certification (user_id, name, issuing_organization, issue_date, expiration_date, cert_url)
                VALUES (:user_id, :name, :issuing_organization, :issue_date, :expiration_date, :cert_url)';

        $stmt = $this->pdo->prepare($sql);

        $success = $stmt->execute([
            ':user_id' => $cert->getUserId(),
            ':name' => $cert->getName(),
            ':issuing_organization' => $cert->getIssuingOrganization(),
            ':issue_date' => $cert->getIssueDate(),
            ':expiration_date' => $cert->getExpirationDate(),
            ':cert_url' => $cert->getCertUrl()
        ]);

        if ($success) {
            $cert->setCertId($this->pdo->lastInsertId());
            return true;
        }

        return false;
    }

    public function updateCertification($id, Certification $cert)
    {
        $sql = 'UPDATE certification
                SET name = :name, 
                    issuing_organization = :issuing_organization, 
                    issue_date = :issue_date, 
                    expiration_date = :expiration_date, 
                    cert_url = :cert_url,
                    certification_status = :status
                WHERE cert_id = :cert_id 
                AND deleted_at IS NULL 
                LIMIT 1';

        $stmt = $this->pdo->prepare($sql);

        $success = $stmt->execute([
            ':cert_id' => $id,
            ':name' => $cert->getName(),
            ':issuing_organization' => $cert->getIssuingOrganization(),
            ':issue_date' => $cert->getIssueDate(),
            ':expiration_date' => $cert->getExpirationDate(),
            ':cert_url' => $cert->getCertUrl(),
            ':status' => $cert->getCertificationStatus()
        ]);

        return $success;
    }

    public function softDeleteCertification($id)
    {
        $sql = 'UPDATE certification
                SET certification_status = 0, deleted_at = :deleted_at
                WHERE cert_id = :cert_id 
                AND deleted_at IS NULL 
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);

        $success = $stmt->execute([
            ':cert_id' => $id,
            ':deleted_at' => date('Y-m-d H:i:s')
        ]);

        return $success;
    }

    public function restoreCertification($id)
    {
        $sql = 'UPDATE certification
                SET certification_status = 1, deleted_at = NULL
                WHERE cert_id = :cert_id 
                AND deleted_at IS NOT NULL 
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);

        $success = $stmt->execute([
            ':cert_id' => $id
        ]);

        return $success;
    }

    // Helper method to map Database row to Certification Model
    private function mapRowToCertification(array $row)
    {
        return Certification::fromDatabase(
            $row['cert_id'],
            $row['user_id'],
            $row['name'],
            $row['issuing_organization'],
            $row['issue_date'],
            $row['expiration_date'],
            $row['cert_url'],
            $row['certification_status'],
            $row['created_at'],
            $row['deleted_at']
        );
    }



    // In the findActiveByDate method, I added an optional $userId parameter.
    // If you just call $repo->findActiveByDate('2026-04-24'), 
    // it will fetch all active certificates across your entire database. 
    // If you call $repo->findActiveByDate('2026-04-24', 5), 
    // it will fetch only the active certificates for User 
    // #5. This gives you maximum flexibility!
}
