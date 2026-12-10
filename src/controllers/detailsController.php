<?php

$id = $_GET["id"] ?? 0;

if ($id > 0) {
    try {
        $capsule = (new Models\Capsule())->getById(intval($id));
        if (stringToDateTime($capsule["date_ouverture"], 'Y-m-d') > new DateTime()) {
            renderView('closedCapsule', ['capsule' => $capsule]);
        } else {
            renderView('capsuleDetails', ['capsule' => $capsule]);
        }
    } catch (Exception $e) {
         renderView('404', ["error" => $e->getMessage()]);
    }
} else {
    renderView('404');
}