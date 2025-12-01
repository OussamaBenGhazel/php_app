<?php
require_once __DIR__ . '/../core/Model.php';

class RegistrationModel extends Model
{
    public function all(): array
    {
        $sql = "SELECT r.*, a.titre, a.jour, a.heure, a.coach_id, u.nom AS adherent_nom, c.nom AS coach_nom
                FROM inscriptions r
                INNER JOIN activites a ON a.id = r.activite_id
                INNER JOIN utilisateurs u ON u.id = r.utilisateur_id
                LEFT JOIN utilisateurs c ON c.id = a.coach_id
                ORDER BY r.created_at DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id)
    {
        $stmt = $this->db->prepare("SELECT * FROM inscriptions WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findByUser(int $userId): array
    {
        $sql = "SELECT r.*, a.titre, a.jour, a.heure
                FROM inscriptions r
                INNER JOIN activites a ON a.id = r.activite_id
                WHERE r.utilisateur_id = ?
                ORDER BY a.jour, a.heure";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findByUserAndActivity(int $userId, int $activityId)
    {
        $stmt = $this->db->prepare("SELECT * FROM inscriptions WHERE utilisateur_id = ? AND activite_id = ?");
        $stmt->execute([$userId, $activityId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function countForActivity(int $activityId): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM inscriptions WHERE activite_id = ?");
        $stmt->execute([$activityId]);
        return (int)$stmt->fetchColumn();
    }

    public function create(int $userId, int $activityId): int
    {
        $stmt = $this->db->prepare("INSERT INTO inscriptions (utilisateur_id, activite_id) VALUES (?, ?)");
        $stmt->execute([$userId, $activityId]);
        return (int)$this->db->lastInsertId();
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM inscriptions WHERE id = ?");
        $stmt->execute([$id]);
    }

    public function deleteByUserAndActivity(int $userId, int $activityId): void
    {
        $stmt = $this->db->prepare("DELETE FROM inscriptions WHERE utilisateur_id = ? AND activite_id = ?");
        $stmt->execute([$userId, $activityId]);
    }

    public function countAll(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) FROM inscriptions");
        return (int)$stmt->fetchColumn();
    }
}

