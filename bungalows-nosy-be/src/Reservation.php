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
    public function getSejourMinimal(string $arrivee, string $depart): int
    {
        $minimum = 1;

        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $moisJour = substr($nuit, 5);

            // Noël : du 24 décembre au 1er janvier inclus
            if ($moisJour >= '12-24' || $moisJour <= '01-01') {
                return 5;
            }

            // Haute saison
            if (($moisJour >= '07-15' && $moisJour <= '09-15')
                || $moisJour >= '12-15'
                || $moisJour <= '01-05') {
                $minimum = 3;
            }
        }

        return $minimum;
    }
    private function calculerAcompte(int $net, string $arrivee, string $jour): int
    {
        $delai = Dates::ecartJours($jour, $arrivee);

        // Moins de 7 jours avant l'arrivée
        if ($delai < 7) {
            return $net;
        }

        // 30 % du net, arrondi au millier supérieur
        $acompte = (int) ceil(($net * 30 / 100) / 1000) * 1000;

        // L'acompte ne doit pas dépasser le net
        return min($acompte, $net);
    }
    public function calculerPrix(
        int $idBungalow,
        string $arrivee,
        string $depart,
        string $email,
        string $jour,
        int $nbAdulte,
        int $nbEnfants
    ): array
    {
        $bungalow = (new Bungalow($this->db))->trouver($idBungalow);

        if (!$bungalow) {
            throw new InvalidArgumentException('Bungalow inconnu.');
        }

        // Sous-total
        $sousTotal = 0;
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $sousTotal += $this->appliquerTarification(
                $bungalow['prix_base'], $nuit
            );
        }

        // Net après remise
        $net = $this->appliquerRemises(
            $sousTotal, $arrivee, $depart, $email, $jour
        );

        // Taxe
        $nbJours = Dates::ecartJours($arrivee, $depart);
        $taxe = $this->calculerTaxeParAdulte($nbAdulte, $nbJours);

        // Acompte
        $acompte = $this->calculerAcompte($net, $arrivee, $jour);

        // Total TTC
        $total = $net + $taxe;

        return [
            'sous_total' => $sousTotal,
            'remise' => $sousTotal - $net,
            'net' => $net,
            'taxe' => $taxe,
            'total' => $total,
            'acompte' => $acompte,
            'reste_a_payer' => $total - $acompte
        ];
    }
    /** À appeler après validation des dates et du bungalow. */
    // public function calculerPrix(int $idBungalow, string $arrivee, string $depart, string $email, string $jour, int $nbAdulte, int $nbEnfants): int
    // {
    //     $bungalow = (new Bungalow($this->db))->trouver($idBungalow);
    //     if (!$bungalow) {
    //         throw new InvalidArgumentException('Bungalow inconnu.');
    //     }
    //     $total = 0;
    //     foreach (Dates::nuits($arrivee, $depart) as $nuit) {
    //         $total += $this->appliquerTarification($bungalow['prix_base'], $nuit);
    //     }
    //     // vita le boucle de mahazo sous-total
    //     // eto ny net
    //     $total = $this->appliquerRemises($total, $arrivee, $depart, $email, $jour);

    //     $nbJours = Dates::ecartJours($arrivee, $depart);
    //     // taxe
    //     $taxeAdulte = $this->calculerTaxeParAdulte($nbAdulte, $nbJours);

    //     $total += $taxeAdulte;
    //     return $total;
    // }

    private function appliquerTarification(int $prixBase, string $nuit): int
    {
        return $this->tarificationSaisonniere($prixBase, $nuit);;
    }

    private function tarificationSaisonniere(int $prixBase, string $nuit): int
    {
        $moisJour = substr($nuit, 5);
        $taux = 100;
        if (($moisJour >= '07-15' && $moisJour <= '09-15') || ($moisJour >= '12-15' && $moisJour <= '01-05')) {
            $taux = 150;
        } elseif (($moisJour >= '05-01' && $moisJour <= '07-14') || ($moisJour >= '09-16' && $moisJour <= '11-30')) {
            $taux = 120;
        }
      
        $tauxWeekend = 100;
         $jour = (int) (new \DateTimeImmutable($nuit))->format('N');
         if ($jour === 5 || $jour === 6) { 
             $tauxWeekend = 120;
         }

        return intdiv($prixBase * $taux * $tauxWeekend + 5000, 10000);
    }

    private function estHauteSaison(string $nuit): bool
    {
        $moisJour = substr($nuit, 5);
        return ($moisJour >= '07-15' && $moisJour <= '09-15') || $moisJour >= '12-15' || $moisJour <= '01-05';
    }

    // adultes + enfants / 2 <= capacite et nombre d'adulte >= 1
    public function validerPersonnes(int $idBungalow, int $nbAdultes, int $nbEnfants): bool
    {
        if ($nbAdultes < 1 || $nbEnfants < 0) {
            return false;
        }

        $sql = "SELECT capacite FROM bungalow WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $idBungalow]);

        $capacite = $stmt->fetchColumn();

        if ($capacite === false) {
            return false;
        }

        return ($nbAdultes + floor($nbEnfants / 2)) <= $capacite;
    }
    // durée séjour <= 30
    public function validerDuree(string $arrivee, string $depart): bool
    {
        $duree = Dates::ecartJours($arrivee, $depart);

        if ($duree <= 0 || $duree > 30) {
            return false;
        }

        return $duree >= $this->getSejourMinimal($arrivee, $depart);
    }
    /** Compare un séjour aux réservations du même bungalow ; le jour du départ est exclu. */
    public function chevauchent(int $idBungalow, string $arrivee, string $depart): bool
    {
        $requete = $this->db->runQuery('
            SELECT COUNT(*) FROM reservation
            WHERE id_bungalow = ? AND arrivee < ? AND depart > ?
        ', [$idBungalow, $depart, $arrivee]);
        return (int) $requete->fetchColumn() > 0;
    }

    /** Retourne les erreurs de validation, sans enregistrer la réservation. */
    public function valider(array $donnees): array
    {
        $erreurs = $this->validerDates($donnees['arrivee'] ?? '', $donnees['depart'] ?? '', $donnees['jour'] ?? '');
        if ($erreurs) {
            return $erreurs;
        }
        if ($this->chevauchent((int) $donnees['id_bungalow'], $donnees['arrivee'], $donnees['depart'])) {
            $erreurs[] = 'Le bungalow a déjà une réservation sur cette période.';
        }
        if (!$this->validerPersonnes((int) $donnees['id_bungalow'],  (int) $donnees['adultes'], (int) $donnees['enfants'])) {
            $erreurs[] = 'Il faut au moins un adulte ou votre total dépasse la capacité du bungalow';
        }
        if (!$this->validerDuree($donnees['arrivee'], $donnees['depart'])) {
            $erreurs[] = 'La durée de votre séjour ne doit dépasser les 30 jours, ou la durée de votre séjour est trop basse pour la saison.';
        }
        return $erreurs;
    }

    private function validerDates(string $arrivee, string $depart, string $jour): array
    {
        if (!Dates::lire($arrivee) || !Dates::lire($depart) || !Dates::lire($jour)) {
            return ['Les dates doivent être valides et au format AAAA-MM-JJ.'];
        }

        $erreurs = [];
        if ($arrivee < $jour) {
            $erreurs[] = "L'arrivée ne peut pas être avant le jour de réservation.";
        }
        if ($depart <= $arrivee) {
            $erreurs[] = "Le départ doit être après l'arrivée.";
        }
        return $erreurs;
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

    public function calculerPenalite(int $net, string $arrivee, string $jour): int
    {
        $jours = Dates::ecartJours($jour, $arrivee);
        if ($jours >= 14) {
            return 0;
        }
        if ($jours >= 7) {
            $taux = 30;
        } elseif ($jours >= 2) {
            $taux = 70;
        } else {
            $taux = 100;
        }
        return intdiv($net * $taux + 50, 100);
    }

    public function annuler(int $id, string $jour): int
    {
        if (!Dates::lire($jour)) {
            throw new InvalidArgumentException("La date d'annulation est invalide.");
        }
        $reservation = $this->trouver($id);
        if (!$reservation) {
            throw new InvalidArgumentException('Réservation inconnue.');
        }
        if ($reservation['statut'] === 'ANNULEE') {
            throw new InvalidArgumentException('Cette réservation est déjà annulée.');
        }

        $penalite = $this->calculerPenalite($reservation['net'], $reservation['arrivee'], $jour);
        $this->modifier($id, ['statut' => 'ANNULEE', 'penalite' => $penalite, 'annulee_le' => $jour]);
        return $penalite;
    }

    private function validerChamps(array $donnees): void
    {
        // if (!$donnees || array_diff(array_keys($donnees), self::CHAMPS)) {
        //     throw new InvalidArgumentException('Fournissez des champs du modèle, sans id.');
        // }
        foreach ($donnees as $valeur) {
            if ($valeur !== null && !is_scalar($valeur)) {
                throw new InvalidArgumentException('Chaque valeur doit être scalaire ou null.');
            }
        }
    }

    public function getMeilleureRemise(
        string $arrivee,
        string $depart,
        string $email,
        string $jour
    ): array
    {
        $duree = $this->getRemiseDuree($arrivee, $depart);
        $fidelite = $this->getRemiseFidelite($arrivee, $depart, $email, $jour);

        if ($duree === 0 && $fidelite === 0) {
            return [
                'type' => 'AUCUNE',
                'taux' => 0
            ];
        }

        if ($duree >= $fidelite) {
            return [
                'type' => 'LONGUE_DUREE',
                'taux' => $duree
            ];
        }

        return [
            'type' => 'FIDELITE',
            'taux' => $fidelite
        ];
    }
    public function getRemiseFidelite(string $arrivee, string $depart, string $email, string $jour): int
    {
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            if ($this->estHauteSaison($nuit)) {
                return 0;
            }
        }

        $termines = (int) $this->db->runQuery("
            SELECT COUNT(*) FROM reservation
            WHERE lower(trim(email)) = ?
            AND statut = 'CONFIRMEE'
            AND depart <= ?
        ", [strtolower(trim($email)), $jour])->fetchColumn();

        if ($termines >= 5) {
            return 8;
        }

        if ($termines >= 2) {
            return 5;
        }

        return 0;
    }
    public function getRemiseDuree(string $arrivee, string $depart): int
    {
        $duree = Dates::ecartJours($arrivee, $depart);

        if ($duree > 14) {
            return 15;
        }

        if ($duree >= 7) {
            return 10;
        }

        return 0;
    }
    public function appliquerRemiseDuree(int $prixBase, string $arrivee, string $depart): int
    {
        $duree = Dates::ecartJours($arrivee, $depart);
        if ($duree >= 7 && $duree <= 14) {
            return (int) round($prixBase * 0.9); 
        } elseif ($duree > 14) {
            return (int) round($prixBase * 0.85); 
        }
        return $prixBase; 
    }

    public function appliquerRemiseFidelite(int $prixBase, string $arrivee, string $depart, string $email, string $jour): int
    {
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            if ($this->estHauteSaison($nuit)) {
                return $prixBase;
            }
        }
        // $jour est la date de l'insertion simulee uchi
        $termines = (int) $this->db->runQuery("
            SELECT COUNT(*) FROM reservation
            WHERE lower(trim(email)) = ? AND statut = 'CONFIRMEE' AND depart <= ?
        ", [strtolower(trim($email)), $jour])->fetchColumn();

        if ($termines >= 5) {
            $taux = 8;
        } elseif ($termines >= 2) {
            $taux = 5;
        } else {
            return $prixBase;
        }

        $remise = intdiv($prixBase * $taux + 50, 100);
        return $prixBase - $remise;
    }

    public function appliquerRemises(int $sousTotal, string $arrivee, string $depart, string $email, string $jour): int
    {
        $remise = $this->getMeilleureRemise(
            $arrivee, $depart, $email, $jour
        );

        $montantRemise = intdiv($sousTotal * $remise['taux'] + 50, 100);

        return $sousTotal - $montantRemise;
    }

        public function calculerTaxeParAdulte(int $nombreAdulte, int $nombreJours){
        
        $taxeParAdulte = 2000 ;
        $taxeAdulteParJour = $nombreAdulte * $taxeParAdulte;
        $taxeApplique = min($taxeAdulteParJour * $nombreJours, $taxeAdulteParJour * 7);
        return $taxeApplique;
    }
}
