<?php
    $isOpened = stringToDateTime($capsule["date_ouverture"], 'Y-m-d') < new DateTime();
?>

<div class="capsule" onclick="window.open('/details?id=<?= $capsule['id_capsule'] ?>', '_self')">
    <div class="capsule__image">
        <?php if ($isOpened) : ?>
            <img src="assets/img/capsule_opened.svg" alt="Capsule ouverte">
        <?php else : ?>
            <img src="assets/img/capsule_closed.svg" alt="Capsule fermée">
        <?php endif; ?>
    </div>
    <div class="capsule__data">
        <h3 class="capsule__title"><?= $capsule["titre"] ?></h3>

        <div class="capsule__data__extra">
            <p class="capsule__owner">De <?= $capsule["auteur"] ?></p>
            <p class="capsule__destination">Pour <?= $capsule["destinataire"] ?></p>
            <p class="capsule__theme"><?= $capsule["nom_theme"] ?></p>
        </div>

        <?php if ($isOpened) : ?>
            <p class="capsule__opened">Ouverte</p>
        <?php else : ?>
            <p class="capsule__date"><?= stringToDateTime($capsule["date_ouverture"], 'Y-m-d')->format('d M Y') ?></p>
        <?php endif; ?>

    </div>
</div>