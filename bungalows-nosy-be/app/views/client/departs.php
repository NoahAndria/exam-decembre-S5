<?php
$pageTitle = 'Prochains départs';
$activePage = 'departs';
require __DIR__ . '/../partials/client-header.php';
?>
<main class="shell content-page">
    <h1>Prochains départs</h1>
    <form class="client-form departure-filters" method="get" action="/client/departs" role="search" aria-label="Rechercher et filtrer les départs">
        <div>
            <label for="search">Rechercher un départ</label>
            <input id="search" name="recherche" type="search" maxlength="200" placeholder="Circuit, marque ou immatriculation" value="<?= $escape($filters['recherche']) ?>">
        </div>
        <div>
            <label for="category">Catégorie de véhicule</label>
            <select id="category" name="categorie">
                <option value="">Toutes les catégories</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= $escape($category['id']) ?>" <?= $filters['categorie'] == $category['id'] ? 'selected' : '' ?>><?= $escape($category['label']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="circuit">Circuit</label>
            <select id="circuit" name="circuit">
                <option value="">Tous les circuits</option>
                <?php foreach ($circuits as $circuit): ?>
                    <option value="<?= $escape($circuit['id']) ?>" <?= $filters['circuit'] == $circuit['id'] ? 'selected' : '' ?>><?= $escape($circuit['label']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="sort">Trier par</label>
            <select id="sort" name="tri">
                <?php foreach (['date' => 'Date : plus proche', 'date_desc' => 'Date : plus lointaine', 'prix' => 'Prix : croissant', 'prix_desc' => 'Prix : décroissant'] as $value => $label): ?>
                    <option value="<?= $escape($value) ?>" <?= $filters['tri'] === $value ? 'selected' : '' ?>><?= $escape($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <button class="button button-primary" type="submit">Appliquer</button>
            <a class="button button-outline" href="/client/departs">Réinitialiser</a>
        </div>
    </form>
    <?php if (!$departs): ?>
        <p class="empty-state" role="status"><?= $filters['categorie'] !== '' || $filters['circuit'] !== '' || $filters['recherche'] !== '' ? 'Aucun départ ne correspond à votre recherche ou à vos filtres. Modifiez vos critères ou réinitialisez les filtres.' : 'Aucun départ n’est prévu pour le moment.' ?></p>
    <?php else: ?>
        <ul class="departure-grid">
            <?php foreach ($departs as $depart): ?>
                <li>
                    <a class="departure-card" href="/client/departs/<?= $escape($depart['id']) ?>">
                        <div class="card-top">
                            <span class="category"><?= $escape($depart['categorie']) ?></span>
                            <span class="card-arrow" aria-hidden="true">↗</span>
                        </div>
                        <h2><?= $escape($depart['circuit']) ?></h2>
                        <time datetime="<?= $escape(str_replace(' ', 'T', $depart['depart'])) ?>+03:00"><?= $escape($date($depart['depart'])) ?></time>
                        <div class="card-bottom">
                            <span><?= $escape($availability($depart)) ?></span>
                            <strong><?= $escape($price($depart['prix_ar'])) ?></strong>
                        </div>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</main>
</body>
</html>
