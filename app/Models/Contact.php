<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use PDO;
use DateTimeImmutable;

final class Contact extends Model
{
    public function all(): array
    {
        $stmt = $this->db->query('SELECT * FROM contacts ORDER BY created_at DESC');
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM contacts WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByPhone(string $phone): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM contacts WHERE phone = :phone');
        $stmt->execute(['phone' => $phone]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $name, string $phone): int
    {
        $now = (new DateTimeImmutable())->format('c');
        $stmt = $this->db->prepare('INSERT INTO contacts(name, phone, created_at, updated_at) VALUES (:name, :phone, :c, :u)');
        $stmt->execute([
            'name' => $name,
            'phone' => $phone,
            'c' => $now,
            'u' => $now,
        ]);
        return (int)$this->db->lastInsertId();
    }
}


