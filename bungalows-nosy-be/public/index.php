<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Reservation;

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->runQuery('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->runQuery('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
        'csrf' => $_SESSION['csrf'],
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = Flight::request()->data->jour ?? Flight::request()->query->jour;
    return $jour === null ? date('Y-m-d') : (is_string($jour) ? $jour : '');
}
function validerEtCreer(): void
{
    $reservation = new Reservation(Base::ouvrir());
    $donnees = Flight::request()->data->getData();
    $erreurs = $reservation->valider($donnees);
    $resultat = ['erreurs' => $erreurs, 'lignes' => []];
    $message = null;

    if (!$erreurs) {
        $sommes = $reservation->calculerPrix((int) $donnees['id_bungalow'], $donnees['arrivee'], $donnees['depart'], $donnees['email'], $donnees['jour'], (int) $donnees['adultes'], (int) $donnees['enfants']);
        $prix = $sommes['net'];
        $acompte = $sommes['acompte'];
        $taxe = $sommes['taxe'];
        $total = $sommes['total'];
        $resultat['lignes'] = [['Montant net hors taxe', $prix], ['Acompte à payer', $acompte], ['Total TTC', $total]];

        unset($donnees['csrf'], $donnees['jour']);
        $donnees['net'] = $prix;
        $donnees['verse'] = 0;
        $donnees['taxe'] = $taxe;
        $donnees['cree_le'] = date('Y-m-d H:i:s');
        $reservation->creer($donnees);
        $message = ['type' => 'ok', 'texte' => 'Devis enregistré avec succès.'];
    }

    page(['saisie' => $donnees, 'resultat' => $resultat, 'message' => $message]);
}

function annulerReservation(int $id): void
{
    $csrf = Flight::request()->data->csrf;
    if (!is_string($csrf) || !hash_equals($_SESSION['csrf'], $csrf)) {
        Flight::response()->status(403);
        page(['message' => ['type' => 'erreur', 'texte' => 'Formulaire expiré. Rechargez la page et réessayez.']]);
        return;
    }

    try {
        $reservation = new Reservation(Base::ouvrir());
        $penalite = $reservation->annuler($id, jourDuFormulaire());
        page([
            'message' => ['type' => 'ok', 'texte' => "Réservation n°$id annulée."],
            'resultat' => ['lignes' => [["Pénalité d'annulation", $penalite]]],
        ]);
    } catch (InvalidArgumentException $erreur) {
        page(['message' => ['type' => 'erreur', 'texte' => $erreur->getMessage()]]);
    } catch (PDOException $erreur) {
        error_log((string) $erreur);
        Flight::response()->status(503);
        page(['message' => ['type' => 'erreur', 'texte' => "L'annulation n'a pas pu être enregistrée. Veuillez réessayer."]]);
    }
}

Flight::route('GET /', fn () => page());
Flight::route('POST /devis', fn () => validerEtCreer());
Flight::route('POST /annuler/@id:[1-9][0-9]*', fn (string $id) => annulerReservation((int) $id));

// À ajouter : POST /reserver.
// PHP debugging
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

// FlightPHP debugging
Flight::set('flight.debug', true);
Flight::set('flight.log_errors', true);
Flight::start();
