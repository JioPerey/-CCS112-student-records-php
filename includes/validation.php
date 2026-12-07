<?php

require_once __DIR__ . '/functions.php';

function validateStudentNumber($studentNumber)
{
    if ($studentNumber === '') {
        return 'Student number is required.';
    }

    if (!preg_match('/^[0-9]{4}-[0-9]{5}$/', $studentNumber)) {
        return 'Student number must look like 2026-00001.';
    }

    return '';
}

function validatePersonName($nameValue, $fieldLabel)
{
    if ($nameValue === '') {
        return $fieldLabel . ' is required.';
    }

    if (strlen($nameValue) > 50) {
        return $fieldLabel . ' must be 50 characters or fewer.';
    }

    if (!preg_match("/^[\p{L}][\p{L} .'-]*$/u", $nameValue)) {
        return $fieldLabel . ' can only have letters, spaces, periods, hyphens and apostrophes.';
    }

    return '';
}

function validateEmailAddress($emailAddress)
{
    if ($emailAddress === '') {
        return 'Email address is required.';
    }

    if (strlen($emailAddress) > 100) {
        return 'Email address must be 100 characters or fewer.';
    }

    if (!filter_var($emailAddress, FILTER_VALIDATE_EMAIL)) {
        return 'Enter a valid email address.';
    }

    return '';
}

function validateBirthDate($birthDateValue)
{
    if ($birthDateValue === '') {
        return 'Birth date is required.';
    }

    $birthDate = DateTime::createFromFormat('!Y-m-d', $birthDateValue);

    if ($birthDate === false || $birthDate->format('Y-m-d') !== $birthDateValue) {
        return 'Enter a valid birth date.';
    }

    $today = new DateTime('today');

    if ($birthDate > $today) {
        return 'Birth date cannot be in the future.';
    }

    $ageInYears = $birthDate->diff($today)->y;

    if ($ageInYears < 15) {
        return 'Student must be at least 15 years old.';
    }

    if ($ageInYears > 100) {
        return 'Enter a realistic birth date.';
    }

    return '';
}

function validateChoice($selectedValue, array $allowedValues, $fieldLabel)
{
    if ($selectedValue === '') {
        return 'Select a ' . $fieldLabel . '.';
    }

    if (!in_array($selectedValue, $allowedValues, true)) {
        return 'Choose a ' . $fieldLabel . ' from the list.';
    }

    return '';
}

function validateYearLevel($yearLevelValue)
{
    if ($yearLevelValue === '') {
        return 'Select a year level.';
    }

    if (!ctype_digit($yearLevelValue)) {
        return 'Choose a year level from the list.';
    }

    $yearLevelOptions = getYearLevelOptions();

    if (!isset($yearLevelOptions[(int) $yearLevelValue])) {
        return 'Choose a year level from the list.';
    }

    return '';
}

function validateContactNumber($contactNumber)
{
    if ($contactNumber === '') {
        return 'Contact number is required.';
    }

    if (!preg_match('/^(09|\+639)[0-9]{9}$/', $contactNumber)) {
        return 'Use a Philippine mobile number like 09123456789.';
    }

    return '';
}

function validateStudentInput(array $formValues)
{
    $fieldErrors = [
        'student_number' => validateStudentNumber($formValues['student_number']),
        'first_name' => validatePersonName($formValues['first_name'], 'First name'),
        'last_name' => validatePersonName($formValues['last_name'], 'Last name'),
        'email' => validateEmailAddress($formValues['email']),
        'birth_date' => validateBirthDate($formValues['birth_date']),
        'gender' => validateChoice($formValues['gender'], getGenderOptions(), 'gender'),
        'course' => validateChoice($formValues['course'], getCourseOptions(), 'course'),
        'year_level' => validateYearLevel($formValues['year_level']),
        'contact_number' => validateContactNumber($formValues['contact_number']),
    ];

    return array_filter($fieldErrors, 'strlen');
}
