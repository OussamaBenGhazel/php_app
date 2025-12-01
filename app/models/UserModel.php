<?php
require_once __DIR__ . '/../core/Model.php';

class UserModel extends Model
{
    public function findByEmail(string $email)
    {
        $stmt = $this->db->prepare("SELECT * FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function find(int $id)
    {
        $stmt = $this->db->prepare("SELECT * FROM utilisateurs WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function all(): array
    {
        $stmt = $this->db->query("SELECT * FROM utilisateurs ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare("INSERT INTO utilisateurs (nom, email, password, role) VALUES (:nom, :email, :password, :role)");
        $stmt->execute([
            ':nom' => $data['nom'],
            ':email' => $data['email'],
            ':password' => $data['password'],
            ':role' => $data['role'],
        ]);

        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $fields = ['nom = :nom', 'email = :email', 'role = :role'];
        $params = [
            ':nom' => $data['nom'],
            ':email' => $data['email'],
            ':role' => $data['role'],
            ':id' => $id,
        ];

        if (!empty($data['password'])) {
            $fields[] = 'password = :password';
            $params[':password'] = $data['password'];
        }

        $sql = "UPDATE utilisateurs SET " . implode(', ', $fields) . " WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM utilisateurs WHERE id = ?");
        $stmt->execute([$id]);
    }

    public function updatePassword(int $id, string $hashedPassword): void
    {
        $stmt = $this->db->prepare("UPDATE utilisateurs SET password = :password WHERE id = :id");
        $stmt->execute([
            ':password' => $hashedPassword,
            ':id' => $id,
        ]);
    }

    public function countByRole(): array
    {
        $stmt = $this->db->query("SELECT role, COUNT(*) as total FROM utilisateurs GROUP BY role");
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $counts = ['admin' => 0, 'entraineur' => 0, 'adherent' => 0];
        foreach ($results as $row) {
            $counts[$row['role']] = (int)$row['total'];
        }
        return $counts;
    }

    public function coaches(): array
    {
        $stmt = $this->db->query("SELECT id, nom FROM utilisateurs WHERE role = 'entraineur' ORDER BY nom");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function members(): array
    {
        $stmt = $this->db->query("SELECT id, nom FROM utilisateurs WHERE role = 'adherent' ORDER BY nom");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
