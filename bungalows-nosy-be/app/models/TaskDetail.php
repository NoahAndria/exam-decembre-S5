<?php

namespace app\models;

use Flight;
use InvalidArgumentException;
use PDO;

class TaskDetail
{
    public const TABLE = 'task_details';

    public $id = null;
    public $task_id;
    public $description;
    public $completion_date = null;

    public static function lister(): array
    {
        return Flight::db()->runQuery('SELECT * FROM task_details ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function trouver(int $id): ?array
    {
        return Flight::db()->runQuery('SELECT * FROM task_details WHERE id = ?', [$id])->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function creer(array $data): int
    {
        $data = self::validerDonnees($data);
        return (int) Flight::db()->insert('task_details', $data);
    }

    public static function modifier(int $id, array $data): bool
    {
        $data = self::validerDonnees($data);
        return Flight::db()->update('task_details', $data, 'id = ?', [$id]) > 0;
    }

    public static function supprimer(int $id): bool
    {
        return Flight::db()->delete('task_details', 'id = ?', [$id]) > 0;
    }

    public static function findDetails(string $taskId, int $page): array
    {
        $pdo = Flight::db();
        $statement = $pdo->prepare('SELECT d.id, d.description, d.completion_date
            FROM task_details d JOIN tasks t ON t.id = d.task_id
            WHERE d.task_id = ? AND t.deleted_at IS NULL ORDER BY d.id LIMIT 10 OFFSET ?');
        $statement->bindValue(1, $taskId);
        $statement->bindValue(2, ($page - 1) * 10, PDO::PARAM_INT);
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function addDetail(string $taskId, string $description): bool
    {
        $pdo = Flight::db();
        $statement = $pdo->prepare('INSERT INTO task_details (task_id, description)
            SELECT id, ? FROM tasks WHERE id = ? AND deleted_at IS NULL');
        $statement->execute([$description, $taskId]);
        return $statement->rowCount() === 1;
    }

    public static function setCompletion(string $taskId, string $detailId, bool $completed): bool
    {
        $pdo = Flight::db();
        $statement = $pdo->prepare('UPDATE task_details
            SET completion_date = CASE WHEN ? THEN COALESCE(completion_date, CURRENT_TIMESTAMP) ELSE NULL END
            WHERE task_id = ? AND id = ?
                AND EXISTS (SELECT 1 FROM tasks WHERE id = task_details.task_id AND deleted_at IS NULL)');
        $statement->execute([$completed ? 1 : 0, $taskId, $detailId]);
        return $statement->rowCount() > 0;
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
