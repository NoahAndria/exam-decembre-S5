<?php

namespace app\models;

use Flight;
use InvalidArgumentException;
use PDO;

class Vehicule
{
    public const TABLE = 'vehicule';

    public $id = null;
    public $immatriculation;
    public $id_marque;
    public $id_categorie;
    public $wifi = 0;
    public $disponible = 1;
    public $nombre_places = null;
    public $deleted_at = null;

    public static function lister(): array
    {
        return Flight::db()->runQuery('SELECT * FROM vehicule ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function trouver(int $id): ?array
    {
        return Flight::db()->runQuery('SELECT * FROM vehicule WHERE id = ?', [$id])->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function creer(array $data): int
    {
        $data = self::validerDonnees($data);
        return (int) Flight::db()->insert('vehicule', $data);
    }

    public static function modifier(int $id, array $data): bool
    {
        $data = self::validerDonnees($data);
        return Flight::db()->update('vehicule', $data, 'id = ?', [$id]) > 0;
    }

    public static function supprimer(int $id): bool
    {
        return Flight::db()->delete('vehicule', 'id = ?', [$id]) > 0;
    }

    public static function findAll(): array
    {
        $pdo = Flight::db();
        return $pdo->query(
            'SELECT v.id, v.immatriculation, m.libelle AS marque, c.label AS categorie, v.wifi, v.disponible, v.nombre_places
             FROM vehicule v JOIN marque m ON m.id = v.id_marque
             JOIN categorie c ON c.id = v.id_categorie WHERE v.deleted_at IS NULL ORDER BY v.id'
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function findById(string $id): ?array
    {
        $pdo = Flight::db();
        $statement = $pdo->prepare('SELECT id, immatriculation, id_marque, id_categorie, wifi, disponible, nombre_places FROM vehicule WHERE id = ? AND deleted_at IS NULL');
        $statement->execute([$id]);
        return $statement->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function update(string $id, string $plate, int $marque, int $category, int $wifi, int $available, int $places): bool
    {
        $pdo = Flight::db();
        $statement = $pdo->prepare("
            UPDATE vehicule
            SET immatriculation = :plate, id_marque = :marque, id_categorie = :categorie,
                wifi = :wifi, disponible = :disponible, nombre_places = :places
            WHERE id = :id AND deleted_at IS NULL AND NOT EXISTS (
                SELECT 1 FROM circuit_vehicule d JOIN reservation r ON r.id_depart = d.id
                WHERE d.id_vehicule = vehicule.id AND d.depart > datetime('now', '+3 hours')
                    AND r.statut = 'envoye'
                GROUP BY d.id HAVING SUM(r.nombre_places) > :places
            )
        ");
        $statement->bindValue(':plate', $plate);
        $statement->bindValue(':marque', $marque, PDO::PARAM_INT);
        $statement->bindValue(':categorie', $category, PDO::PARAM_INT);
        $statement->bindValue(':wifi', $wifi, PDO::PARAM_INT);
        $statement->bindValue(':disponible', $available, PDO::PARAM_INT);
        $statement->bindValue(':places', $places, PDO::PARAM_INT);
        $statement->bindValue(':id', $id);
        $statement->execute();
        return $statement->rowCount() > 0;
    }

    public static function archives(): array
    {
        return Flight::db()->runQuery("SELECT id, 'vehicules' AS type, immatriculation AS label, deleted_at
            FROM vehicule WHERE deleted_at IS NOT NULL")->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function archiver(string $id): bool
    {
        return Flight::db()->runQuery('UPDATE vehicule SET deleted_at = CURRENT_TIMESTAMP
            WHERE id = ? AND deleted_at IS NULL', [$id])->rowCount() === 1;
    }

    public static function restaurer(string $id): bool
    {
        return Flight::db()->runQuery('UPDATE vehicule SET deleted_at = NULL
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
