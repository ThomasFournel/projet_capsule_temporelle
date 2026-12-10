<?php

$error = [];

if (!empty($_POST)) {
	$capsule = new Models\Capsule();

	try {
		$capsule->setTitre($_POST['titre']);
	} catch (\Exception $e) {
		$error['titre'] = $e->getMessage();
	}

	try {
		$capsule->setMessage($_POST['message']);
	} catch (\Exception $e) {
		$error['message'] = $e->getMessage();
	}

	try {
		$capsule->setAuteur($_POST['auteur']);
	} catch (\Exception $e) {
		$error['auteur'] = $e->getMessage();
	}

	try {
		$capsule->setDestinataire($_POST['destinataire']);
	} catch (\Exception $e) {
		$error['destinataire'] = $e->getMessage();
	}

	try {
		$capsule->setThemeId($_POST['id_theme']);
	} catch (\Exception $e) {
		$error['id_theme'] = $e->getMessage();
	}

	try {
		$capsule->setDateOuverture(stringToDateTime($_POST['date_ouverture'], 'Y-m-d'));
	} catch (\Exception $e) {
		$error['date_ouverture'] = $e->getMessage();
	}

	if (empty($error)) {
		try {
            $capsule->create();
			redirectTo('/list');
		} catch (\Exception $e) {
            $error['global'] = $e->getMessage();
        }
	}
}

$themeList = [];
try {
    $themeList = (new Models\Theme())->getAll();
} catch (\Exception $e) {
    $error['id_theme'] = $e->getMessage();
}

renderView('add', ['error' => $error, 'themeList' => $themeList]);