<?php

$capsuleList = (new Models\Capsule())->getAll();

renderView('list', ["capsuleList" => $capsuleList]);