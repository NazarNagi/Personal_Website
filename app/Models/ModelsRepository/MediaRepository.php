<?php
require_once __DIR__ . '/../Media.php';

// findById(id)
// findAllActive(limit, offset)
// findByType(type, limit, offset)
// createMedia(data)
// updateMedia(id, data)
// softDeleteMedia(id), restoreMedia(id)


class MediaRepository
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function findById($id)
    {
        $sql = 'SELECT * FROM media 
                WHERE media_id = :media_id 
                AND deleted_at IS NULL
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':media_id' => $id]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            return null;
        }

        return $this->mapRowToMedia($result);
    }

    public function findAllActive($limit, $offset)
    {
        $sql = 'SELECT * FROM media 
                WHERE media_status = 1 
                AND deleted_at IS NULL 
                ORDER BY uploaded_at DESC
                LIMIT :limit OFFSET :offset';
        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $mediaList = [];
        foreach ($results as $row) {
            $mediaList[] = $this->mapRowToMedia($row);
        }

        return $mediaList;
    }

    public function countAllActive()
    {
        $sql = 'SELECT COUNT(*) FROM media 
                WHERE media_status = 1 
                AND deleted_at IS NULL';
        $stmt = $this->pdo->query($sql);
        return (int) $stmt->fetchColumn();
    }

    public function findByType($type, $limit, $offset)
    {
        $sql = 'SELECT * FROM media 
                WHERE media_type = :media_type 
                AND media_status = 1 
                AND deleted_at IS NULL 
                ORDER BY uploaded_at DESC
                LIMIT :limit OFFSET :offset';
        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(':media_type', $type, PDO::PARAM_STR);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $mediaList = [];
        foreach ($results as $row) {
            $mediaList[] = $this->mapRowToMedia($row);
        }

        return $mediaList;
    }

    public function countByType($type)
    {
        $sql = 'SELECT COUNT(*) FROM media 
                WHERE media_type = :media_type 
                AND media_status = 1 
                AND deleted_at IS NULL';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':media_type' => $type]);
        return (int) $stmt->fetchColumn();
    }

    // --- ADDED FOR SERVER CLEANUP ---
    public function findTrashedMedia()
    {
        $sql = 'SELECT * FROM media 
                WHERE media_status = 0 
                OR deleted_at IS NOT NULL';
        $stmt = $this->pdo->query($sql);

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $mediaList = [];
        foreach ($results as $row) {
            $mediaList[] = $this->mapRowToMedia($row);
        }

        return $mediaList;
    }

    public function createMedia(Media $media)
    {
        $sql = 'INSERT INTO media (uploaded_by, file_url, file_name, media_type, file_size_bytes)
                VALUES (:uploaded_by, :file_url, :file_name, :media_type, :file_size_bytes)';

        $stmt = $this->pdo->prepare($sql);

        $success = $stmt->execute([
            ':uploaded_by'     => $media->getUploadedBy(),
            ':file_url'        => $media->getFileUrl(),
            ':file_name'       => $media->getFileName(),
            ':media_type'      => $media->getMediaType(),
            ':file_size_bytes' => $media->getFileSizeBytes()
        ]);

        if ($success) {
            // Optional: return the ID of the newly inserted media, very useful for Junction Tables
            $created = $this->findById($this->pdo->lastInsertId());
            return $created->getMediaId();
        }

        return false;
    }

    public function updateMedia($id, Media $media)
    {
        $sql = 'UPDATE media
                SET file_url = :file_url, 
                    file_name = :file_name, 
                    media_type = :media_type, 
                    file_size_bytes = :file_size_bytes, 
                    media_status = :status
                WHERE media_id = :media_id 
                AND deleted_at IS NULL 
                LIMIT 1';

        $stmt = $this->pdo->prepare($sql);

        $success = $stmt->execute([
            ':media_id'        => $id,
            ':file_url'        => $media->getFileUrl(),
            ':file_name'       => $media->getFileName(),
            ':media_type'      => $media->getMediaType(),
            ':file_size_bytes' => $media->getFileSizeBytes(),
            ':status'          => $media->getMediaStatus()
        ]);

        return $success;
    }

    public function softDeleteMedia($id)
    {
        $sql = 'UPDATE media
                SET media_status = 0, deleted_at = :deleted_at
                WHERE media_id = :media_id 
                AND deleted_at IS NULL 
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':media_id'   => $id,
            ':deleted_at' => date('Y-m-d H:i:s')
        ]);
    }

    public function restoreMedia($id)
    {
        $sql = 'UPDATE media
                SET media_status = 1, deleted_at = NULL
                WHERE media_id = :media_id 
                AND deleted_at IS NOT NULL 
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([':media_id' => $id]);
    }

    // --- ADDED FOR SERVER CLEANUP ---
    public function permanentlyDeleteMedia($id)
    {
        $sql = 'DELETE FROM media WHERE media_id = :media_id LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':media_id' => $id]);
    }

    public function findByUser($userId, $limit = 100, $offset = 0)
    {
        $sql = 'SELECT * FROM media
                WHERE uploaded_by = :uploaded_by
                AND media_status = 1
                AND deleted_at IS NULL
                ORDER BY uploaded_at DESC
                LIMIT :limit OFFSET :offset';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':uploaded_by', (int)$userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit',       (int)$limit,  PDO::PARAM_INT);
        $stmt->bindValue(':offset',      (int)$offset, PDO::PARAM_INT);
        $stmt->execute();

        $mediaList = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $mediaList[] = $this->mapRowToMedia($row);
        }
        return $mediaList;
    }

    private function mapRowToMedia(array $row)
    {
        return Media::fromDatabase(
            $row['media_id'],
            $row['file_url'],
            $row['file_name'],
            $row['media_type'],
            $row['file_size_bytes'],
            $row['media_status'],
            $row['uploaded_at'],
            $row['deleted_at'],
            $row['uploaded_by'] ?? null
        );
    }
}
