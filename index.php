<?php
    require(__DIR__ . "/create-data.php");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <script defer src="script.js"></script>
    <title>Osztálynapló</title>
</head>
<body>
    <h1>Osztálynapló</h1>
    <div id="selects">
    <select id="classSelect">
        <option value="">Choose a class!</option>
        <?php foreach (array_keys($_SESSION["classes"]) as $class): ?>
            <option value="<?= htmlspecialchars($class, ENT_QUOTES, "UTF-8") ?>">
                <?= htmlspecialchars($class, ENT_QUOTES, "UTF-8") ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br>
    <select id="studentSelect">
        <option value="">Choose a student!</option>
    </select>
    </div>
    <p id="result"></p>
</body>
</html>