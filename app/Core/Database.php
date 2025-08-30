<?php
declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;

final class Database
{
    private static ?PDO $pdo = null;

    public static function getConnection(): PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        $dbPath = DB_DATABASE;
        $dbDir = dirname($dbPath);
        
        // Create directory if it doesn't exist
        if (!is_dir($dbDir)) {
            if (!mkdir($dbDir, 0777, true) && !is_dir($dbDir)) {
                error_log(sprintf('Failed to create database directory: %s', $dbDir));
                throw new RuntimeException(sprintf('Directory "%s" was not created', $dbDir));
            }
        }

        try {
            self::$pdo = new PDO('sqlite:' . $dbPath, '', '', [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
            
            // Enable foreign key constraints
            self::$pdo->exec('PRAGMA foreign_keys = ON;');
            
        } catch (PDOException $e) {
            error_log('Database connection failed: ' . $e->getMessage());
            throw new RuntimeException('Database connection failed: ' . $e->getMessage(), 0, $e);
        }

        return self::$pdo;
    }
}
