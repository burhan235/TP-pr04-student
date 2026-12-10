<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/functions.php';
$version = '1.0'; $date = date('d.m.Y'); $loadError = ''; $employees = [];
try { $employees = loadEmployees(__DIR__ . '/../data/employees.csv'); } catch (RuntimeException $exception) { $loadError = $exception->getMessage(); }
$departments = array_values(array_unique(array_column($employees, 'department')));
$filter = inputValue($_GET['department'] ?? '');
$filterError = $filter !== '' && !in_array($filter, $departments, true);
$visible = $filter === '' ? $employees : array_values(array_filter($employees, fn($employee) => $employee['department'] === $filter));
$values = normalizeInput([]); $errors = []; $success = false;
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $values = normalizeInput($_POST);
    $errors = validateInput($values, $departments);
    $success = $errors === [];
}
?>
<!doctype html><html lang="ru"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>ТРПО — Сотрудники и заявки</title><link rel="stylesheet" href="styles.css"></head><body>
<header><div class="container bar"><strong>ТРПО / Практика 04</strong><nav><a href="#employees">Сотрудники</a><a href="#request">Заявка</a></nav></div></header>
<main class="container"><section class="intro"><p class="eyebrow">PHP · GET · POST</p><h1>Сотрудники и заявки</h1><p>Учебное приложение для серверной обработки данных.</p><small>Версия <?=e($version)?> · Дата: <?=e($date)?> · PHP <?=e(PHP_VERSION)?></small></section>
<div class="stats"><article><span>Сотрудники</span><strong><?=e(count($employees))?></strong></article><article><span>Отделы</span><strong><?=e(count($departments))?></strong></article><article><span>Методы запросов</span><strong>GET / POST</strong></article></div>
<section class="panel" id="employees"><h2>Список сотрудников</h2><p>Источник: employees.csv</p>
<?php if ($loadError !== ''): ?><p class="error" role="alert"><?=e($loadError)?></p><?php endif; ?>
<form method="get" action="./#employees" class="filter"><div><label for="filter">Фильтр по отделу</label><select id="filter" name="department"><option value="">Все отделы</option><?php foreach ($departments as $department): ?><option value="<?=e($department)?>" <?=$filter === $department ? 'selected' : ''?>><?=e($department)?></option><?php endforeach;?></select></div><button>Применить</button><a class="reset" href="./#employees">Сбросить</a></form>
<p>Показано: <?=e(count($visible))?> из <?=e(count($employees))?></p><?php if ($filterError): ?><p class="error">Неизвестный отдел. Сбросьте фильтр.</p><?php endif;?>
<div class="table-wrap"><table><thead><tr><th>№</th><th>ФИО</th><th>Отдел</th><th>Стаж (лет)</th><th>Email</th></tr></thead><tbody><?php foreach ($visible as $employee): ?><tr><td><?=e($employee['id'])?></td><td><?=e($employee['name'])?></td><td><?=e($employee['department'])?></td><td><?=e($employee['experience'])?></td><td><?=e($employee['email'])?></td></tr><?php endforeach; ?><?php if (!$visible): ?><tr><td colspan="5">Нет записей.</td></tr><?php endif;?></tbody></table></div></section>
<section class="panel" id="request"><h2>Новая заявка сотрудника</h2><p>Данные проверяются на сервере. Заявка демонстрационная, без постоянного хранения.</p>
<?php if ($errors): ?><div class="error notice" role="alert"><strong>Исправьте ошибки:</strong><ul><?php foreach ($errors as $error): ?><li><?=e($error)?></li><?php endforeach;?></ul></div><?php endif;?>
<?php if ($success): ?><div class="success notice" role="status"><strong>Заявка успешно обработана.</strong><p><?=e($values['name'])?> · <?=e($values['department'])?> · Стаж: <?=e($values['experience'])?> · <?=e($values['email'])?></p></div><?php endif;?>
<form method="post" action="./#request" novalidate><div class="fields">
<?php foreach (['name'=>'ФИО','email'=>'Электронная почта','experience'=>'Стаж (лет)','department'=>'Отдел'] as $key=>$label): ?><div><label for="<?=e($key)?>"><?=e($label)?></label>
<?php if ($key === 'department'): ?><select id="department" name="department" required aria-invalid="<?=isset($errors[$key])?'true':'false'?>"><option value="">Выберите отдел</option><?php foreach ($departments as $department): ?><option value="<?=e($department)?>" <?=$values[$key] === $department ? 'selected' : ''?>><?=e($department)?></option><?php endforeach;?></select>
<?php else: ?><input id="<?=e($key)?>" name="<?=e($key)?>" type="<?=$key==='email'?'email':($key==='experience'?'number':'text')?>" value="<?=e($values[$key])?>" required <?=$key==='experience'?'min="0" max="60" step="1"':($key==='name'?'minlength="2" maxlength="100"':'')?> aria-invalid="<?=isset($errors[$key])?'true':'false'?>"><?php endif;?>
<?php if(isset($errors[$key])): ?><small class="error"><?=e($errors[$key])?></small><?php endif;?></div><?php endforeach;?>
</div><button>Отправить заявку</button></form></section></main><footer class="container">Практическая работа №4 · Технологии разработки программного обеспечения</footer></body></html>
