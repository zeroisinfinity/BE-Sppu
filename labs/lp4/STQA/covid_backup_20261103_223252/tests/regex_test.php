<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/validation.php';

$cases = [
    ['N01', 'Name', 'Anita Sharma', true, fn() => valid_name('Anita Sharma')],
    ['N02', 'Name', "O'Connor", true, fn() => valid_name("O'Connor")],
    ['N03', 'Name', 'Anne-Marie', true, fn() => valid_name('Anne-Marie')],
    ['N04', 'Name', 'José Alvarez', true, fn() => valid_name('José Alvarez')],
    ['N05', 'Name', '', false, fn() => valid_name('')],
    ['N06', 'Name', 'John123', false, fn() => valid_name('John123')],
    ['E01', 'Email', 'student@example.com', true, fn() => valid_email('student@example.com')],
    ['E02', 'Email', 'student.example.com', false, fn() => valid_email('student.example.com')],
    ['E03', 'Email', 'user@localhost', false, fn() => valid_email('user@localhost')],
    ['E04', 'Email', '', false, fn() => valid_email('')],
    ['E05', 'Email', 'user name@example.com', false, fn() => valid_email('user name@example.com')],
    ['E06', 'Email', 'a@b.co', true, fn() => valid_email('a@b.co')],
    ['P01', 'Phone', '9876543210', true, fn() => valid_phone('9876543210')],
    ['P02', 'Phone', '123456789', false, fn() => valid_phone('123456789')],
    ['P03', 'Phone', '98765432101', false, fn() => valid_phone('98765432101')],
    ['P04', 'Phone', '98765abc10', false, fn() => valid_phone('98765abc10')],
    ['P05', 'Phone', '', false, fn() => valid_phone('')],
    ['P06', 'Phone', '5876543210', false, fn() => valid_phone('5876543210')],
    ['W01', 'Password', 'Secure#123', true, fn() => valid_password('Secure#123')],
    ['W02', 'Password', 'Ab#1xy', false, fn() => valid_password('Ab#1xy')],
    ['W03', 'Password', 'SecurePass#', false, fn() => valid_password('SecurePass#')],
    ['W04', 'Password', '', false, fn() => valid_password('')],
    ['W05', 'Password', 'Abcdefg1', false, fn() => valid_password('Abcdefg1')],
    ['C01', 'Comment', 'Helpful information.', true, fn() => valid_comment('Helpful information.')],
    ['C02', 'Comment', '', false, fn() => valid_comment('')],
    ['C03', 'Comment', '     ', false, fn() => valid_comment('     ')],
    ['C04', 'Comment', str_repeat('x', 1000), true, fn() => valid_comment(str_repeat('x', 1000))],
    ['C05', 'Comment', str_repeat('x', 1001), false, fn() => valid_comment(str_repeat('x', 1001))],
];

$passed = 0;
printf("%-5s %-10s %-32s %-9s %-9s %s\n", 'ID', 'Feature', 'Input (truncated)', 'Expected', 'Actual', 'Result');
printf("%s\n", str_repeat('-', 92));
foreach ($cases as [$id, $feature, $input, $expected, $run]) {
    $actual = $run();
    $ok = $actual === $expected;
    $passed += $ok ? 1 : 0;
    $display = str_replace(["\r", "\n", "\t"], ['\\r', '\\n', '\\t'], (string) $input);
    if (strlen($display) > 29) $display = substr($display, 0, 26) . '...';
    printf("%-5s %-10s %-32s %-9s %-9s %s\n", $id, $feature, $display, $expected ? 'Valid' : 'Invalid', $actual ? 'Valid' : 'Invalid', $ok ? 'PASS' : 'FAIL');
}
printf("\nSummary: %d/%d passed; %d failed.\n", $passed, count($cases), count($cases) - $passed);
exit($passed === count($cases) ? 0 : 1);
