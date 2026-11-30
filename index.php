<?php
session_start();

/**
 * @author Kovács László
 */

const DATA = [
    'lastnames' => [
        'Major', 'Riz', 'Kard', 'Pum', 'Víz', 'Kandisz', 'Patta', 'Para', 'Pop', 'Remek',
        'Ének', 'Szalmon', 'Ultra', 'Dil', 'Git', 'Har', 'Külö', 'Harm', 'Zsíros B.', 'Virra',
        'Kasza', 'Budipa', 'Bekre', 'Fejet', 'Minden', 'Bármi', 'Lapos', 'Bor', 'Mikorka',
        'Szikla', 'Fekete', 'Rabsz', 'Kalim', 'Békés', 'Szenyo'
    ],

    'firstnames' => [
        'men' => [
            'Ottó', 'Pál', 'Elek', 'Simon', 'Ödön',
            'Kálmán', 'Áron', 'Elemér', 'Szilárd', 'Csaba'
        ],

        'women' => [
            'Anna', 'Virág', 'Nóra', 'Zita', 'Ella',
            'Viola', 'Emma', 'Mónika', 'Dóra', 'Blanka',
            'Piroska', 'Lenke', 'Mercédesz', 'Olga', 'Rita'
        ]
    ],

    'classes' => [
        '11a',
        '11b',
        '11c',
        '12a',
        '12b',
        '12c'
    ],

    'subjects' => [
        'Matematika',
        'Történelem',
        'Biológia',
        'Kémia',
        'Fizika',
        'Informatika',
        'Irodalom',
        'Földrajz'
    ]
];

/**
 * Diákok generálása
 */
function generateSchoolRoster(array $data): array
{
    $roster = [];

    foreach ($data['classes'] as $class) {

        $studentCount = rand(10, 15);
        $roster[$class] = [];

        for ($i = 0; $i < $studentCount; $i++) {

            $lastname = $data['lastnames'][array_rand($data['lastnames'])];

            $isMale = (bool) rand(0, 1);
            $gender = $isMale ? 'fiú' : 'lány';
            $genderKey = $isMale ? 'men' : 'women';

            $firstname =
                $data['firstnames'][$genderKey]
                [array_rand($data['firstnames'][$genderKey])];

            $grades = [];

            foreach ($data['subjects'] as $subject) {
                $grades[$subject] = rand(1, 5);
            }

            $average =
                round(
                    array_sum($grades) / count($grades),
                    2
                );

            $roster[$class][] = [
                'lastname' => $lastname,
                'firstname' => $firstname,
                'class' => $class,
                'gender' => $gender,
                'grades' => $grades,
                'average' => $average
            ];
        }
    }

    return $roster;
}

/*
|--------------------------------------------------------------------------
| Fejlesztés alatt minden oldalbetöltéskor újragenerál
|--------------------------------------------------------------------------
*/

$_SESSION['school_roster'] = generateSchoolRoster(DATA);

$schoolRoster = $_SESSION['school_roster'];

/**
 * AJAX végpont
 */
if (isset($_GET['ajax']) && $_GET['ajax'] == '1') {

    $selectedClass = $_GET['class'] ?? 'all';

    $studentsToDisplay = [];

    if ($selectedClass === 'all') {

        foreach ($schoolRoster as $classStudents) {

            foreach ($classStudents as $student) {
                $studentsToDisplay[] = $student;
            }
        }

    } else {

        if (isset($schoolRoster[$selectedClass])) {
            $studentsToDisplay = $schoolRoster[$selectedClass];
        }
    }

    if (empty($studentsToDisplay)) {

        echo "<p>Nincsenek megjeleníthető tanulók.</p>";

    } else {

        echo '<table>';

        echo '<thead>';
        echo '<tr>';

        echo '<th>#</th>';
        echo '<th>Vezetéknév</th>';
        echo '<th>Keresztnév</th>';
        echo '<th>Osztály</th>';
        echo '<th>Nem</th>';

        foreach (DATA['subjects'] as $subject) {
            echo '<th>' . htmlspecialchars($subject) . '</th>';
        }

        echo '<th>Átlag</th>';

        echo '</tr>';
        echo '</thead>';

        echo '<tbody>';

        foreach ($studentsToDisplay as $index => $student) {

            echo '<tr>';

            echo '<td>' . ($index + 1) . '.</td>';

            echo '<td>' . htmlspecialchars($student['lastname']) . '</td>';

            echo '<td>' . htmlspecialchars($student['firstname']) . '</td>';

            echo '<td><span class="badge">'
                . htmlspecialchars($student['class']) .
                '</span></td>';

            echo '<td>' . htmlspecialchars($student['gender']) . '</td>';

            foreach (DATA['subjects'] as $subject) {

                echo '<td>' .
                    $student['grades'][$subject] .
                    '</td>';
            }

            echo '<td class="average">'
                . $student['average']
                . '</td>';

            echo '</tr>';
        }

        echo '</tbody>';
        echo '</table>';
    }

    exit;
}
?>

<!DOCTYPE html>
<html lang="hu">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iskolanévsor</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="card">

    <h1>Iskolanévsor</h1>

    <nav class="menu">

        <button
            type="button"
            id="btn-all"
            class="active"
            onclick="showAllStudents()">
            Teljes iskolanévsor
        </button>

        <button
            type="button"
            id="btn-class"
            onclick="showSelectedClass()">
            Kiválasztott osztály tanulói
        </button>

    </nav>

    <div class="controls">

        <label for="class-select">
            <strong>Válassz osztályt:</strong>
        </label>

        <select id="class-select" onchange="onClassChange()">

            <?php foreach (DATA['classes'] as $class): ?>

                <option value="<?= htmlspecialchars($class) ?>">
                    <?= htmlspecialchars($class) ?>
                    osztály
                    (<?= count($schoolRoster[$class]) ?> fő)
                </option>

            <?php endforeach; ?>

        </select>

    </div>

    <h2 id="list-title">Teljes iskolanévsor</h2>

    <div id="roster-container">
        Betöltés...
    </div>

</div>

<script src="script.js"></script>

</body>
</html>
