<?php if (!empty($_SESSION['profiles'])): ?>
    <h2>Список анкет</h2>

    <?php foreach ($_SESSION['profiles'] as $index => $p): ?>
        <div class="card">
            <?php if (!empty($p["photo"])): ?>
                <img src="<?= $p["photo"] ?>" alt="Фото">
            <?php endif; ?>
            <div class="info">
                <strong>#<?= $index + 1 ?> <?= $p["name"] ?></strong><br>
                🎂 <?= $p["age"] ?> лет<br>
                🏙 <?= $p["city"] ?><br>
                📧 <?= $p["email"] ?><br>
                💻 <?= $p["language"] ?><br>
                🧠 Опыт: <?= $p["experience"] ?> лет
            </div>
        </div>
    <?php endforeach; ?>

<?php else: ?>
    <p>Пока анкет нет</p>
<?php endif; ?>





