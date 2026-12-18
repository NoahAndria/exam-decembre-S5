<?php
declare(strict_types=1);

namespace Bungalows;

use flight\database\SimplePdo;
use InvalidArgumentException;
use PDO;

final class Reservation
{
    private const CHAMPS = ['id_bungalow', 'nom_client', 'email', 'arrivee', 'depart', 'adultes', 'enfants', 'statut', 'net', 'taxe', 'verse', 'penalite', 'remboursement', 'cree_le', 'annulee_le'];

    public function __construct(private SimplePdo $db)
    {
    }

    /** Compare deux séjours valides au format AAAA-MM-JJ ; le jour du départ est exclu. */
    public static function chevauchent(string $arriveeA, string $departA, string $arriveeB, string $departB): bool
    {
        return $arriveeA < $departB && $arriveeB < $departA;
    }

    public function lister(): array
    {
        return $this->db->runQuery('SELECT * FROM reservation ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
    }

    public function trouver(int $id): ?array
    {
        return $this->db->runQuery('SELECT * FROM reservation WHERE id = ?', [$id])->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    /** Les champs omis conservent les valeurs par défaut du schéma. */
    public function creer(array $donnees): int
    {
        $this->validerChamps($donnees);
        return (int) $this->db->insert('reservation', $donnees);
    }

    /** Seuls les champs fournis sont modifiés. */
    public function modifier(int $id, array $donnees): bool
    {
        $this->validerChamps($donnees);
        return $this->db->update('reservation', $donnees, 'id = ?', [$id]) > 0;
    }

    // Une annulation modifie le statut et les montants ; la réservation reste dans l’historique.

    private function validerChamps(array $donnees): void
    {
        if (!$donnees || array_diff(array_keys($donnees), self::CHAMPS)) {
            throw new InvalidArgumentException('Fournissez des champs du modèle, sans id.');
        }
        foreach ($donnees as $valeur) {
            if ($valeur !== null && !is_scalar($valeur)) {
                throw new InvalidArgumentException('Chaque valeur doit être scalaire ou null.');
            }
        }
    }
}
