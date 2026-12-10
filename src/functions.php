<?php
declare(strict_types=1);
function e(string|int $value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function employeeFromRow(array $row): array {
    return ['id'=>(int)$row[0], 'name'=>$row[1], 'department'=>$row[2], 'experience'=>(int)$row[3], 'email'=>$row[4]];
}
function loadEmployees(string $path): array {
    if (!is_readable($path)) throw new RuntimeException('Файл сотрудников недоступен.');
    $file = fopen($path, 'r');
    if ($file === false) throw new RuntimeException('Не удалось открыть файл.');
    $rows = [];
    try {
        fgetcsv($file, 0, ';', '"', '');
        while (($row = fgetcsv($file, 0, ';', '"', '')) !== false) {
            if (count($row) === 5) $rows[] = employeeFromRow($row);
        }
    } finally { fclose($file); }
    return $rows;
}
function inputValue(mixed $value): string { return is_string($value) || is_int($value) ? trim((string)$value) : ''; }
function normalizeInput(array $input): array {
    return ['name'=>inputValue($input['name'] ?? ''), 'department'=>inputValue($input['department'] ?? ''), 'experience'=>inputValue($input['experience'] ?? ''), 'email'=>inputValue($input['email'] ?? '')];
}
function validateInput(array $values, array $departments): array {
    $errors = [];
    $length = preg_match_all('/./us', $values['name']);
    if ($length === false || $length < 2 || $length > 100) $errors['name'] = 'Введите имя длиной от 2 до 100 символов.';
    if (!in_array($values['department'], $departments, true)) $errors['department'] = 'Выберите отдел из списка.';
    $experience = filter_var($values['experience'], FILTER_VALIDATE_INT);
    if ($experience === false || $experience < 0 || $experience > 60) $errors['experience'] = 'Укажите целое число от 0 до 60.';
    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Укажите корректный email.';
    return $errors;
}
