<?php
header("Content-Type: application/json; charset=utf-8");

session_start();

if (!isset($_SESSION["classes"])) {
    require __DIR__ . "/create-data.php";
}

$action = $_GET["action"] ?? "";

switch ($action) {
    case "getAll":
        echo json_encode(
            $_SESSION["classes"] ?? [],
            JSON_UNESCAPED_UNICODE
        );
        break;

    case "getStudents":
        $class = $_GET["class"] ?? "";
        $students = $_SESSION["classes"][$class] ?? [];

        echo json_encode($students, JSON_UNESCAPED_UNICODE);
        break;
    
    case "getGrades":
        $class = $_GET["class"] ?? "";
        $studentName = $_GET["student"] ?? "";

        $foundStudent = ["gender" => "", "grades" => []];
        if (isset($_SESSION["classes"][$class])) {
            foreach ($_SESSION["classes"][$class] as $studentObj) {
                if (isset($studentObj[$studentName])) {
                    $foundStudent = $studentObj[$studentName];
                    break;
                }
            }
        }

        echo json_encode($foundStudent, JSON_UNESCAPED_UNICODE);
        break;

    default:
        echo json_encode([]);
        break;
}
?>