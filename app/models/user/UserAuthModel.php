<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../config/database.php';

class UserAuthModel
{
    private PDO $db;
    private bool $hasAvatarColumn = false;

    public function __construct()
    {
        $this->db = DB::connect();
        $this->hasAvatarColumn = $this->ensureAvatarColumn();
    }

    public function findById(int $userId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT user_id, name, email, ' . $this->avatarSelect() . ' phone, gender, date_of_birth,
                    id_proof_type, id_proof_number, id_proof_image, address_line, city, state, country, pincode,
                    is_blocked, host_status
             FROM users WHERE user_id = :uid LIMIT 1'
        );
        $stmt->execute([':uid' => $userId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT user_id, name, email, ' . $this->avatarSelect() . ' password_hash, phone, is_blocked, host_status
             FROM users WHERE email = :email LIMIT 1'
        );
        $stmt->execute([':email' => $email]);
        $row = $stmt->fetch();
        return $row !== false ? $row : null;
    }

    public function emailExists(string $email): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        return (bool) $stmt->fetch();
    }

    public function emailExistsForOther(string $email, int $userId): bool
    {
        $stmt = $this->db->prepare(
            'SELECT 1 FROM users WHERE email = :email AND user_id != :uid LIMIT 1'
        );
        $stmt->execute([
            ':email' => $email,
            ':uid' => $userId,
        ]);
        return (bool) $stmt->fetch();
    }

    public function register(array $data): int
    {
        try {
            $params = [
                ':name'          => $data['name'],
                ':email'         => $data['email'],
                ':password_hash' => password_hash($data['password'], PASSWORD_BCRYPT),
                ':phone'         => $data['phone'],
                ':gender'        => $data['gender'],
                ':date_of_birth' => $data['date_of_birth'],
                ':id_proof_type' => $data['id_proof_type'],
                ':id_proof_number' => $data['id_proof_number'],
                ':id_proof_image'  => $data['id_proof_image'],
                ':address_line' => $data['address_line'],
                ':city'         => $data['city'],
                ':state'        => $data['state'],
                ':country'      => $data['country'],
                ':pincode'      => $data['pincode'],
            ];

            if ($this->hasAvatarColumn) {
                $stmt = $this->db->prepare(
                    'INSERT INTO users (
                        name, email, password_hash, avatar_url, phone, gender, date_of_birth,
                        id_proof_type, id_proof_number, id_proof_image,
                        address_line, city, state, country, pincode
                     ) VALUES (
                        :name, :email, :password_hash, :avatar_url, :phone, :gender, :date_of_birth,
                        :id_proof_type, :id_proof_number, :id_proof_image,
                        :address_line, :city, :state, :country, :pincode
                     )'
                );
                $params[':avatar_url'] = $data['avatar_url'] ?? null;
            } else {
                $stmt = $this->db->prepare(
                    'INSERT INTO users (
                        name, email, password_hash, phone, gender, date_of_birth,
                        id_proof_type, id_proof_number, id_proof_image,
                        address_line, city, state, country, pincode
                     ) VALUES (
                        :name, :email, :password_hash, :phone, :gender, :date_of_birth,
                        :id_proof_type, :id_proof_number, :id_proof_image,
                        :address_line, :city, :state, :country, :pincode
                     )'
                );
            }

            $stmt->execute($params);
            $newUserId = (int) $this->db->lastInsertId();

            // Insert into user_roles as 'guest' (default role for new users)
            $role = $this->db->prepare(
                "INSERT IGNORE INTO user_roles (user_id, role) VALUES (:uid, 'guest')"
            );
            $role->execute([':uid' => $newUserId]);

            return $newUserId;
        } catch (\PDOException $e) {
            die('<div style="padding:2rem;background:#fee;border:1px solid red;font-family:monospace">
                <h3>Register DB Error</h3>
                <p>' . htmlspecialchars($e->getMessage()) . '</p>
            </div>');
        }
    }

    public function verifyPassword(string $plain, string $hash): bool
    {
        return password_verify($plain, $hash);
    }

    public function updateProfile(int $userId, array $data): void
    {
        if ($this->hasAvatarColumn) {
            $this->db->prepare(
                'UPDATE users
                 SET name = :name,
                     email = :email,
                     phone = :phone,
                     gender = :gender,
                     date_of_birth = :date_of_birth,
                     id_proof_type = :id_proof_type,
                     id_proof_number = :id_proof_number,
                     id_proof_image = :id_proof_image,
                     address_line = :address_line,
                     city = :city,
                     state = :state,
                     country = :country,
                     pincode = :pincode,
                     avatar_url = :avatar_url
                 WHERE user_id = :uid'
            )->execute([
                ':name' => $data['name'],
                ':email' => $data['email'],
                ':phone' => $data['phone'],
                ':gender' => $data['gender'],
                ':date_of_birth' => $data['date_of_birth'],
                ':id_proof_type' => $data['id_proof_type'],
                ':id_proof_number' => $data['id_proof_number'],
                ':id_proof_image' => $data['id_proof_image'],
                ':address_line' => $data['address_line'],
                ':city' => $data['city'],
                ':state' => $data['state'],
                ':country' => $data['country'],
                ':pincode' => $data['pincode'],
                ':avatar_url' => $data['avatar_url'] ?? '',
                ':uid' => $userId,
            ]);
            return;
        }

        $this->db->prepare(
            'UPDATE users
             SET name = :name,
                 email = :email,
                 phone = :phone,
                 gender = :gender,
                 date_of_birth = :date_of_birth,
                 id_proof_type = :id_proof_type,
                 id_proof_number = :id_proof_number,
                 id_proof_image = :id_proof_image,
                 address_line = :address_line,
                 city = :city,
                 state = :state,
                 country = :country,
                 pincode = :pincode
             WHERE user_id = :uid'
        )->execute([
            ':name' => $data['name'],
            ':email' => $data['email'],
            ':phone' => $data['phone'],
            ':gender' => $data['gender'],
            ':date_of_birth' => $data['date_of_birth'],
            ':id_proof_type' => $data['id_proof_type'],
            ':id_proof_number' => $data['id_proof_number'],
            ':id_proof_image' => $data['id_proof_image'],
            ':address_line' => $data['address_line'],
            ':city' => $data['city'],
            ':state' => $data['state'],
            ':country' => $data['country'],
            ':pincode' => $data['pincode'],
            ':uid' => $userId,
        ]);
    }

     public function savePasswordResetToken(int $userId, string $plainToken): void
    {
        $this->db->prepare(
            'UPDATE user_password_resets SET used_at = NOW()
             WHERE user_id = :uid AND used_at IS NULL'
        )->execute([':uid' => $userId]);

        $this->db->prepare(
            'INSERT INTO user_password_resets (user_id, token_hash, expires_at)
             VALUES (:uid, :hash, DATE_ADD(NOW(), INTERVAL 30 MINUTE))'
        )->execute([
            ':uid'  => $userId,
            ':hash' => hash('sha256', $plainToken),
        ]);
    }

    //for forgot and reset password
    public function findValidResetToken(string $plainToken): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, user_id FROM user_password_resets
             WHERE token_hash = :hash AND used_at IS NULL AND expires_at > NOW()
             LIMIT 1'
        );
        $stmt->execute([':hash' => hash('sha256', $plainToken)]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function updatePassword(int $userId, string $newPassword): void
    {
        $this->db->prepare(
            'UPDATE users SET password_hash = :hash WHERE user_id = :uid'
        )->execute([
            ':hash' => password_hash($newPassword, PASSWORD_BCRYPT),
            ':uid'  => $userId,
        ]);
    }

    public function markTokenUsed(int $resetId): void
    {
        $this->db->prepare(
            'UPDATE user_password_resets SET used_at = NOW() WHERE id = :id'
        )->execute([':id' => $resetId]);
    }

    private function ensureAvatarColumn(): bool
    {
        try {
            $stmt = $this->db->query("SHOW COLUMNS FROM users LIKE 'avatar_url'");
            if ($stmt !== false && $stmt->fetch(PDO::FETCH_ASSOC)) {
                return true;
            }
        } catch (\Throwable) {
            // Continue to fallback ALTER attempts below.
        }

        try {
            $this->db->exec(
                'ALTER TABLE users
                 ADD COLUMN IF NOT EXISTS avatar_url VARCHAR(500) NULL AFTER password_hash'
            );
        } catch (\Throwable) {
            try {
                $this->db->exec(
                    'ALTER TABLE users
                     ADD COLUMN avatar_url VARCHAR(500) NULL AFTER password_hash'
                );
            } catch (\Throwable) {
                // Ignore and fall back to column detection below.
            }
        }

        try {
            $stmt = $this->db->query("SHOW COLUMNS FROM users LIKE 'avatar_url'");
            return $stmt !== false && (bool) $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (\Throwable) {
            return false;
        }
    }

    private function avatarSelect(): string
    {
        return $this->hasAvatarColumn ? 'avatar_url, ' : "'' AS avatar_url, ";
    }

}
