<?php

namespace app\models;

use Flight;
use InvalidArgumentException;
use PDO;

class CircuitVehicule
{
    public const TABLE = 'circuit_vehicule';

    public const SORTS = [
        'date' => 'd.depart ASC',
        'date_desc' => 'd.depart DESC',
        'prix' => 'c.prix_ar ASC',
        'prix_desc' => 'c.prix_ar DESC',
    ];

    private const DEPARTS = "
        SELECT d.id, d.depart, c.label AS circuit, c.duree_estimee_minutes, c.prix_ar,
               v.immatriculation, v.wifi, v.disponible, v.nombre_places, m.libelle AS marque, ca.label AS categorie,
               MAX(0, v.nombre_places - COALESCE(
                   (SELECT SUM(r.nombre_places) FROM reservation r WHERE r.id_depart = d.id AND r.statut = 'envoye'), 0
               )) AS places_restantes,
               d.depart > datetime('now', '+3 hours') AS a_venir,
               (c.deleted_at IS NOT NULL OR v.deleted_at IS NOT NULL) AS archive
        FROM circuit_vehicule d
        JOIN circuit c ON c.id = d.id_circuit
        JOIN vehicule v ON v.id = d.id_vehicule
        JOIN marque m ON m.id = v.id_marque
        JOIN categorie ca ON ca.id = v.id_categorie";

    public $id = null;
    public $id_vehicule;
    public $id_circuit;
    public $depart;

    public static function lister(): array
    {
        return Flight::db()->runQuery('SELECT * FROM circuit_vehicule ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function trouver(int $id): ?array
    {
        return Flight::db()->runQuery('SELECT * FROM circuit_vehicule WHERE id = ?', [$id])->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function creer(array $data): int
    {
        $data = self::validerDonnees($data);
        return (int) Flight::db()->insert('circuit_vehicule', $data);
    }

    public static function modifier(int $id, array $data): bool
    {
        $data = self::validerDonnees($data);
        return Flight::db()->update('circuit_vehicule', $data, 'id = ?', [$id]) > 0;
    }

    public static function supprimer(int $id): bool
    {
        return Flight::db()->delete('circuit_vehicule', 'id = ?', [$id]) > 0;
    }

    public static function findUpcoming(array $filters = []): array
    {
        $pdo = Flight::db();
        $sql = self::DEPARTS . " WHERE d.depart > datetime('now', '+3 hours') AND v.disponible = 1 AND c.deleted_at IS NULL AND v.deleted_at IS NULL";
        $params = [];
        foreach (['categorie' => 'v.id_categorie', 'circuit' => 'd.id_circuit'] as $field => $column) {
            if (($filters[$field] ?? '') !== '') {
                $sql .= ' AND ' . $column . ' = :' . $field;
                $params[$field] = $filters[$field];
            }
        }
        if (($filters['recherche'] ?? '') !== '') {
            $sql .= " AND (c.label LIKE :recherche ESCAPE '!' OR m.libelle LIKE :recherche ESCAPE '!' OR v.immatriculation LIKE :recherche ESCAPE '!')";
            $params['recherche'] = '%' . strtr($filters['recherche'], ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
        }
        $order = self::SORTS[$filters['tri'] ?? 'date'] ?? self::SORTS['date'];
        $statement = $pdo->prepare($sql . ' ORDER BY ' . $order . ', d.depart ASC, d.id ASC');
        $statement->execute($params);
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function findById(string $id): ?array
    {
        $pdo = Flight::db();
        $statement = $pdo->prepare(self::DEPARTS . ' WHERE d.id = ?');
        $statement->execute([$id]);
        return $statement->fetch(PDO::FETCH_ASSOC) ?: null;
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
