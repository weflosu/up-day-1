<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Задание 2: Анкета абитуриента</title>
</head>
<body>
<h2>Анкета абитуриента</h2>

<?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
    <?php
    $name = trim($_POST['name'] ?? ''); // имя без пробелов
    $age = isset($_POST['age']) ? (int)$_POST['age'] : 0; // если есть, то переданный возраст, иначе 0
    $lang = $_POST['lang'] ?? ''; // защищаемся от пустых полей
    $agree = isset($_POST['agree']); // true если отмечен, false если нет

    $errors = [];

    // Валидация
    if ($name === '') {
        $errors[] = "Поле ФИО обязательно для заполнения.";
    }
    if ($age < 14) {
        $errors[] = "Возраст должен быть не менее 14 лет.";
    }
    if ($lang === '') {
        $errors[] = "Выберите любимый язык программирования.";
    }
    if (!$agree) {
        $errors[] = "Без согласия анкета не принимается.";
    }

    // Вывод результатов
    if (!empty($errors)) { // если есть ошибки (не пусто), то форматируем текст (красный) и выводим список ошибок
        echo "<ul style='color:red;'>";
        foreach ($errors as $error) {
            echo "<li>$error</li>";
        }
        echo "</ul>";
    } else { // если ошибок нет - выводим анкету
        echo "<h3 style='color:green;'>Анкета принята!</h3>";
        echo "<p><b>Имя:</b> " . htmlspecialchars($name) . "</p>";
        echo "<p><b>Возраст:</b> " . htmlspecialchars($age) . "</p>";
        echo "<p><b>Любимый язык:</b> " . htmlspecialchars($lang) . "</p>";

        if ($lang === 'PHP') { // дополнительно, если любимый язык - PHP
            echo "<p><b>Отличный выбор!</b></p>";
        }
    }
    ?>
<?php endif; ?>


<form method="post">
    <p>
        <label for="name">ФИО:</label>
        <input type="text" name="name" id="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
    </p>
    <p><label for="age">Возраст:</label>
        <input type="number" name="age" id="age" value="<?= htmlspecialchars($_POST['age'] ?? '') ?>" required></p>
    <p>
        <label for="lang">Любимый язык:</label>
        <select name="lang" id="lang" required>
            <option value="">-- Выберите --</option>
            <option value="PHP" <?= (($_POST['lang'] ?? '') === 'PHP') ? 'selected' : '' ?> >PHP</option>
            <option value="Python" <?= (($_POST['lang'] ?? '') === 'Python') ? 'selected' : '' ?> >Python</option>
            <option value="JavaScript" <?= (($_POST['lang'] ?? '') === 'JavaScript') ? 'selected' : '' ?> >JavaScript</option>
            <option value="C++" <?= (($_POST['lang'] ?? '') === 'C++') ? 'selected' : '' ?> >C++</option>
        </select>
    </p>
    <p><input type="checkbox" id="agree" name="agree" <?= isset($_POST['agree']) ? 'checked' : '' ?>>
        <label for="agree">Согласен на обработку данных</label></p>
    <p>
        <button type="submit">Отправить анкету</button>
    </p>
</form>
</body>
</html>