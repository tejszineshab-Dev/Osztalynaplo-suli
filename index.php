<?php
require_once __DIR__ . "/create-data.php";

$classes = $_SESSION["classes"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <script defer src="helper-scripts.js"></script>
    <script defer src="script-index.js"></script>
    <title>Osztálynapló</title>
</head>
<body>
    <div id="header">
        <h1>Class register</h1>
        <ul>
            <li><a href="index.php">Classes</a></li>
            <li><a href="stats.php">Statistics</a></li>
        </ul>
    </div>
    <div id="content">
        <h2>Classes</h2>
        <div id="selects">
            <label for="classSelect">Classes:</label>
            <select id="classSelect" name="classSelect">
                <option value="">Select a class!</option>
                <?php foreach (array_keys($_SESSION["classes"]) as $class): ?>
                    <option value="<?= htmlspecialchars($class, ENT_QUOTES, "UTF-8") ?>">
                        <?= htmlspecialchars($class, ENT_QUOTES, "UTF-8") ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <br>
            <label for="studentSelect">Students:</label>
            <select id="studentSelect" name="studentSelect">
                <option value="">Select a student!</option>
            </select>
        </div>
        <p id="result"></p>
    </div>
</body>
</html>