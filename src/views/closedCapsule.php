<?php ob_start() ?>

<div class="closed-capsule__card">
    <p class="closed-capsule__card__status">Capsule scellée</p>
    <h1 class="closed-capsule__card__title">Un message attend son heure</h1>
    <p>
        Cette capsule est encore fermée. Son contenu restera secret jusqu’à sa
        date d’ouverture.
    </p>

    <div class="closed-capsule__card__countdown">
        <p>Encore</p>
        <p class="closed-capsule__card__time">XX jours</p>
        <p>avant de pouvoir l’ouvrir</p>
    </div>

    <p class="closed-capsule__card__date">
        Ouverture prévue le <time datetime="AAAA-MM-JJ">JJ/MM/AAAA</time>
    </p>
</div>

<a href="/list">Retour aux capsules</a>

<?php
renderTemplate('default', [
	'title' => 'Capsule fermée',
	'css' => 'closedCapsule',
	'content' => ob_get_clean(),
]);
?>