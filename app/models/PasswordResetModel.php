<?php
require_once __DIR__ . '/../core/Model.php';

class PasswordResetModel extends Model
{
    public function create(int $userId, string $plainToken, DateTimeImmutable $expiresAt): void
    {
        $hash = $this->hashToken($plainToken);
        $this->deleteExisting($userId);

        $stmt = $this->db->prepare("
            INSERT INTO password_resets (utilisateur_id, token, expires_at)
            VALUES (:user_id, :token, :expires_at)
        ");

        $stmt->execute([
            ':user_id' => $userId,
            ':token' => $hash,
            ':expires_at' => $expiresAt->format('Y-m-d H:i:s'),
        ]);
    }

    public function deleteExisting(int $userId): void
    {
        $stmt = $this->db->prepare("DELETE FROM password_resets WHERE utilisateur_id = ?");
        $stmt->execute([$userId]);
    }

    public function purgeExpired(): void
    {
        $stmt = $this->db->prepare("DELETE FROM password_resets WHERE expires_at < NOW() OR used_at IS NOT NULL");
        $stmt->execute();
    }

    public function findValid(string $plainToken)
    {
        $hash = $this->hashToken($plainToken);
        $stmt = $this->db->prepare("
            SELECT pr.*, u.email, u.nom
            FROM password_resets pr
            INNER JOIN utilisateurs u ON u.id = pr.utilisateur_id
            WHERE pr.token = :token
              AND pr.used_at IS NULL
              AND pr.expires_at > NOW()
            LIMIT 1
        ");
        $stmt->execute([':token' => $hash]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function markUsed(int $id): void
    {
        $stmt = $this->db->prepare("UPDATE password_resets SET used_at = NOW() WHERE id = ?");
        $stmt->execute([$id]);
    }

    private function hashToken(string $token): string
    {
        return hash('sha256', $token);
    }
}

