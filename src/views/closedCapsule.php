<?php ob_start() ?>

<div class="closed-capsule-card">
    <p class="closed-capsule-card__status">Capsule scellée</p>
    <h1 class="closed-capsule-card__title">Un message attend son heure</h1>
    <p>
        Cette capsule est encore fermée. Son contenu restera secret jusqu’à sa
        date d’ouverture.
    </p>

    <p class="closed-capsule-card__date">
        Ouverture prévue le <time datetime="AAAA-MM-JJ"><?= $capsule["date_ouverture"] ?></time>
    </p>
</div>

<a class="button" href="/list">Retour aux capsules</a>

<?php
renderTemplate('default', [
	'title' => 'Capsule fermée',
	'css' => 'closedCapsule',
	'content' => ob_get_clean(),
]);
?>