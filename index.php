<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Анкеты пользователей</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="container">
    <h1>Анкеты пользователей</h1>

    <?php include "form.php"; ?>
    <?php include "list.php"; ?>
</div>

</body>
</html>
