<?php
require_once __DIR__.'/../src/functions.php';
$employees=loadEmployees(__DIR__.'/../data/employees.csv');
$departments=array_values(array_unique(array_column($employees,'department')));
$cases=json_decode(file_get_contents(__DIR__.'/../data/form_cases.json'),true,512,JSON_THROW_ON_ERROR);
$failed=0;
foreach($cases as $case){
    // Dataset specifies only name and experience; supply valid values for the other required fields.
    $values=normalizeInput($case+['department'=>$departments[0],'email'=>'ivan@example.test']);
    $actual=validateInput($values,$departments)===[];
    $pass=$actual===$case['valid'];
    echo $case['case'].': '.($pass?'PASS':'FAIL').PHP_EOL;
    if(!$pass)$failed++;
}
exit($failed?1:0);
