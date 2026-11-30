<?php

require_once 'generate_students.php';

$students = generateStudents();

$class = $_GET['class'] ?? '';

if ($class !== '') {
    $students = array_filter(
        $students,
        fn($student) => $student['class'] === $class
    );
}

echo json_encode(
    array_values($students),
    JSON_UNESCAPED_UNICODE
);
