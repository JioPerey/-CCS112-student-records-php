<?php

function fetchAllStudents(PDO $databaseConnection)
{
    $selectStatement = $databaseConnection->query(
        'SELECT id, student_number, first_name, last_name, email, birth_date,
                gender, course, year_level, contact_number, created_at
         FROM students
         ORDER BY created_at DESC, id DESC'
    );

    return $selectStatement->fetchAll();
}

function isStudentNumberTaken(PDO $databaseConnection, $studentNumber)
{
    $checkStatement = $databaseConnection->prepare(
        'SELECT COUNT(*) FROM students WHERE student_number = :student_number'
    );
    $checkStatement->execute(['student_number' => $studentNumber]);

    return (int) $checkStatement->fetchColumn() > 0;
}

function isEmailTaken(PDO $databaseConnection, $emailAddress)
{
    $checkStatement = $databaseConnection->prepare(
        'SELECT COUNT(*) FROM students WHERE email = :email'
    );
    $checkStatement->execute(['email' => $emailAddress]);

    return (int) $checkStatement->fetchColumn() > 0;
}

function findDuplicateErrors(PDO $databaseConnection, array $formValues)
{
    $duplicateErrors = [];

    if (isStudentNumberTaken($databaseConnection, $formValues['student_number'])) {
        $duplicateErrors['student_number'] = 'This student number is already registered.';
    }

    if (isEmailTaken($databaseConnection, $formValues['email'])) {
        $duplicateErrors['email'] = 'This email address is already registered.';
    }

    return $duplicateErrors;
}

function insertStudent(PDO $databaseConnection, array $formValues)
{
    $insertStatement = $databaseConnection->prepare(
        'INSERT INTO students
            (student_number, first_name, last_name, email, birth_date,
             gender, course, year_level, contact_number)
         VALUES
            (:student_number, :first_name, :last_name, :email, :birth_date,
             :gender, :course, :year_level, :contact_number)'
    );

    $insertStatement->execute([
        'student_number' => $formValues['student_number'],
        'first_name' => $formValues['first_name'],
        'last_name' => $formValues['last_name'],
        'email' => $formValues['email'],
        'birth_date' => $formValues['birth_date'],
        'gender' => $formValues['gender'],
        'course' => $formValues['course'],
        'year_level' => (int) $formValues['year_level'],
        'contact_number' => $formValues['contact_number'],
    ]);
}
