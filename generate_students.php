<?php

require_once 'classroom-data.php';

function generateStudents(): array
{
    $students = [];

    foreach (DATA['classes'] as $class) {

        $count = rand(10, 15);

        for ($i = 0; $i < $count; $i++) {

            $gender = rand(0, 1) ? 'fiú' : 'lány';

            $firstname = $gender === 'fiú'
                ? DATA['firstnames']['men'][array_rand(DATA['firstnames']['men'])]
                : DATA['firstnames']['women'][array_rand(DATA['firstnames']['women'])];

            $lastname =
                DATA['lastnames'][array_rand(DATA['lastnames'])];

            $students[] = [
                'lastname' => $lastname,
                'firstname' => $firstname,
                'gender' => $gender,
                'class' => $class
            ];
        }
    }

    return $students;
}
