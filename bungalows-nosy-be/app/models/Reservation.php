<?php

namespace app\models;

use Flight;
use InvalidArgumentException;
use PDO;

class Reservation
{
    public const TABLE = 'reservation';

    public $id = null;
    public $id_reserveur;
    public $id_depart;
    public $nombre_places = 1;
    public $confirmation_token = null;
    public $dateReservation;
    public $statut = 'envoye';

    public static function lister(?string $statut = null, ?int $limite = null, int $decalage = 0): array
    {
        if (($limite !== null && $limite < 0) || $decalage < 0) {
            throw new InvalidArgumentException('La limite et le décalage doivent être positifs ou nuls.');
        }

        $sql = 'SELECT * FROM reservation';
        $params = [];
        if ($statut !== null) {
            $sql .= ' WHERE statut = :statut';
            $params['statut'] = $statut;
        }
        $sql .= ' ORDER BY id';
        if ($limite !== null) {
            $sql .= ' LIMIT :limite OFFSET :decalage';
            $params['limite'] = $limite;
            $params['decalage'] = $decalage;
        }

        $statement = Flight::db()->prepare($sql);
        $statement->execute($params);
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function compter(?string $statut = null): int
    {
        $sql = 'SELECT COUNT(*) FROM reservation';
        $params = [];
        if ($statut !== null) {
            $sql .= ' WHERE statut = :statut';
            $params['statut'] = $statut;
        }

        $statement = Flight::db()->prepare($sql);
        $statement->execute($params);
        return (int) $statement->fetchColumn();
    }

    public static function listerAvecDetails(?string $statut = null, ?int $limite = null, int $decalage = 0): array
    {
        $reservations = self::lister($statut, $limite, $decalage);
        if (!$reservations) {
            return [];
        }

        // shortcut: le tarif est celui du circuit actuel, stocker le prix réservé pour figer l'historique.
        return Flight::db()->runQuery('
            SELECT r.id, cl.nom AS client, r.nombre_places, c.prix_ar, r.statut, r.dateReservation
            FROM reservation r
            JOIN client cl ON cl.id = r.id_reserveur
            JOIN circuit_vehicule d ON d.id = r.id_depart
            JOIN circuit c ON c.id = d.id_circuit
            WHERE r.id IN(?)
            ORDER BY r.id
        ', [array_column($reservations, 'id')])->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function trouver(int $id): ?array
    {
        return Flight::db()->runQuery('SELECT * FROM reservation WHERE id = ?', [$id])->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function creer(array $data): int
    {
        $data = self::validerDonnees($data);
        return (int) Flight::db()->insert('reservation', $data);
    }

    public static function modifier(int $id, array $data): bool
    {
        $data = self::validerDonnees($data);
        return Flight::db()->update('reservation', $data, 'id = ?', [$id]) > 0;
    }

    public static function supprimer(int $id): bool
    {
        return Flight::db()->delete('reservation', 'id = ?', [$id]) > 0;
    }

    public static function reservationsForClient(int $clientId): array
    {
        $pdo = Flight::db();
        $statement = $pdo->prepare("
            SELECT r.id, r.id_depart, r.nombre_places, r.dateReservation, r.statut,
                   d.depart, c.label AS circuit, ca.label AS categorie
            FROM reservation r
            JOIN circuit_vehicule d ON d.id = r.id_depart
            JOIN circuit c ON c.id = d.id_circuit
            JOIN vehicule v ON v.id = d.id_vehicule
            JOIN categorie ca ON ca.id = v.id_categorie
            WHERE r.id_reserveur = ?
            ORDER BY d.depart > datetime('now', '+3 hours') DESC, d.depart, r.id DESC
        ");
        $statement->execute([$clientId]);
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function findAllReservations(): array
    {
        $pdo = Flight::db();
        return $pdo->query("
            SELECT r.id, r.nombre_places, r.dateReservation, r.statut,
                   cl.nom, cl.tel, d.depart, c.label AS circuit, v.immatriculation
            FROM reservation r
            JOIN client cl ON cl.id = r.id_reserveur
            JOIN circuit_vehicule d ON d.id = r.id_depart
            JOIN circuit c ON c.id = d.id_circuit
            JOIN vehicule v ON v.id = d.id_vehicule
            ORDER BY r.dateReservation DESC, r.id DESC
        ")->fetchAll(PDO::FETCH_ASSOC);
    }

    // shortcut: booking prices are not stored, snapshot unit prices when historical revenue must remain fixed.
    public static function dashboardStats(): array
    {
        $pdo = Flight::db();
        return $pdo->query("
            SELECT COUNT(*) AS total_reservations,
                   COUNT(CASE WHEN date(r.dateReservation) = date('now', '+3 hours') THEN 1 END) AS reservations_du_jour,
                   COALESCE(SUM(CASE WHEN r.statut = 'envoye' THEN r.nombre_places * c.prix_ar ELSE 0 END), 0) AS chiffre_affaires,
                   date('now', '+3 hours') AS jour
            FROM reservation r
            JOIN circuit_vehicule d ON d.id = r.id_depart
            JOIN circuit c ON c.id = d.id_circuit
        ")->fetch(PDO::FETCH_ASSOC);
    }

    public static function cancelReservation(string $id): bool
    {
        $pdo = Flight::db();
        $statement = $pdo->prepare("UPDATE reservation SET statut = 'annule' WHERE id = ?");
        $statement->execute([$id]);
        return $statement->rowCount() > 0;
    }

    public static function reserve(string $id, int $clientId, int $places, string $token): bool
    {
        $pdo = Flight::db();
        // SQLite sérialise les écritures. Le contrôle et l'insertion partagent la même instruction.
        $statement = $pdo->prepare("
            INSERT INTO reservation (id_reserveur, id_depart, nombre_places, confirmation_token, dateReservation)
            SELECT :client, d.id, :places, :token, datetime('now', '+3 hours')
            FROM circuit_vehicule d
            JOIN circuit c ON c.id = d.id_circuit
            JOIN vehicule v ON v.id = d.id_vehicule
            WHERE d.id = :depart AND v.disponible = 1 AND d.depart > datetime('now', '+3 hours')
                AND c.deleted_at IS NULL AND v.deleted_at IS NULL
                AND :places BETWEEN 1 AND v.nombre_places - COALESCE(
                    (SELECT SUM(r.nombre_places) FROM reservation r WHERE r.id_depart = d.id AND r.statut = 'envoye'), 0
                )
            ON CONFLICT (confirmation_token) DO NOTHING
        ");
        $statement->bindValue(':client', $clientId, PDO::PARAM_INT);
        $statement->bindValue(':places', $places, PDO::PARAM_INT);
        $statement->bindValue(':token', $token);
        $statement->bindValue(':depart', $id);
        $statement->execute();
        if ($statement->rowCount() === 1) {
            return true;
        }

        // Une confirmation répétée après la première insertion redirige vers la même réservation.
        $statement = $pdo->prepare("
            SELECT 1 FROM reservation
            WHERE confirmation_token = ? AND id_reserveur = ? AND id_depart = ? AND nombre_places = ?
                AND statut = 'envoye'
        ");
        $statement->execute([$token, $clientId, $id, $places]);
        return (bool) $statement->fetchColumn();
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
