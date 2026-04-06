<?php

namespace App\Models;

use Exception;
use PDOException;

class User extends BaseModel
{
    public function find(int $userId): array
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$userId]);

        return $stmt->fetch();
    }

    public function save(array $data): bool
    {
        $hashed = password_hash($data['password'], PASSWORD_DEFAULT);

        $stmt = $this->db->prepare(
            "INSERT INTO users (login, email, phone, password) VALUES 
                (?, ?, ?, ?)"
        );

        $this->db->beginTransaction();

        try {
            $stmt->execute([
                $data['login'],
                $data['email'],
                $data['phone'],
                $hashed
            ]);
        } catch(PDOException $e) {
            $this->db->rollBack();

            $this->exception = $e;

            return false;
        }

        $this->lastInstertedId = $this->db->lastInsertId();

        $this->db->commit();

        return true;
    }

    public function update(int $userId, array $data): bool
    {
        $db = $this->db;

        $sets = [];
        foreach ($data as $column => $value) {
            $sets[] = "{$column} = :{$column}";
        }

        $setSql = implode(',', $sets);

        $data['id'] = $userId;

        $stmt = $db->prepare(
            "UPDATE users SET $setSql
             WHERE id = :id"     
        );

        $db->beginTransaction();

        try {
            $stmt->execute($data);
        } catch (PDOException $e) {
            $db->rollBack();
            $this->exception = $e;

            return false;
        }

        $db->commit();

        return true;
    }

    public function updatePassword(int $userId, string $newPassword): bool
    {
        try {
            $hashed = password_hash($newPassword, PASSWORD_DEFAULT);

            $stmt = $this->db->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$hashed, $userId]);
        } catch (Exception $e) {
            error_log($e, 3, __DIR__ . '/../logs/errors.log');
            return false;
        }

        return true;
    }

    public function verify(string $phoneOrEmail, string $password): array | false
    {
        $db = $this->db;

        $stmt = $db->prepare(
            "SELECT * FROM users 
             WHERE phone = ? OR email = ?"
        );
        $stmt->execute([$phoneOrEmail, $phoneOrEmail]);

        $row = $stmt->fetch();

        if (empty($row)) {
            return false;
        }

        if (!password_verify($password, $row['password'])) {
            return false;
        }

        return $row;
        
    }

    public function getException(): PDOException | null
    {
        return $this->exception ?? null;
    }

    public function getLastInsertId(): int
    {
        return $this->lastInstertedId;
    }
}