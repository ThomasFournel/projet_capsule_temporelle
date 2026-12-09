<?php ob_start() ?>

<div class="capsules-list">
	<?php
		renderTemplate('capsule', [
			'isOpened' => true,
		]);
	?>
</div>

<?php
renderTemplate('default', [
	'title' => 'Liste des capsules',
	'css' => 'list',
	'content' => ob_get_clean(),
]);
?>