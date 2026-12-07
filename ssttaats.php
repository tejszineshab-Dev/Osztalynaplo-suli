<?php
require_once __DIR__ . "/create-data.php";

$classes = $_SESSION["classes"] ?? [];
$statistic = $_GET["statistic"] ?? "";
$result = "";

function escapeHtml(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

function getStudentGrades(array $studentData): array {
    $grades = [];

    foreach ($studentData["grades"] ?? [] as $subjectData) {
        foreach ($subjectData as $subjectGrades) {
            foreach ($subjectGrades as $grade) {
                $grades[] = (int) $grade;
            }
        }
    }

    return $grades;
}

function getStudentAverage(array $studentData): float {
    $grades = getStudentGrades($studentData);

    return count($grades) ? array_sum($grades) / count($grades) : 0;
}

function getClassGrades(array $students): array {
    $grades = [];

    foreach ($students as $student) {
        foreach ($student as $studentData) {
            $grades = array_merge($grades, getStudentGrades($studentData));
        }
    }

    return $grades;
}

switch ($statistic) {
    case "bestStudentInSchool":
        $bestName = "";
        $bestAverage = -1;

        foreach ($classes as $students) {
            foreach ($students as $student) {
                foreach ($student as $name => $studentData) {
                    $average = getStudentAverage($studentData);

                    if ($average > $bestAverage) {
                        $bestName = $name;
                        $bestAverage = $average;
                    }
                }
            }
        }

        $result = $bestName !== ""
            ? "<p>Best student: " . escapeHtml($bestName)
                . " — average: " . number_format($bestAverage, 2) . "</p>"
            : "<p>No student data.</p>";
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
                $result .= "<p>" . escapeHtml($className) . ": "
                    . escapeHtml($bestName) . " — average: "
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
            ? "<p>Best class: " . escapeHtml($bestClass)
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
            $result .= "<p>" . escapeHtml($subject) . ": "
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
                $result .= "<p>" . escapeHtml($className) . ": "
                    . number_format($average, 2) . "</p>";
            }
        }
        break;
}
?>
