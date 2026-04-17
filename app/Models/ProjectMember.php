<?php

class ProjectMember
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function getMembersByProjectId(int $projectId): array
    {
        $sql = "SELECT pm.*, u.name, u.email
                FROM project_members pm
                INNER JOIN users u ON u.id = pm.user_id
                WHERE pm.project_id = :project_id
                ORDER BY pm.created_at ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'project_id' => $projectId,
        ]);

        return $stmt->fetchAll();
    }

    public function addMember(int $projectId, int $userId, string $memberRole): bool
    {
        $sql = "INSERT INTO project_members (project_id, user_id, member_role)
                VALUES (:project_id, :user_id, :member_role)";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'project_id' => $projectId,
            'user_id' => $userId,
            'member_role' => $memberRole,
        ]);
    }

    public function updateMemberRole(int $projectId, int $userId, string $memberRole): bool
    {
        $sql = "UPDATE project_members
                SET member_role = :member_role
                WHERE project_id = :project_id
                    AND user_id = :user_id";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'member_role' => $memberRole,
            'project_id' => $projectId,
            'user_id' => $userId,
        ]);
    }

    public function removeMember(int $projectId, int $userId): bool
    {
        $sql = "DELETE FROM project_members
                WHERE project_id = :project_id
                    AND user_id = :user_id";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'project_id' => $projectId,
            'user_id' => $userId,
        ]);
    }

    public function isMember(int $projectId, int $userId): bool
    {
        $sql = "SELECT 1 FROM project_members
                WHERE project_id = :project_id AND user_id = :user_id
                LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'project_id' => $projectId,
            'user_id' => $userId,
        ]);

        return (bool) $stmt->fetchColumn();
    }

    public function getRoleForUser(int $projectId, int $userId): ?string
    {
        $sql = "SELECT member_role
                FROM project_members
                WHERE project_id = :project_id
                    AND user_id = :user_id
                LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'project_id' => $projectId,
            'user_id' => $userId,
        ]);

        $role = $stmt->fetchColumn();
        return $role !== false ? (string) $role : null;
    }
}
