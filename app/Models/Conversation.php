<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use DateTimeImmutable;

final class Conversation extends Model
{
    public function forContact(int $contactId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM conversations WHERE contact_id = :cid ORDER BY updated_at DESC');
        $stmt->execute(['cid' => $contactId]);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM conversations WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(int $contactId, ?string $subject = null): int
    {
        $now = (new DateTimeImmutable())->format('c');
        $stmt = $this->db->prepare('INSERT INTO conversations(contact_id, subject, created_at, updated_at) VALUES (:cid, :subject, :c, :u)');
        $stmt->execute([
            'cid' => $contactId,
            'subject' => $subject,
            'c' => $now,
            'u' => $now,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function touch(int $id): void
    {
        $now = (new DateTimeImmutable())->format('c');
        $stmt = $this->db->prepare('UPDATE conversations SET updated_at = :u WHERE id = :id');
        $stmt->execute(['u' => $now, 'id' => $id]);
    }
}


