<?php

$id = $_GET["id"] ?? 0;

if ($id > 0) {
    if ($id == 1) {
        renderView('closedCapsule');
    } else {
        renderView('capsuleDetails', ['id' => $id]);
    }
} else {
    renderView('404');
}