<?php ob_start() ?>

<a class="home-button" href="/">Acceuil</a>

<div class="capsules-list">
	<?php
	foreach ($capsuleList as $capsuleData) {
		renderTemplate('floatingCapsule', [
			'capsule' => $capsuleData
		]);
	}
	?>
</div>

<script src="assets/js/list.js"></script>

<?php
renderTemplate('default', [
	'title' => 'Liste des capsules',
	'css' => 'list',
	'content' => ob_get_clean(),
]);
?>