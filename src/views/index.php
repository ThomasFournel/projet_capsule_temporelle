<?php ob_start() ?>

<div class="hero">
	<p class="hero__eyebrow">Un message, une date, une surprise</p>
	<h1 class="hero__title" >Et si vous écriviez au futur ?</h1>
	<p class="hero__text">
		Créez une capsule temporelle pour quelqu’un que vous aimez.
		Écrivez votre message, choisissez sa date d’ouverture et scellez-le.
		Jusqu’à ce jour, son destinataire ne verra que la capsule et le temps
		qu’il lui reste avant de pouvoir l’ouvrir.
	</p>
</div>

<div class="explain">
	<h2 class="explain__title">Comment ça marche ?</h2>
	<p class="explain__item"><strong>Écrivez</strong> un titre et votre message.</p>
	<p class="explain__item"><strong>Choisissez</strong> un destinataire et une date d’ouverture.</p>
	<p class="explain__item"><strong>Scellez</strong> la capsule : le message attendra le bon moment.</p>
</div>

<div class="themes">
	<h2 class="themes__title">Une capsule pour chaque occasion</h2>
	<p class="themes__eyebrow">Un souvenir à partager, un objectif à encourager, une blague à révéler ou un défi à relever.</p>
	<div class="themes__list">
		<li>Souvenir</li>
		<li>Objectif</li>
		<li>Humour</li>
		<li>Défi</li>
	</div>
</div>

<div class="links">
	<h2 class="links__title">Le bon moment viendra. Le message est à vous.</h2>
	<a class="links__link" href="/add">Sceller une capsule</a>
	<a class="links__link" href="/list">Découvrir les capsules</a>
</div>

<?php
renderTemplate('default', [
	'title' => 'Acceuil',
	'css' => 'index',
	'content' => ob_get_clean(),
]);
?>