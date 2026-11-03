<?php
declare(strict_types=1);

/** Shared server-side validation rules; mirror these in assets/js/validation.js. */
function valid_name(string $value): bool
{
    $value = trim($value);
    // Unicode letters/marks plus spaces, apostrophes and hyphens; no digits/control characters.
    return $value !== '' && (bool) preg_match("/^[\\p{L}\\p{M}]+(?:[ '\x{2019}-][\\p{L}\\p{M}]+)*$/u", $value);
}

function valid_email(string $value): bool
{
    $value = trim($value);
    // Practical format check only; it cannot prove the mailbox exists.
    return $value !== '' && strlen($value) <= 254
        && (bool) preg_match('/^[A-Z0-9.!#$%&\'*+\/=?^_`{|}~-]+@[A-Z0-9](?:[A-Z0-9-]{0,61}[A-Z0-9])?(?:\.[A-Z0-9](?:[A-Z0-9-]{0,61}[A-Z0-9])?)+$/iD', $value);
}

function valid_phone(string $value): bool
{
    // Project assumption: Indian mobile number without +91 or spaces, beginning 6-9.
    return (bool) preg_match('/^[6-9][0-9]{9}$/D', trim($value));
}

function valid_password(string $value): bool
{
    // At least 8 characters, with uppercase, lowercase, digit and non-alphanumeric symbol.
    return strlen($value) >= 8 && strlen($value) <= 72
        && (bool) preg_match('/[A-Z]/', $value)
        && (bool) preg_match('/[a-z]/', $value)
        && (bool) preg_match('/[0-9]/', $value)
        && (bool) preg_match('/[^A-Za-z0-9]/', $value);
}

function valid_comment(string $value): bool
{
    $value = trim($value);
    $length = preg_match_all('/./us', $value, $matches);
    return $length !== false && $length >= 1 && $length <= 1000;
}

if (!function_exists('e')) {
    function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
