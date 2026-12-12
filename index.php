<?php
require_once __DIR__ . '/classroom-data.php';
session_start();

function generateStudent(string $class): array {
    $gender = ['men', 'women'][array_rand(['men', 'women'])];

    $grades = [];
    $subjects = DATA['subjects'];
    shuffle($subjects);
    $subjects = array_slice($subjects, 0, 5);
    $avgClass = [];
    
    foreach ($subjects as $subject) {
        $grades[$subject] = [];
        $count = rand(1, 5);
        $sum = 0;

        for ($i = 0; $i < $count; $i++) {
            $x = rand(1, 5);
            $grades[$subject][] = $x;
            $sum += $x;
        }
        $avgClass[$subject] = round($sum/$count,2);
    }
    
    $sum = 0;
    foreach ($avgClass as $i) { $sum += $i;}
    $avg = round($sum/5,2);

    return [
        'firstname' => DATA['firstnames'][$gender][array_rand(DATA['firstnames'][$gender])],
        'lastname'  => DATA['lastnames'][array_rand(DATA['lastnames'])],
        'gender'    => $gender,
        'class'     => $class,
        'grades'    => $grades,
        'avgClass' => $avgClass,
        'avg' => $avg
    ];
}

function generateClass(string $class): array {
    $students = [];
    $count = rand(10, 15);
    for ($i = 0; $i < $count; $i++) {
        $students[] = generateStudent($class);
    }
    return $students;
}
if (!isset($_SESSION['classes'])) {
    $classes = [];
    foreach (DATA['classes'] as $class) {
        $classes[$class] = generateClass($class);
    }
    $_SESSION['classes'] = $classes;
}

$classes = $_SESSION['classes'];

function BestClass(array $classes): array {
    $bestClassName = '';
    $highestAvg = 0;

    foreach ($classes as $className => $students) {
        if (empty($students)) continue;

        $sum = 0;
        foreach ($students as $student) {
            $sum += $student['avg'];
        }
        
        $classAvg = round($sum / count($students), 2);

        if ($classAvg > $highestAvg) {
            $highestAvg = $classAvg;
            $bestClassName = $className;
        }
    }

    return [
        'class' => $bestClassName,
        'avg' => $highestAvg
    ];
}
$bestClass = BestClass($classes);

function BestStudentsByClass(array $classes): array {
    $bestStudents = [];

    foreach ($classes as $className => $students) {
        $topStudent = null;

        foreach ($students as $student) {
            if ($topStudent === null || $student['avg'] > $topStudent['avg']) {
                $topStudent = $student;
            }
        }

        if ($topStudent !== null) {
            $bestStudents[$className] = $topStudent;
        }
    }

    return $bestStudents;
}
$bestStudents = BestStudentsByClass($classes);

function BestAvgBySubject(array $classes): array {
    $subjects = [];
    foreach (DATA['subjects'] as $x) {
        $subjects[$x] = [];
    }

    foreach ($classes as $className => $Student) {
        foreach ($Student as $singleStudent) {
            foreach ($singleStudent['avgClass'] as $subject => $avg) {
                $subjects[$subject][] = $avg;
            }
        }
    }

    $result = [];
    foreach ($subjects as $subject => $averages) {
        if (!empty($averages)) {
            $result[$subject] = round(array_sum($averages) / count($averages), 2);
        } else {
            $result[$subject] = 0;
        }
    }

    return $result;
}
$subjectAverages = BestAvgBySubject($classes);

function BestAvgBySubjectByClass(array $classes): array
{
    $result = [];

    foreach (DATA['classes'] as $className) {
        $subjects = [];
        foreach (DATA['subjects'] as $subject) {
            $subjects[$subject] = [];
        }

        if (!empty($classes[$className])) {
            foreach ($classes[$className] as $student) {
                foreach ($student['avgClass'] as $subject => $avg) {
                    $subjects[$subject][] = $avg;
                }
            }
        }

        foreach ($subjects as $subject => $averages) {
            if (!empty($averages)) {
                $result[$className][$subject] = round(array_sum($averages) / count($averages), 2);
            } else {
                $result[$className][$subject] = 0;
            }
        }
    }

    return $result;
}

$subjectAveragesByClass = BestAvgBySubjectByClass($classes);
 
