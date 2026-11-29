<h1><?= htmlspecialchars($article->getName() )?></h1>

<?php if($article->getImg() !== null): ?>
    <img  class="img-fluid" src="<?= $article->getImg() ?>" alt="">
<?php endif; ?>

<p><?= htmlspecialchars($article->getText() )?></p>

<p>Автор: <?= htmlspecialchars($article->getAuthor()->getNickname() )?></p>

<?php if($article->getAuthorId() === $user->getId()): ?>
    <div>
        <p><a href="article/<?= htmlspecialchars($article->getId() )?>/edit" class ="btn btn-primary">Редактировать</a></p>

        <form action="article/<?= htmlspecialchars($article->getId() )?>/delete" method="post">
            <input type="submit" value="Удалить" class="btn btn-primary">
        </form>
    </div>
<?php endif; ?>
