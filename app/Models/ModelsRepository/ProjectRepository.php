<?php
require_once __DIR__ . '/../Project.php';
// findById(id)
// findAllActive(limit, offset)
// findByUser(userId)
// createProject(data)
// updateProject(id, data)
// softDeleteProject(id), restoreProject(id) 

class ProjectRepository
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function findById($id)
    {
        $sql = 'SELECT * FROM project 
                WHERE project_id = :project_id 
                AND deleted_at IS NULL
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':project_id' => $id]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            return null;
        }

        return $this->mapRowToProject($result);
    }

    public function findAllActive($limit, $offset, $ownerId)
    {
        $sql = 'SELECT * FROM project 
                WHERE deleted_at IS NULL 
                AND user_id = :user_id
                AND project_status = 1 
                ORDER BY project_id DESC
                LIMIT :limited OFFSET :offset';
        $stmt = $this->pdo->prepare($sql);

        // Bind LIMIT and OFFSET as integers to prevent SQL syntax errors
        $stmt->bindValue(':limited', (int) $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
        $stmt->bindValue(':user_id', (int) $ownerId, PDO::PARAM_INT);
        $stmt->execute();

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $projects = [];
        foreach ($results as $row) {
            $projects[] = $this->mapRowToProject($row);
        }

        return $projects;
    }

    public function findByUser($userId)
    {
        $sql = 'SELECT * FROM project 
                WHERE user_id = :user_id 
                AND deleted_at IS NULL 
                ORDER BY project_id DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':user_id' => $userId]);

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $projects = [];
        foreach ($results as $row) {
            $projects[] = $this->mapRowToProject($row);
        }

        return $projects;
    }

    public function findTrashedById($id)
    {
        $sql = 'SELECT * FROM project 
                WHERE project_id = :project_id 
                AND deleted_at IS NOT NULL
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':project_id' => $id]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            return null;
        }

        return $this->mapRowToProject($result);
    }

    public function createProject(Project $project)
    {
        // DB handles project_id, created_at, and deleted_at
        $sql = 'INSERT INTO project (user_id, name, description, repository_url, live_url, start_date, end_date, project_status)
                VALUES (:user_id, :name, :description, :repository_url, :live_url, :start_date, :end_date, :status)';

        $stmt = $this->pdo->prepare($sql);

        $success = $stmt->execute([
            ':user_id' => $project->getUserId(),
            ':name' => $project->getName(),
            ':description' => $project->getDescription(),
            ':repository_url' => $project->getRepositoryUrl(),
            ':live_url' => $project->getLiveUrl(),
            ':start_date' => $project->getStartDate(),
            ':end_date' => $project->getEndDate(),
            ':status' => $project->getProjectStatus()
        ]);

        if ($success) {
            $project->setProjectId($this->pdo->lastInsertId());
            return true;
        }

        return false;
    }

    public function updateProject($id, Project $project)
    {
        $sql = 'UPDATE project
                SET name = :name, 
                    description = :description, 
                    repository_url = :repository_url, 
                    live_url = :live_url, 
                    start_date = :start_date, 
                    end_date = :end_date, 
                    project_status = :status
                WHERE project_id = :project_id 
                AND deleted_at IS NULL 
                LIMIT 1';

        $stmt = $this->pdo->prepare($sql);

        $success = $stmt->execute([
            ':project_id' => $id,
            ':name' => $project->getName(),
            ':description' => $project->getDescription(),
            ':repository_url' => $project->getRepositoryUrl(),
            ':live_url' => $project->getLiveUrl(),
            ':start_date' => $project->getStartDate(),
            ':end_date' => $project->getEndDate(),
            ':status' => $project->getProjectStatus()
        ]);

        return $success;
    }

    public function softDeleteProject($id)
    {
        $sql = 'UPDATE project
                SET project_status = 0, deleted_at = :deleted_at
                WHERE project_id = :project_id 
                AND deleted_at IS NULL 
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);

        $success = $stmt->execute([
            ':project_id' => $id,
            ':deleted_at' => date('Y-m-d H:i:s')
        ]);

        return $success;
    }

    public function restoreProject($id)
    {
        $sql = 'UPDATE project
                SET project_status = 1, deleted_at = NULL
                WHERE project_id = :project_id 
                AND deleted_at IS NOT NULL 
                LIMIT 1';
        $stmt = $this->pdo->prepare($sql);

        $success = $stmt->execute([
            ':project_id' => $id
        ]);

        return $success;
    }
    //Suggested
    public function countActiveProjects()
    {
        $sql = 'SELECT COUNT(*) as total 
                FROM project 
                WHERE deleted_at IS NULL 
                AND project_status = 1';
        $stmt = $this->pdo->query($sql);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return (int) $result['total'];
    }

    //Suggested
    public function findAllForUser($limit, $offset)
    {
        // No WHERE clause for status or deleted_at, we want to see it all
        $sql = 'SELECT * FROM project 
                ORDER BY project_id DESC
                LIMIT :limit OFFSET :offset';
        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
        $stmt->execute();

        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $projects = [];
        foreach ($results as $row) {
            $projects[] = $this->mapRowToProject($row);
        }

        return $projects;
    }

    //Suggested
    public function permanentlyDelete($id)
    {
        $sql = 'DELETE FROM project WHERE project_id = :project_id LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':project_id' => $id]);
    }

    // Helper method to map Database row to Project Model
    private function mapRowToProject(array $row)
    {
        return Project::fromDatabase(
            $row['project_id'],
            $row['user_id'],
            $row['name'],
            $row['description'],
            $row['repository_url'],
            $row['live_url'],
            $row['start_date'],
            $row['end_date'],
            $row['project_status'],
            $row['created_at'],
            $row['deleted_at']
        );
    }
}
