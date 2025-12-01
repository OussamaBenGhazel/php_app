<?php
require_once __DIR__ . '/../core/Model.php';

class ActivityModel extends Model
{
    public function all(): array
    {
        $sql = "SELECT a.*, u.nom AS coach_nom
                FROM activites a
                LEFT JOIN utilisateurs u ON u.id = a.coach_id
                ORDER BY a.jour, a.heure";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id)
    {
        $stmt = $this->db->prepare("SELECT * FROM activites WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create(array $data): int
    {
        $sql = "INSERT INTO activites (titre, description, jour, heure, capacite, coach_id)
                VALUES (:titre, :description, :jour, :heure, :capacite, :coach_id)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':titre' => $data['titre'],
            ':description' => $data['description'],
            ':jour' => $data['jour'],
            ':heure' => $data['heure'],
            ':capacite' => $data['capacite'],
            ':coach_id' => $data['coach_id'],
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $sql = "UPDATE activites
                SET titre = :titre,
                    description = :description,
                    jour = :jour,
                    heure = :heure,
                    capacite = :capacite,
                    coach_id = :coach_id
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':titre' => $data['titre'],
            ':description' => $data['description'],
            ':jour' => $data['jour'],
            ':heure' => $data['heure'],
            ':capacite' => $data['capacite'],
            ':coach_id' => $data['coach_id'],
            ':id' => $id,
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM activites WHERE id = ?");
        $stmt->execute([$id]);
    }

    public function forCoach(int $coachId): array
    {
        $stmt = $this->db->prepare("SELECT * FROM activites WHERE coach_id = ? ORDER BY jour, heure");
        $stmt->execute([$coachId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countAll(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) FROM activites");
        return (int)$stmt->fetchColumn();
    }
}

