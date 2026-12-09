<?php ob_start() ?>

<div class="hero">
	<p class="hero__eyebrow">Un message, une date, une surprise</p>
	<h1>Et si vous écriviez au futur ?</h1>
	<p>
		Créez une capsule temporelle pour quelqu’un que vous aimez.
		Écrivez votre message, choisissez sa date d’ouverture et scellez-le.
		Jusqu’à ce jour, son destinataire ne verra que la capsule et le temps
		qu’il lui reste avant de pouvoir l’ouvrir.
	</p>
</div>

<div class="explain">
	<h2>Comment ça marche ?</h2>
	<ol>
		<li><strong>Écrivez</strong> un titre et votre message.</li>
		<li><strong>Choisissez</strong> un destinataire et une date d’ouverture.</li>
		<li><strong>Scellez</strong> la capsule : le message attendra le bon moment.</li>
	</ol>
</div>

<div class="themes">
	<h2>Une capsule pour chaque occasion</h2>
	<p>Un souvenir à partager, un objectif à encourager, une blague à révéler ou un défi à relever.</p>
	<ul>
		<li>Souvenir</li>
		<li>Objectif</li>
		<li>Humour</li>
		<li>Défi</li>
	</ul>
</div>

<div class="links">
	<h2>Le bon moment viendra. Le message est à vous.</h2>
	<a href="/add">Sceller ma première capsule</a>
	<a href="/list">Découvrir les capsules</a>
</div>

<?php
renderTemplate('default', [
	'title' => 'Acceuil',
	'css' => 'index',
	'content' => ob_get_clean(),
]);
?>