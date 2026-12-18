<?php

namespace app\models;

use Flight;
use InvalidArgumentException;
use PDO;

class Task
{
    public const TABLE = 'tasks';

    private const SELECT_TASKS = 'SELECT t.id, t.title, COUNT(d.id) AS detail_count,
        (COUNT(d.id) > 0 AND COUNT(d.completion_date) = COUNT(d.id)) AS done
        FROM tasks t LEFT JOIN task_details d ON d.task_id = t.id';

    public $id = null;
    public $title;
    public $deleted_at = null;

    public static function lister(): array
    {
        return Flight::db()->runQuery('SELECT * FROM tasks ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function trouver(int $id): ?array
    {
        return Flight::db()->runQuery('SELECT * FROM tasks WHERE id = ?', [$id])->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function creer(array $data): int
    {
        $data = self::validerDonnees($data);
        return (int) Flight::db()->insert('tasks', $data);
    }

    public static function modifier(int $id, array $data): bool
    {
        $data = self::validerDonnees($data);
        return Flight::db()->update('tasks', $data, 'id = ?', [$id]) > 0;
    }

    public static function supprimer(int $id): bool
    {
        return Flight::db()->delete('tasks', 'id = ?', [$id]) > 0;
    }

    public static function findAll(): array
    {
        $pdo = Flight::db();
        return $pdo->query(self::SELECT_TASKS . ' WHERE t.deleted_at IS NULL GROUP BY t.id ORDER BY t.id')->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function findById(string $id): ?array
    {
        $pdo = Flight::db();
        $statement = $pdo->prepare(self::SELECT_TASKS . ' WHERE t.id = ? AND t.deleted_at IS NULL GROUP BY t.id');
        $statement->execute([$id]);
        return $statement->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function update(string $taskId, string $title, array $details): void
    {
        $pdo = Flight::db();
        $pdo->beginTransaction();
        try {
            $statement = $pdo->prepare('UPDATE tasks SET title = ? WHERE id = ? AND deleted_at IS NULL');
            $statement->execute([$title, $taskId]);
            if ($statement->rowCount() === 0) {
                throw new \DomainException('Task changed. Reload the page before saving.');
            }
            $statement = $pdo->prepare('UPDATE task_details SET description = ? WHERE id = ? AND task_id = ?');
            foreach ($details as $id => $description) {
                $statement->execute([$description, $id, $taskId]);
                if ($statement->rowCount() === 0) {
                    throw new \DomainException('Subtask changed. Reload the page before saving.');
                }
            }
            $pdo->commit();
        } catch (\Throwable $error) {
            $pdo->rollBack();
            throw $error;
        }
    }

    public static function archives(): array
    {
        return Flight::db()->runQuery("SELECT id, 'taches' AS type, title AS label, deleted_at
            FROM tasks WHERE deleted_at IS NOT NULL")->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function archiver(string $id): bool
    {
        return Flight::db()->runQuery('UPDATE tasks SET deleted_at = CURRENT_TIMESTAMP
            WHERE id = ? AND deleted_at IS NULL', [$id])->rowCount() === 1;
    }

    public static function restaurer(string $id): bool
    {
        return Flight::db()->runQuery('UPDATE tasks SET deleted_at = NULL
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
