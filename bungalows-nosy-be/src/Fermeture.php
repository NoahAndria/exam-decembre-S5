<?php
declare(strict_types=1);

namespace Bungalows;

use flight\database\SimplePdo;
use InvalidArgumentException;
use PDO;

final class Fermeture
{
    private const CHAMPS = ['id_bungalow', 'debut', 'fin', 'motif'];

    public function __construct(private SimplePdo $db)
    {
    }

    public function lister(): array
    {
        return $this->db->runQuery('SELECT * FROM fermeture ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
    }

    public function trouver(int $id): ?array
    {
        return $this->db->runQuery('SELECT * FROM fermeture WHERE id = ?', [$id])->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    /** Les champs omis conservent les valeurs par défaut du schéma. */
    public function creer(array $donnees): int
    {
        $this->validerChamps($donnees);
        return (int) $this->db->insert('fermeture', $donnees);
    }

    /** Seuls les champs fournis sont modifiés. */
    public function modifier(int $id, array $donnees): bool
    {
        $this->validerChamps($donnees);
        return $this->db->update('fermeture', $donnees, 'id = ?', [$id]) > 0;
    }

    public function supprimer(int $id): bool
    {
        return $this->db->delete('fermeture', 'id = ?', [$id]) > 0;
    }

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
