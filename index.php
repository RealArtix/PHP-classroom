<?php
session_start();

/**
 * @author Kovács László
 * Array usage practice
 */
const DATA = [
    'lastnames' => [
        'Major', 'Riz', 'Kard', 'Pum', 'Víz', 'Kandisz', 'Patta', 'Para', 'Pop', 'Remek',
        'Ének', 'Szalmon', 'Ultra', 'Dil', 'Git', 'Har', 'Külö', 'Harm', 'Zsíros B.', 'Virra',
        'Kasza', 'Budipa', 'Bekre', 'Fejet', 'Minden', 'Bármi', 'Lapos', 'Bor', 'Mikorka',
        'Szikla', 'Fekete', 'Rabsz', 'Kalim', 'Békés', 'Szenyo',
    ],
    'firstnames' => [
        'men' => ['Ottó', 'Pál', 'Elek', 'Simon', 'Ödön', 'Kálmán', 'Áron', 'Elemér', 'Szilárd', 'Csaba'],
        'women' => ['Anna', 'Virág', 'Nóra', 'Zita', 'Ella', 'Viola', 'Emma', 'Áron', 'Mónika', 'Dóra', 'Blanka',
            'Piroska', 'Lenke', 'Mercédesz', 'Olga', 'Rita',]
    ],
    'classes' => [
        '11a', '11b', '11c', '12a', '12b', '12c',
    ],
    'subjects' => ['math', 'history', 'biology', 'chemistry', 'physics', 'informatics', 'alchemy', 'astrology'],
];

/**
 * 1. FELADAT: Véletlenszerű tanulók generálása minden osztályba (10-15 fő/osztály)
 */
function generateSchoolRoster(array $data): array
{
    $roster = [];

    foreach ($data['classes'] as $class) {
        $studentCount = rand(10, 15);
        $roster[$class] = [];

        for ($i = 0; $i < $studentCount; $i++) {
            $lastname = $data['lastnames'][array_rand($data['lastnames'])];
            
            // Véletlenszerű nem választása (0 = fiú, 1 = lány)
            $isMale = (bool)rand(0, 1);
            $gender = $isMale ? 'fiú' : 'lány';
            $genderKey = $isMale ? 'men' : 'women';
            
            $firstname = $data['firstnames'][$genderKey][array_rand($data['firstnames'][$genderKey])];

            $roster[$class][] = [
                'lastname'  => $lastname,
                'firstname' => $firstname,
                'class'     => $class,
                'gender'    => $gender
            ];
        }
    }

    return $roster;
}

// Ha még nincs legenerálva a névsor (vagy újragenerálást kértünk), létrehozzuk és mentjük Session-be
if (!isset($_SESSION['school_roster']) || isset($_GET['regenerate'])) {
    $_SESSION['school_roster'] = generateSchoolRoster(DATA);
    if (isset($_GET['regenerate'])) {
        header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
        exit;
    }
}

$schoolRoster = $_SESSION['school_roster'];

/**
 * 3. FELADAT: AJAX végpont kezelése
 * Ha ?ajax=1 paraméterrel érkezik a kérés, csak a HTML táblázatot küldjük vissza JSON vagy nyers HTML formátumban
 */
if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {
    $selectedClass = $_GET['class'] ?? 'all';
    $studentsToDisplay = [];

    if ($selectedClass === 'all') {
        foreach ($schoolRoster as $classStudents) {
            foreach ($classStudents as $student) {
                $studentsToDisplay[] = $student;
            }
        }
    } elseif (isset($schoolRoster[$selectedClass])) {
        $studentsToDisplay = $schoolRoster[$selectedClass];
    }

    // Táblázat generálása válaszként
    if (empty($studentsToDisplay)) {
        echo '<p>Nincsenek megjeleníthető tanulók.</p>';
    } else {
        echo '<table>';
        echo '<thead><tr><th>#</th><th>Vezetéknév</th><th>Keresztnév</th><th>Osztály</th><th>Nem</th></tr></thead>';
        echo '<tbody>';
        foreach ($studentsToDisplay as $index => $student) {
            $num = $index + 1;
            echo "<tr>
                    <td>{$num}.</td>
                    <td>" . htmlspecialchars($student['lastname']) . "</td>
                    <td>" . htmlspecialchars($student['firstname']) . "</td>
                    <td><span class='badge'>{$student['class']}</span></td>
                    <td>{$student['gender']}</td>
                  </tr>";
        }
        echo '</tbody></table>';
    }
    exit; // Megállítjuk a futást, hogy a teljes HTML oldal ne kerüljön bele az AJAX válaszba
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

    <!-- 4. FELADAT: Menü -->
    <nav class="menu">
        <button type="button" id="btn-all" class="active" onclick="showAllStudents()">Teljes iskolanévsor</button>
        <button type="button" id="btn-class" onclick="showSelectedClass()">Kiválasztott osztály tanulói</button>
        <a href="?regenerate=1" style="margin-left: auto;">Új névsor generálása</a>
    </nav>

    <!-- 2. FELADAT: Lenyíló lista az osztályokkal -->
    <div class="controls" id="class-selector-container">
        <label for="class-select"><strong>Válassz osztályt:</strong></label>
        <select id="class-select" onchange="onClassChange()">
            <?php foreach (DATA['classes'] as $class): ?>
                <option value="<?= htmlspecialchars($class) ?>">
                    <?= htmlspecialchars($class) ?> osztály (<?= count($schoolRoster[$class]) ?> fő)
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <h2 id="list-title">Teljes iskolanévsor</h2>

    <!-- 3. FELADAT: Ide tölti be az AJAX a tanulók listáját -->
    <div id="roster-container">
        Betöltés...
    </div>
</div>

<script src="script.js"></script>
</body>
</html>
