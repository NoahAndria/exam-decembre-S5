<?php

namespace app\models;

use Flight;
use InvalidArgumentException;
use PDO;

class Role
{
    public const TABLE = 'roles';

    public $id = null;
    public $label;

    public static function lister(): array
    {
        return Flight::db()->runQuery('SELECT * FROM roles ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function trouver(int $id): ?array
    {
        return Flight::db()->runQuery('SELECT * FROM roles WHERE id = ?', [$id])->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function creer(array $data): int
    {
        $data = self::validerDonnees($data);
        return (int) Flight::db()->insert('roles', $data);
    }

    public static function modifier(int $id, array $data): bool
    {
        $data = self::validerDonnees($data);
        return Flight::db()->update('roles', $data, 'id = ?', [$id]) > 0;
    }

    public static function supprimer(int $id): bool
    {
        return Flight::db()->delete('roles', 'id = ?', [$id]) > 0;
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
