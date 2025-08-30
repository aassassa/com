<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use PDO;
use PDOException;
use DateTimeImmutable;
use Exception;

final class User extends Model
{
    protected string $table = 'users';
    
    /**
     * Trouve un utilisateur par son email
     */
    public function findByEmail(string $email): ?array
    {
        try {
            $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE email = :email AND is_active = 1");
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            return $user ?: null;
        } catch (PDOException $e) {
            error_log("Error in findByEmail: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Trouve un utilisateur par son ID (alias de find pour la rétrocompatibilité)
     */
    public function findById(int $id): ?array
    {
        return $this->find($id);
    }
    
    /**
     * Trouve un utilisateur par son ID
     */
    public function find(int $id): ?array
    {
        try {
            $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id AND is_active = 1");
            $stmt->execute(['id' => $id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            return $user ?: null;
        } catch (PDOException $e) {
            error_log("Error in find: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Crée un nouvel utilisateur
     */
    public function create(array $data): int
    {
        try {
            $now = (new DateTimeImmutable())->format('Y-m-d H:i:s');
            
            // Préparer les champs et les valeurs
            $fields = array_merge($data, [
                'created_at' => $now,
                'updated_at' => $now,
                'is_active' => 1
            ]);
            
            // Hacher le mot de passe s'il est fourni
            if (isset($fields['password'])) {
                $fields['password'] = password_hash($fields['password'], PASSWORD_BCRYPT, ['cost' => HASH_COST]);
            }
            
            // Construire la requête SQL
            $columns = implode(', ', array_keys($fields));
            $placeholders = ':' . implode(', :', array_keys($fields));
            
            $sql = "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute($fields);
            
            return (int)$this->db->lastInsertId();
            
        } catch (PDOException $e) {
            error_log("Error in create: " . $e->getMessage());
            throw new Exception("Une erreur est survenue lors de la création de l'utilisateur");
        }
    }
    
    /**
     * Met à jour la date de dernière connexion
     */
    public function updateLastLogin(int $id): bool
    {
        try {
            $now = (new DateTimeImmutable())->format('Y-m-d H:i:s');
            
            $stmt = $this->db->prepare("
                UPDATE {$this->table} 
                SET last_login = :last_login, 
                    updated_at = :updated_at 
                WHERE id = :id
            ");
            
            return $stmt->execute([
                'last_login' => $now,
                'updated_at' => $now,
                'id' => $id
            ]);
            
        } catch (PDOException $e) {
            error_log("Error in updateLastLogin: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Vérifie les identifiants de l'utilisateur
     */
    public function verifyPassword(string $email, string $password): ?array
    {
        try {
            $user = $this->findByEmail($email);
            if (!$user) {
                return null;
            }
            
            if (password_verify($password, $user['password'])) {
                return $user;
            }
            
            return null;
            
        } catch (Exception $e) {
            error_log("Error in verifyPassword: " . $e->getMessage());
            return null;
        }
    }
    
    public function getAll(): array
    {
        $stmt = $this->db->query('SELECT id, name, email, role, is_active, last_login, created_at FROM users ORDER BY created_at DESC');
        return $stmt->fetchAll();
    }
    
    public function getActiveAgents(): array
    {
        $stmt = $this->db->prepare('SELECT id, name, email FROM users WHERE role = "agent" AND is_active = 1 ORDER BY name');
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function update(int $id, array $data): bool
    {
        $allowedFields = ['name', 'email', 'role', 'is_active'];
        $updates = [];
        $params = ['id' => $id];
        
        foreach ($data as $field => $value) {
            if (in_array($field, $allowedFields)) {
                $updates[] = "$field = :$field";
                $params[$field] = $value;
            }
        }
        
        if (empty($updates)) {
            return false;
        }
        
        $params['updated_at'] = (new DateTimeImmutable())->format('c');
        $updates[] = 'updated_at = :updated_at';
        
        $sql = 'UPDATE users SET ' . implode(', ', $updates) . ' WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute($params);
    }
    
    public function delete(int $id): bool
    {
        // Soft delete - marquer comme inactif
        return $this->update($id, ['is_active' => 0]);
    }
    
    public function hasPermission(int $userId, string $resource, string $action): bool
    {
        $stmt = $this->db->prepare('
            SELECT COUNT(*) FROM permissions p
            JOIN users u ON u.role = p.role
            WHERE u.id = :user_id AND p.resource = :resource AND p.action = :action
        ');
        
        $stmt->execute([
            'user_id' => $userId,
            'resource' => $resource,
            'action' => $action
        ]);
        
        return $stmt->fetchColumn() > 0;
    }
}
