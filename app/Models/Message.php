<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use DateTimeImmutable;

final class Message extends Model
{
    public function forConversation(int $conversationId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM messages WHERE conversation_id = :cid ORDER BY id ASC');
        $stmt->execute(['cid' => $conversationId]);
        return $stmt->fetchAll();
    }

    public function create(int $conversationId, int $contactId, int $userId, string $content, string $direction, string $status = 'sent'): int
    {
        $now = (new DateTimeImmutable())->format('c');
        $stmt = $this->db->prepare('INSERT INTO messages(conversation_id, user_id, content, direction, status, created_at) VALUES (:cid, :uid, :content, :dir, :status, :c)');
        $stmt->execute([
            'cid' => $conversationId,
            'uid' => $userId,
            'content' => $content,
            'dir' => $direction,
            'status' => $status,
            'c' => $now,
        ]);
        return (int)$this->db->lastInsertId();
    }
    
    public function updateStatus(int $id, string $status): void
    {
        $stmt = $this->db->prepare('UPDATE messages SET status = :status WHERE id = :id');
        $stmt->execute(['status' => $status, 'id' => $id]);
    }
    
    public function getStatusText(string $status): string
    {
        return match($status) {
            'sent' => 'Envoyé',
            'delivered' => 'Délivré',
            'read' => 'Lu',
            'failed' => 'Échec',
            'pending' => 'En attente',
            default => $status
        };
    }
}


