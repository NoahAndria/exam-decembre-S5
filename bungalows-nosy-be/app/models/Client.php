<?php

namespace app\models;

use Flight;
use InvalidArgumentException;
use PDO;

class Client
{
    public const TABLE = 'client';

    public $id = null;
    public $nom;
    public $tel;
    public $mdp_hash;
    public $mail = null;

    public static function lister(): array
    {
        return Flight::db()->runQuery('SELECT * FROM client ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function trouver(int $id): ?array
    {
        return Flight::db()->runQuery('SELECT * FROM client WHERE id = ?', [$id])->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function creer(array $data): int
    {
        $data = self::validerDonnees($data);
        return (int) Flight::db()->insert('client', $data);
    }

    public static function modifier(int $id, array $data): bool
    {
        $data = self::validerDonnees($data);
        return Flight::db()->update('client', $data, 'id = ?', [$id]) > 0;
    }

    public static function supprimer(int $id): bool
    {
        return Flight::db()->delete('client', 'id = ?', [$id]) > 0;
    }

    public static function findByTel(string $tel): ?array
    {
        $pdo = Flight::db();
        $statement = $pdo->prepare('SELECT id FROM client WHERE tel = ?');
        $statement->execute([$tel]);
        return $statement->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function findByMail(string $mail): ?array
    {
        $pdo = Flight::db();
        $statement = $pdo->prepare('SELECT id, nom, tel, mail, mdp_hash FROM client WHERE mail = ?');
        $statement->execute([$mail]);
        return $statement->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function findById(string $id): ?array
    {
        $pdo = Flight::db();
        $statement = $pdo->prepare('SELECT id, nom, tel, mail FROM client WHERE id = ?');
        $statement->execute([$id]);
        return $statement->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function create(string $name, string $tel, string $passwordHash, string $mail): ?array
    {
        $pdo = Flight::db();
        $statement = $pdo->prepare('
            INSERT INTO client (nom, tel, mdp_hash, mail) VALUES (?, ?, ?, ?)
            ON CONFLICT DO NOTHING
        ');
        $statement->execute([$name, $tel, $passwordHash, $mail]);
        return $statement->rowCount() === 1 ? self::findById($pdo->lastInsertId()) : null;
    }

    public static function findAll(): array
    {
        $pdo = Flight::db();
        return $pdo->query('SELECT id, nom, tel, mail FROM client ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function update(string $id, string $name, string $tel, ?string $mail = null): bool
    {
        $pdo = Flight::db();
        $statement = $pdo->prepare('UPDATE client
            SET nom = :nom, tel = :tel, mail = COALESCE(mail, :mail)
            WHERE id = :id AND (:mail IS NULL OR mail IS NULL)');
        $statement->execute(['nom' => $name, 'tel' => $tel, 'mail' => $mail, 'id' => $id]);
        return $statement->rowCount() > 0;
    }

    public static function findPasswordHash(string $id): ?string
    {
        $pdo = Flight::db();
        $statement = $pdo->prepare('SELECT mdp_hash FROM client WHERE id = ?');
        $statement->execute([$id]);
        $hash = $statement->fetchColumn();
        return $hash === false ? null : $hash;
    }

    public static function updatePassword(string $id, string $oldHash, string $newHash): bool
    {
        $pdo = Flight::db();
        $statement = $pdo->prepare('UPDATE client SET mdp_hash = ? WHERE id = ? AND mdp_hash = ?');
        $statement->execute([$newHash, $id, $oldHash]);
        return $statement->rowCount() === 1;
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
