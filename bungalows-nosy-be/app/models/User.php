<?php

namespace app\models;

use Flight;
use InvalidArgumentException;
use PDO;

class User
{
    public const TABLE = 'users';

    public $id = null;
    public $email;
    public $password_hash;
    public $active = 1;
    public $role_id;

    public static function lister(): array
    {
        return Flight::db()->runQuery('SELECT * FROM users ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function trouver(int $id): ?array
    {
        return Flight::db()->runQuery('SELECT * FROM users WHERE id = ?', [$id])->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function creer(array $data): int
    {
        $data = self::validerDonnees($data);
        return (int) Flight::db()->insert('users', $data);
    }

    public static function modifier(int $id, array $data): bool
    {
        $data = self::validerDonnees($data);
        return Flight::db()->update('users', $data, 'id = ?', [$id]) > 0;
    }

    public static function supprimer(int $id): bool
    {
        return Flight::db()->delete('users', 'id = ?', [$id]) > 0;
    }

    public static function findByEmail(string $email): ?array
    {
        $pdo = Flight::db();
        $statement = $pdo->prepare(
            'SELECT u.id, u.email, u.password_hash, u.active, r.label AS role
             FROM users u JOIN roles r ON r.id = u.role_id
             WHERE u.email = ?'
        );
        $statement->execute([$email]);
        return $statement->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function findActiveById(string $id): ?array
    {
        $pdo = Flight::db();
        $statement = $pdo->prepare(
            'SELECT u.id, u.email, u.active, r.label AS role
             FROM users u JOIN roles r ON r.id = u.role_id
             WHERE u.id = ? AND u.active = TRUE'
        );
        $statement->execute([$id]);
        return $statement->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function findAll(): array
    {
        $pdo = Flight::db();
        return $pdo->query(
            'SELECT u.id, u.email, u.active, r.label AS role
             FROM users u JOIN roles r ON r.id = u.role_id ORDER BY u.id'
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function toggleActive(string $id, int $actorId): bool
    {
        $pdo = Flight::db();
        $pdo->beginTransaction();
        try {
            $statement = $pdo->prepare('UPDATE users SET active = NOT active WHERE id = ?');
            $statement->execute([$id]);
            $changed = $statement->rowCount() > 0;
            if ($changed) {
                AuditLog::record('STATUS_CHANGED', $actorId, 'USER', (int) $id);
            }
            $pdo->commit();
            return $changed;
        } catch (\Throwable $error) {
            $pdo->rollBack();
            throw $error;
        }
    }

    private static function validerDonnees(array $data): array
    {
        $columns = get_class_vars(self::class);
        unset($columns['id']);
        if (!$data || array_diff_key($data, $columns)) {
            throw new InvalidArgumentException('Fournissez des champs du modèle, sans id.');
        }
        foreach ($data as $column => $value) {
            if ($value !== null && !is_scalar($value)) {
                throw new InvalidArgumentException('Chaque valeur doit être scalaire ou null.');
            }
            // SimplePdo lie les booléens comme des chaînes ; SQLite attend 0 ou 1.
            if (is_bool($value)) {
                $data[$column] = (int) $value;
            }
        }
        return $data;
    }
}
