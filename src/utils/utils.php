<?php
function redirectTo($path) {
	header('Location: ' . $path);
}

function renderTemplate($path, $data = []) {
	extract($data);
	require "templates/$path.php";
}

function renderView($path, $data = []) {
	extract($data);
	require "views/$path.php";
}

function stringToDateTime(string $dateString, string $format = 'Y-m-d H:i:s'): \DateTime {
	$date = DateTime::createFromFormat($format, $dateString);
	if (!$date) {
		throw new Exception("Format de date invalide : $dateString");
	}
	return $date;
}