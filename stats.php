<?php
require_once __DIR__ . "/create-data.php";

$classes = $_SESSION["classes"] ?? [];
$statistic = $_GET["statistic"] ?? "";
$result = "";

function htmlSC(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

function getStudentGrades(array $studentData): array {
    $result = [];
    foreach ($studentData["grades"] ?? [] as $subjectData) {
        foreach ($subjectData as $subjectGrades) {
            foreach ($subjectGrades as $grade) {
                $result[] = (int) $grade;
            }
        }
    }

    return $result;
}

function getStudentAverage(array $studentData): float {
    $grades = getStudentGrades($studentData);

    return count($grades) ? array_sum($grades) / count($grades) : 0;
}

function getClassGrades(array $students): array {
    $result = [];
    foreach ($students as $student) {
        foreach ($student as $studentData) {
            $result = array_merge($result, getStudentGrades($studentData));
        }
    }
    return $result;
}
//----------------------------------------------------------------------------------------------------------------------
switch ($statistic) {
    case "bestStudentInSchool":
        $bestName = "";
        $bestClass = "";
        $bestAverage = -1;

        foreach ($classes as $className => $students) {
            foreach ($students as $student) {
                foreach ($student as $name => $studentData) {
                    $average = getStudentAverage($studentData);

                    if ($average > $bestAverage) {
                        $bestName = $name;
                        $bestClass = $className;
                        $bestAverage = $average;
                    }
                }
            }
        }

        $result = $bestName !== ""
            ? "<p>Best student: " . htmlSC($bestName) . " — class: " . htmlSC($bestClass) . " — average: " . number_format($bestAverage, 2) . "</p>" : "<p>No data.</p>";
        break;

    case "bestStudentInEachClass":
        foreach ($classes as $className => $students) {
            $bestName = "";
            $bestAverage = -1;

            foreach ($students as $student) {
                foreach ($student as $name => $studentData) {
                    $average = getStudentAverage($studentData);

                    if ($average > $bestAverage) {
                        $bestName = $name;
                        $bestAverage = $average;
                    }
                }
            }

            if ($bestName !== "") {
                $result .= "<p>" . htmlSC($className) . ": "
                    . htmlSC($bestName) . " — average: "
                    . number_format($bestAverage, 2) . "</p>";
            }
        }
        break;

    case "bestClassInTheSchool":
        $bestClass = "";
        $bestAverage = -1;

        foreach ($classes as $className => $students) {
            $grades = getClassGrades($students);

            if (count($grades)) {
                $average = array_sum($grades) / count($grades);

                if ($average > $bestAverage) {
                    $bestClass = $className;
                    $bestAverage = $average;
                }
            }
        }

        $result = $bestClass !== ""
            ? "<p>Best class: " . htmlSC($bestClass)
                . " — average: " . number_format($bestAverage, 2) . "</p>"
            : "<p>No grade data.</p>";
        break;

    case "averageOfGradesInEachSubject":
        $subjectTotals = [];
        $subjectCounts = [];

        foreach ($classes as $students) {
            foreach ($students as $student) {
                foreach ($student as $studentData) {
                    foreach ($studentData["grades"] ?? [] as $subjectData) {
                        foreach ($subjectData as $subject => $grades) {
                            foreach ($grades as $grade) {
                                $subjectTotals[$subject] =
                                    ($subjectTotals[$subject] ?? 0) + (int) $grade;
                                $subjectCounts[$subject] =
                                    ($subjectCounts[$subject] ?? 0) + 1;
                            }
                        }
                    }
                }
            }
        }

        foreach ($subjectTotals as $subject => $total) {
            $average = $total / $subjectCounts[$subject];
            $result .= "<p>" . htmlSC($subject) . ": "
                . number_format($average, 2) . "</p>";
        }
        break;

    case "averageOfGradesInTheSchool":
        $grades = [];

        foreach ($classes as $students) {
            $grades = array_merge($grades, getClassGrades($students));
        }

        $result = count($grades)
            ? "<p>School average: "
                . number_format(array_sum($grades) / count($grades), 2)
                . "</p>"
            : "<p>No grade data.</p>";
        break;

    case "averageOfGradesInEachClass":
        foreach ($classes as $className => $students) {
            $grades = getClassGrades($students);

            if (count($grades)) {
                $average = array_sum($grades) / count($grades);
                $result .= "<p>" . htmlSC($className) . ": "
                    . number_format($average, 2) . "</p>";
            }
        }
        break;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <script defer src="helper-scripts.js"></script>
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
        <h2>Statistics</h2>
        <div id="selects">
        <form method="get" action="stats.php">
            <label for="statsSelect">Statistics:</label>
            <select id="statsSelect" name="statistic">
                <option value="">Select an option</option>
                <option value="bestStudentInSchool">Best student in the school</option>
                <option value="bestStudentInEachClass">Best student in each class</option>
                <option value="bestClassInTheSchool">Best class in the school</option>
                <option value="averageOfGradesInEachSubject">Average of grades in each subject</option>
                <option value="averageOfGradesInTheSchool">Average of grades in the school</option>
                <option value="averageOfGradesInEachClass">Average of grades in each class</option>
            </select>
            <button id="submitBtn" type="submit">Show</button>
        </form>
        </div>
        <div id="result">
            <?= $result ?>
        </div>
    </div>
</body>
</html>