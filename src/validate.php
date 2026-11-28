<?php
declare(strict_types=1);

/*
- ITCS333 A4 starter — implement the three pure validation functions.
- They are unit-tested by the autograder (tests/UnitTest.php).
 */

function validate_required(string $v): bool
{
    return trim($v) !== '';
}

function validate_email(string $v): bool
{
    $email = trim($v);
    if ($email === '' || preg_match('/[\s\r\n]/', $email)) {
        return false;
    }

    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        return false;
    }

    $atPos = strrpos($email, '@');
    if ($atPos === false) {
        return false;
    }

    $domain = substr($email, $atPos + 1);
    return $domain !== '' && str_contains($domain, '.');
}

function validate_length(string $v, int $min, int $max): bool
{
    $len = mb_strlen($v, 'UTF-8');
    return $len >= $min && $len <= $max;
}
