<?php ob_start() ?>

<div class="container">
	<h1 class="title">Sceller une capsule temporelle</h1>
	<p class="title__eyebrow">
		Écrivez un message pour le futur et choisissez le jour où votre destinataire
		pourra le découvrir.
	</p>

	<?php if (!empty($error['global'])): ?>
		<p class="form__error"><?= $error['global'] ?></p>
	<?php endif; ?>

	<form class="form" action="" method="post">
		<div class="form__field">
			<?php if (!empty($error['titre'])): ?>
				<p class="form__error"><?= $error['titre'] ?></p>
			<?php endif; ?>
			<label for="titre">Titre de la capsule</label>
			<input
				type="text"
				id="titre"
				name="titre"
				maxlength="100"
				autocomplete="off"
				value="<?= isset($_POST['titre']) ? htmlspecialchars($_POST['titre']) : '' ?>"
				required
			>
		</div>

		<div class="form__field">
			<?php if (!empty($error['message'])): ?>
				<p class="form__error"><?= $error['message'] ?></p>
			<?php endif; ?>
			<label for="message">Votre message</label>
			<textarea
				id="message"
				name="message"
				rows="8"
				required
			><?= isset($_POST['message']) ? htmlspecialchars($_POST['message']) : '' ?></textarea>
		</div>

		<div class="form__field">
			<?php if (!empty($error['auteur'])): ?>
				<p class="form__error"><?= $error['auteur'] ?></p>
			<?php endif; ?>
			<label for="auteur">Votre prénom</label>
			<input
				type="text"
				id="auteur"
				name="auteur"
				maxlength="50"
				autocomplete="name"
				value="<?= isset($_POST['auteur']) ? htmlspecialchars($_POST['auteur']) : '' ?>"
				required
			>
		</div>

		<div class="form__field">
			<?php if (!empty($error['destinataire'])): ?>
				<p class="form__error"><?= $error['destinataire'] ?></p>
			<?php endif; ?>
			<label for="destinataire">À qui s’adresse cette capsule ?</label>
			<input
				type="text"
				id="destinataire"
				name="destinataire"
				maxlength="50"
				autocomplete="off"
				value="<?= isset($_POST['destinataire']) ? htmlspecialchars($_POST['destinataire']) : '' ?>"
				required
			>
		</div>

		<div class="form__field">
			<?php if (!empty($error['id_theme'])): ?>
				<p class="form__error"><?= $error['id_theme'] ?></p>
			<?php endif; ?>
			<label for="id_theme">Thème</label>
			<select id="id_theme" name="id_theme" required>
				<option value="" selected disabled>Choisissez un thème</option>
				<?php foreach ($themeList as $themeData) : ?>
					<option value="<?= $themeData["id_theme"] ?>"
						<?= (isset($_POST['id_theme']) && $_POST['id_theme'] == $themeData["id_theme"]) ? 'selected' : '' ?>
					><?= $themeData["nom_theme"] ?></option>
				<?php endforeach; ?>
			</select>
		</div>

		<div class="form__field">
			<?php if (!empty($error['date_ouverture'])): ?>
				<p class="form__error"><?= $error['date_ouverture'] ?></p>
			<?php endif; ?>
			<label for="date_ouverture">Date d’ouverture</label>
			<input
				type="date"
				id="date_ouverture"
				name="date_ouverture"
				min="<?= date('Y-m-d') ?>"
				value="<?= isset($_POST['date_ouverture']) ? htmlspecialchars($_POST['date_ouverture']) : '' ?>"
				required
			>
		</div>

		<button class="form__submit" type="submit">Sceller ma capsule</button>
	</form>
</div>

<a class="home-button" href="/">Retour</a>

<?php
renderTemplate('default', [
	'title' => 'Formulaire de création d\'une capsule',
	'css' => 'add',
	'content' => ob_get_clean(),
]);
?>