<?php
$alunos = [
    "Ana"     => 9.5,
    "Bruno"   => 7.8,
    "Carla"   => 8.2,
    "Diego"   => 6.9,
    "Eduarda" => 10
];

foreach ($alunos as $nome => $nota) {
    echo "O aluno(a) $nome tirou nota $nota.<br>";
}
?>