function BestStudentsBySubject(array $classes): array {
    $bestStudents = [];

    foreach (DATA['subjects'] as $subject) {
        $topStudent = null;

        foreach ($classes as $students) {
            foreach ($students as $student) {
                if (!isset($student['avgClass'][$subject])) continue;

                if ($topStudent === null || $student['avgClass'][$subject] > $topStudent['avgClass'][$subject]) {
                    $topStudent = $student;
                }
            }
        }

        if ($topStudent !== null) {
            $bestStudents[$subject] = $topStudent;
        }
    }

    return $bestStudents;
}
$bestStudentsBySubject = BestStudentsBySubject($classes);

function BestStudentsBySubjectByClass(array $classes): array {
    $result = [];

    foreach ($classes as $className => $students) {
        $result[$className] = BestStudentsBySubject([$className => $students]);
    }

    return $result;
}
$bestStudentsBySubjectByClass = BestStudentsBySubjectByClass($classes);
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Osztálynapló</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <a data-class="all">Teljes iskolanévsor</a>
        <?php foreach (array_keys($classes) as $class): ?>
            <a data-class="<?= htmlspecialchars($class) ?>"><?= htmlspecialchars($class) ?></a>
        <?php endforeach; ?>
        <a id="stat">Statisztikák</a>
    </nav>

    <div id="statOut" hidden>
        <div id="BestStat">
            <div>Legjobb osztály: <?= htmlspecialchars($bestClass['class']) ?> (átlag: <?= $bestClass['avg'] ?>)</div>
            <div>Legjobb tanulók osztályonként:</div>
            <ul>
                <?php foreach ($bestStudents as $className => $student): ?>
                    <li>
                        <?= htmlspecialchars($className) ?>: 
                        <?= htmlspecialchars($student['lastname'] . ' ' . $student['firstname']) ?> 
                        (<?= $student['avg'] ?>)
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div id="SubjectStat">
            <div>Tantárgyak átlaga:</div>
            <ul>
                <?php foreach ($subjectAverages as $subject => $avg): ?>
                    <li>
                        <?= htmlspecialchars($subject) ?>: <?= htmlspecialchars((string)$avg) ?>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div>Tantárgyak átlaga osztályonként:</div>
            <?php foreach ($subjectAveragesByClass as $className => $subjects): ?>
                <h3><?= htmlspecialchars($className) ?></h3>
                <ul>
                    <?php foreach ($subjects as $subject => $avg): ?>
                        <li><?= htmlspecialchars($subject) ?>: <?= htmlspecialchars((string)$avg) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endforeach; ?>
        </div>
                
                <div id="ComboStat">
            <div>Legjobb tanulók tantárgyanként (iskolaszinten):</div>
            <ul style="font-weight: normal;">
                <?php foreach ($bestStudentsBySubject as $subject => $student): ?>
                    <li>
                        <?= htmlspecialchars($subject) ?>: 
                        <?= htmlspecialchars($student['lastname'] . ' ' . $student['firstname']) ?> 
                        - <?= htmlspecialchars($student['class']) ?>
                        (<?= $student['avgClass'][$subject] ?>)
                    </li>
                <?php endforeach; ?>
            </ul>

            <div>Legjobb tanulók tantárgyanként (osztályszinten):</div>
            <?php foreach ($bestStudentsBySubjectByClass as $className => $subjects): ?>
                <h3><?= htmlspecialchars($className) ?></h3>
                <ul style="font-weight: normal;">
                    <?php foreach ($subjects as $subject => $student): ?>
                        <li>
                            <?= htmlspecialchars($subject) ?>: 
                            <?= htmlspecialchars($student['lastname'] . ' ' . $student['firstname']) ?> 
                            (<?= $student['avgClass'][$subject] ?>)
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endforeach; ?>
        </div>

        </div>
    </div>

    <p>
        <select id="class">
            <option value="">Válassz osztályt...</option>
            <?php foreach (array_keys($classes) as $class): ?>
                <option value="<?= htmlspecialchars($class) ?>"><?= htmlspecialchars($class) ?></option>
            <?php endforeach; ?>
            <option value="all">Összes</option>
        </select>
    </p>

    <div id="out"></div>

    <script src="script.js"></script>
</body>
</html>