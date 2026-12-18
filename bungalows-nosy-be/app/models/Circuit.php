<?php

namespace app\models;

use Flight;
use InvalidArgumentException;
use PDO;

class Circuit
{
    public const TABLE = 'circuit';

    public $id = null;
    public $label;
    public $duree_estimee_minutes;
    public $prix_ar;
    public $deleted_at = null;

    public static function lister(): array
    {
        return Flight::db()->runQuery('SELECT * FROM circuit ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function trouver(int $id): ?array
    {
        return Flight::db()->runQuery('SELECT * FROM circuit WHERE id = ?', [$id])->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function creer(array $data): int
    {
        $data = self::validerDonnees($data);
        return (int) Flight::db()->insert('circuit', $data);
    }

    public static function modifier(int $id, array $data): bool
    {
        $data = self::validerDonnees($data);
        return Flight::db()->update('circuit', $data, 'id = ?', [$id]) > 0;
    }

    public static function supprimer(int $id): bool
    {
        return Flight::db()->delete('circuit', 'id = ?', [$id]) > 0;
    }

    public static function findAll(): array
    {
        $pdo = Flight::db();
        return $pdo->query('SELECT id, label, duree_estimee_minutes, prix_ar FROM circuit WHERE deleted_at IS NULL ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function findById(string $id): ?array
    {
        $pdo = Flight::db();
        $statement = $pdo->prepare('SELECT id, label, duree_estimee_minutes, prix_ar FROM circuit WHERE id = ? AND deleted_at IS NULL');
        $statement->execute([$id]);
        return $statement->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function update(string $id, string $label, int $duration, int $price): bool
    {
        $pdo = Flight::db();
        $statement = $pdo->prepare('UPDATE circuit SET label = ?, duree_estimee_minutes = ?, prix_ar = ? WHERE id = ? AND deleted_at IS NULL');
        $statement->execute([$label, $duration, $price, $id]);
        return $statement->rowCount() > 0;
    }

    public static function archives(): array
    {
        return Flight::db()->runQuery("SELECT id, 'circuits' AS type, label AS label, deleted_at
            FROM circuit WHERE deleted_at IS NOT NULL")->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function archiver(string $id): bool
    {
        return Flight::db()->runQuery('UPDATE circuit SET deleted_at = CURRENT_TIMESTAMP
            WHERE id = ? AND deleted_at IS NULL', [$id])->rowCount() === 1;
    }

    public static function restaurer(string $id): bool
    {
        return Flight::db()->runQuery('UPDATE circuit SET deleted_at = NULL
            WHERE id = ? AND deleted_at IS NOT NULL', [$id])->rowCount() === 1;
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
