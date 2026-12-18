<?php

namespace app\models;

use Flight;
use InvalidArgumentException;
use PDO;

class PasswordResetToken
{
    public const TABLE = 'password_reset_token';

    public $id = null;
    public $user_id;
    public $token_hash;
    public $expires_at;
    public $used_at = null;

    public static function lister(): array
    {
        return Flight::db()->runQuery('SELECT * FROM password_reset_token ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function trouver(int $id): ?array
    {
        return Flight::db()->runQuery('SELECT * FROM password_reset_token WHERE id = ?', [$id])->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function creer(array $data): int
    {
        $data = self::validerDonnees($data);
        return (int) Flight::db()->insert('password_reset_token', $data);
    }

    public static function modifier(int $id, array $data): bool
    {
        $data = self::validerDonnees($data);
        return Flight::db()->update('password_reset_token', $data, 'id = ?', [$id]) > 0;
    }

    public static function supprimer(int $id): bool
    {
        return Flight::db()->delete('password_reset_token', 'id = ?', [$id]) > 0;
    }

    public static function issue(int $clientId, string $tokenHash, string $expiresAt): void
    {
        $pdo = Flight::db();
        $statement = $pdo->prepare('UPDATE password_reset_token SET expires_at = CURRENT_TIMESTAMP
            WHERE user_id = ? AND used_at IS NULL AND expires_at > CURRENT_TIMESTAMP');
        $statement->execute([$clientId]);

        $statement = $pdo->prepare('INSERT INTO password_reset_token (user_id, token_hash, expires_at)
            VALUES (?, ?, ?)');
        $statement->execute([$clientId, $tokenHash, $expiresAt]);
    }

    public static function isActive(string $tokenHash): bool
    {
        $pdo = Flight::db();
        $statement = $pdo->prepare('SELECT 1 FROM password_reset_token
            WHERE token_hash = ? AND used_at IS NULL AND expires_at > CURRENT_TIMESTAMP');
        $statement->execute([$tokenHash]);
        return (bool) $statement->fetchColumn();
    }

    public static function complete(string $tokenHash, string $passwordHash): bool
    {
        $pdo = Flight::db();
        $pdo->beginTransaction();
        try {
            $statement = $pdo->prepare('UPDATE password_reset_token SET used_at = CURRENT_TIMESTAMP
                WHERE token_hash = ? AND used_at IS NULL AND expires_at > CURRENT_TIMESTAMP');
            $statement->execute([$tokenHash]);
            if ($statement->rowCount() !== 1) {
                $pdo->rollBack();
                return false;
            }

            $statement = $pdo->prepare('UPDATE client SET mdp_hash = ?
                WHERE id = (SELECT user_id FROM password_reset_token WHERE token_hash = ?)');
            $statement->execute([$passwordHash, $tokenHash]);
            $pdo->commit();
            return true;
        } catch (\Throwable $error) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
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
