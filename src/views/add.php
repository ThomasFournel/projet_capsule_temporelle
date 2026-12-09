<?php ob_start() ?>

<section class="capsule-form">
	<h1>Sceller une capsule temporelle</h1>
	<p>
		Écrivez un message pour le futur et choisissez le jour où votre destinataire
		pourra le découvrir.
	</p>

	<form action="" method="post">
		<div class="form-field">
			<label for="titre">Titre de la capsule</label>
			<input
				type="text"
				id="titre"
				name="titre"
				maxlength="100"
				autocomplete="off"
				required
			>
		</div>

		<div class="form-field">
			<label for="message">Votre message</label>
			<textarea
				id="message"
				name="message"
				rows="8"
				required
			></textarea>
		</div>

		<div class="form-field">
			<label for="auteur">Votre prénom</label>
			<input
				type="text"
				id="auteur"
				name="auteur"
				maxlength="50"
				autocomplete="name"
				required
			>
		</div>

		<div class="form-field">
			<label for="destinataire">À qui s’adresse cette capsule&nbsp;?</label>
			<input
				type="text"
				id="destinataire"
				name="destinataire"
				maxlength="50"
				autocomplete="off"
				required
			>
		</div>

		<div class="form-field">
			<label for="id_theme">Thème</label>
			<select id="id_theme" name="id_theme" required>
				<option value="" selected disabled>Choisissez un thème</option>
				<option value="1">Souvenir</option>
				<option value="2">Objectif</option>
				<option value="3">Humour</option>
				<option value="4">Défi</option>
			</select>
		</div>

		<div class="form-field">
			<label for="date_ouverture">Date d’ouverture</label>
			<input
				type="date"
				id="date_ouverture"
				name="date_ouverture"
				min="<?= date('Y-m-d') ?>"
				required
			>
		</div>

		<button type="submit">Sceller ma capsule</button>
	</form>
</section>

<?php
renderTemplate('default', [
	'title' => 'Formulaire de création d\'une capsule',
	'css' => 'add',
	'content' => ob_get_clean(),
]);
?>