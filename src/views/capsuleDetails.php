<?php ob_start() ?>

<div class="capsule-card">
	<div class="capsule-card__head">
		<p class="capsule-card__intro">Capsule temporelle</p>
		<p class="capsule-card__title"><?= htmlspecialchars($capsule["titre"]) ?></p>
		<p class="capsule-card__theme"><?= htmlspecialchars($capsule["nom_theme"]) ?></p>
	</div>

	<div class="capsule-card__infos">
		<div class="capsule-card__infos__item">De : <?= htmlspecialchars($capsule["auteur"]) ?></div>
		<div class="capsule-card__infos__item">Pour : <?= htmlspecialchars($capsule["destinataire"]) ?></div>
		<div class="capsule-card__infos__item">Créé le : <?= stringToDateTime($capsule["date_creation"])->format('d M Y') ?></div>
		<div class="capsule-card__infos__item">Ouvert depuis le : <?= stringToDateTime($capsule["date_ouverture"], 'Y-m-d')->format('d M Y') ?></div>
	</div>

	<div class="capsule-card__content"><?= $capsule["message"] ?></div>
</div>

<a class="button" href="/list">Retour aux capsules</a>

<?php
renderTemplate('default', [
	'title' => 'Détail',
	'css' => 'capsuleDetails',
	'content' => ob_get_clean(),
]);
?>