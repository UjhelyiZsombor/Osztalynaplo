<?php
require_once __DIR__ . '/classroom-data.php';
session_start();

//baaa
unset($_SESSION['classes']);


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
    </nav>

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