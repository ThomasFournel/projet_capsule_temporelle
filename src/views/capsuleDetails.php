<?php ob_start() ?>

<div class="head">
	<p class="head__title">Capsule temporelle</p>
	<p class="head__capsule-name">Titre de la capsule</p>
	<p class="head__theme">Thème de la capsule</p>
</div>

<div class="infos">
	<div>De : Prénom</div>
	<div>Pour : Nom du destinataire</div>
	<div>Créée le : Date de création</div>
	<div>Date d’ouverture : Date d’ouverture</div>
</div>

<div class="message">
	Contenu du message de la capsule.
</div>

<a href="/list">Retour aux capsules</a>

<?php
renderTemplate('default', [
	'title' => 'Détail',
	'css' => 'details',
	'content' => ob_get_clean(),
]);
?>