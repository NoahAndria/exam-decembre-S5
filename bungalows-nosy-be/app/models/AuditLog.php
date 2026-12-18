<?php

namespace app\models;

use Flight;
use InvalidArgumentException;
use PDO;

class AuditLog
{
    public const TABLE = 'AuditLog';

    public $id = null;
    public $action_code;
    public $acteur_id = null;
    public $cible_type = null;
    public $cible_id = null;
    // SQLite supplies the UTC timestamp when the row is inserted.
    public $date_action;

    public static function lister(): array
    {
        return Flight::db()->runQuery('SELECT * FROM AuditLog ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function trouver(int $id): ?array
    {
        return Flight::db()->runQuery('SELECT * FROM AuditLog WHERE id = ?', [$id])->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function creer(array $data): int
    {
        $data = self::validerDonnees($data);
        return (int) Flight::db()->insert('AuditLog', $data);
    }

    public static function modifier(int $id, array $data): bool
    {
        $data = self::validerDonnees($data);
        return Flight::db()->update('AuditLog', $data, 'id = ?', [$id]) > 0;
    }

    public static function supprimer(int $id): bool
    {
        return Flight::db()->delete('AuditLog', 'id = ?', [$id]) > 0;
    }

    public static function record(string $actionCode, ?int $actorId, string $targetType, ?int $targetId): void
    {
        $pdo = Flight::db();
        $statement = $pdo->prepare(
            'INSERT INTO AuditLog (action_code, acteur_id, cible_type, cible_id) VALUES (?, ?, ?, ?)'
        );
        $statement->execute([$actionCode, $actorId, $targetType, $targetId]);
    }

    public static function actionCodes(): array
    {
        $pdo = Flight::db();
        return $pdo->query(
            'SELECT DISTINCT action_code FROM AuditLog ORDER BY action_code'
        )->fetchAll(PDO::FETCH_COLUMN);
    }

    public static function findPage(array $filters, int $page): array
    {
        $pdo = Flight::db();
        $sql = ' FROM AuditLog WHERE 1 = 1';
        $params = [];
        foreach (['action_code' => 'action_code = ?', 'date_debut' => 'date(date_action) >= ?', 'date_fin' => 'date(date_action) <= ?'] as $field => $condition) {
            if (($filters[$field] ?? '') !== '') {
                $sql .= ' AND ' . $condition;
                $params[] = $filters[$field];
            }
        }
        $statement = $pdo->prepare('SELECT COUNT(*)' . $sql);
        $statement->execute($params);
        $total = (int) $statement->fetchColumn();
        $statement = $pdo->prepare(
            'SELECT id, action_code, acteur_id, cible_type, cible_id, date_action' . $sql . ' ORDER BY id DESC LIMIT 10 OFFSET ?'
        );
        $statement->execute(array_merge($params, [($page - 1) * 10]));
        return ['entries' => $statement->fetchAll(PDO::FETCH_ASSOC), 'total' => $total];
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
