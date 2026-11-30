<?php
require_once 'classroom-data.php';
?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Iskolanévsor</title>

    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <h1>Iskolanévsor</h1>
</header>

<nav>
    <ul>
        <li>
            <a href="#" id="allStudentsBtn">
                Teljes névsor
            </a>
        </li>
        <li>
            Osztály szerinti lista
        </li>
    </ul>
</nav>

<div class="controls">

    <label for="classSelect">
        Osztály:
    </label>

    <select id="classSelect">
        <option value="">-- Válassz osztályt --</option>

        <?php foreach(DATA['classes'] as $class): ?>
            <option value="<?= $class ?>">
                <?= $class ?>
            </option>
        <?php endforeach; ?>

    </select>

</div>

<div id="studentList"></div>

<script src="js/script.js"></script>

</body>
</html>
