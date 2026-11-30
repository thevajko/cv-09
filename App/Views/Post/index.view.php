<?php

/** @var \App\Models\Post[] $posts */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */

use App\Configuration;
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col">
            <?php if ($user->isLoggedIn()) { ?>
                <a href="<?= $link->url('post.add') ?>" class="btn btn-success">Pridať príspevok</a>
            <?php } ?>
            <?php if (count($posts) > 0) { ?>
                <button type="button" class="btn btn-primary slideshow-open">Slideshow</button>
            <?php } ?>
        </div>
    </div>
    <div class="row g-4 justify-content-center">
        <?php foreach ($posts as $post) { ?>
            <div class="col-auto mw-100">
                <div class="card post h-100">
                    <img src="<?= e($link->asset(Configuration::UPLOAD_URL . $post->getPicture())) ?>"
                         class="card-img-top" alt="<?= e($post->getText() ?? '') ?>">
                    <div class="card-body">
                        <p class="card-text"><?= e($post->getText()) ?></p>
                        <p class="card-text">Autor: <?= e($post->getAuthor() ?? 'Neznámy') ?></p>
                    </div>
                    <div class="card-footer d-flex gap-2 justify-content-end">
                        <?php if ($user->isLoggedIn()) { ?>
                            <?php $liked = $post->isLikedBy($user->getName()); ?>
                            <form method="post" action="<?= $link->url('post.like') ?>" class="me-auto">
                                <input type="hidden" name="id" value="<?= $post->getId() ?>">
                                <button type="submit" class="btn <?= $liked ? 'btn-primary' : 'btn-outline-primary' ?>"
                                        title="<?= $liked ? 'Odobrať lajk' : 'Páči sa mi to' ?>"
                                        aria-pressed="<?= $liked ? 'true' : 'false' ?>">
                                    <i class="bi bi-hand-thumbs-up"></i> <?= $post->getLikeCount() ?>
                                </button>
                            </form>
                        <?php } else { ?>
                            <span class="me-auto"><i class="bi bi-hand-thumbs-up"></i> <?= $post->getLikeCount() ?></span>
                        <?php } ?>
                        <?php if ($user->isLoggedIn() && $post->getAuthor() === $user->getName()) { ?>
                            <a href="<?= $link->url('post.edit', ['id' => $post->getId()]) ?>"
                               class="btn btn-primary">Upraviť</a>
                            <form method="post" action="<?= $link->url('post.delete') ?>">
                                <input type="hidden" name="id" value="<?= $post->getId() ?>">
                                <button type="submit" class="btn btn-danger">Zmazať</button>
                            </form>
                        <?php } ?>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>
