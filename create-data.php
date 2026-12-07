<?php
function generateGrade(): int {
    return rand(1,5);
}
function generateGrades(): array {
    $numberOfGrades = rand(1,5);
    $grades = [];
    for ($i=0; $i < $numberOfGrades; $i++) { 
        $grades[] = generateGrade();
    }
    return $grades;
}

function generateSubjects() {
    $subjects = ["math", "literature", "pe", "english", "biology", "chemistry", "history", "physics"];
    $returnSubjects = [];
    for ($i=0; $i < count($subjects); $i++) { 
        $returnSubjects[] = [$subjects[$i] => generateGrades()];
    }
    return $returnSubjects;
}
function generateStudent($DATA): array {
    $gender = rand(0,1);
    $menNames = $DATA["firstnames"]["men"];
    $womenNames = $DATA["firstnames"]["women"];
    $lastNames = $DATA["lastnames"];
    $firstName = $gender ? $menNames[rand(0,count($menNames)-1)] : $womenNames[rand(0,count($womenNames)-1)];
    $lastName = $lastNames[rand(0,count($lastNames)-1)];
    $fullName = $lastName . " " . $firstName;
    return ["name" => $fullName,
            "gender" => $gender]; 
}

function generateStudents($DATA, $numberOfStudents): array {
    $names = [];
    for ($i=0; $i < $numberOfStudents; $i++) {
        $student = generateStudent($DATA);
        $names[] = [
            $student["name"] => [
            "gender" => $student["gender"] ? "male" : "female",
            "grades" => generateSubjects()
            ]
        ];
    }
    return $names;
}

function main(): array {
    $classes = [];
    $filename = __DIR__ . "/classroom-data.php";

    if (!file_exists($filename)) {
        echo "classroom-data.php file not found!";
        return [];
    }
    
    include("classroom-data.php");
    $DATA = DATA;

    foreach ($DATA["classes"] as $value) {
        $numberOfStudents = rand(10,15);
        $classes[$value] = generateStudents($DATA, $numberOfStudents);
    }

    return $classes;
}

session_start();

if (!isset($_SESSION["classes"])) {
    $_SESSION["classes"] = main();
}
?>