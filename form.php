<form action="handler.php" method="POST" enctype="multipart/form-data" class="form">
    <h2>Добавить анкету</h2>
    <input type="text" name="name" placeholder="Имя" required>
    <input type="file" name="photo"><br>
    <input type="number" name="age" placeholder="Возраст" required>
    <input type="text" name="city" placeholder="Город" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="language" placeholder="Любимый язык программирования" required>
    <input type="number" name="experience" placeholder="Опыт (лет)" required>
    <button type="submit">Добавить</button>
    <button type="reset">Очистить</button>
</form>




