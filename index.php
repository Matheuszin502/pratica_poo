<?php
include "classes/aluno.php";
include "classes/data.php";
include "classes/cor.php";
include "classes/cadeira.php";
include "classes/cadeira_com_mesa.php";
include "classes/cadeira_com_rodinhas.php";
include "classes/sala.php";
# comando para iniciar o script: php index.php

# testa classe Aluno
$a1 = new Aluno("João", 18);
$a2 = new Aluno("Pedro", 20);
echo $a1, "\n", $a2, "\n";

$a1->setNome("Matheus");
echo $a1->getNome(), "\n";

# testa classe Data
$d1 = new Data(25, 10, 2000);
echo $d1, "\n";

# testa classe Cor
$cor1 = new Cor(255, 0, 0);
$cor2 = new Cor(255, 255, 0);
$cor3 = new Cor(255, 255, 255);
$cor4 = new Cor(0, 0, 0);

# testa classe Cadeira
$cadeira1 = new CadeiraComMesa($cor2, 50, 50);
$cadeira1->setAluno($a1);
$cadeira2 = new CadeiraComMesa($cor1, 25, 25);
$cadeira3 = new CadeiraComRodinhas(
    $cor3, 
    new Data(02, 01, 2026));
$cadeira4 = new CadeiraComROdinhas(
    $cor4, 
    new Data(28, 12, 2025));

echo $cadeira1, "\n", $cadeira2, "\n",  $cadeira3, "\n", $cadeira4, "\n";

# testa classe Sala e seus métodos mais importantes
$s1 = new Sala("A1", []);
$s1->addCadeira($cadeira1);
$s1->addCadeira($cadeira2);
$s1->addCadeira($cadeira3);
$s1->addCadeira($cadeira4);
echo $s1, "\n";

echo "Número de cadeiras com mesa disponíveis: {$s1->cadeirasComMesaDisponiveis()}", "\n";
echo "Número de cadeiras com rodinhas disponíveis: {$s1->cadeirasComRodinhasDisponiveis()}", "\n", "\n";

$cadeiraInserida1 = $s1->entraAluno(new Aluno(
    readline("Digite o nome do aluno à cadastrar: "), 
    readline("Digite a idade do aluno: ")
    ), 
    readline("Digite o tipo de cadeira(com mesa ou rodinha): ")
);
$cadeiraInserida2 = $s1->entraAluno(new Aluno(
    readline("Digite o nome do aluno à cadastrar: "), 
    readline("Digite a idade do aluno: ")
    ), 
    readline("Digite o tipo de cadeira(com mesa ou rodinha): ")
);

echo $cadeiraInserida1, "\n", $cadeiraInserida2, "\n", "\n";

echo "Número de cadeiras com mesa disponíveis: {$s1->cadeirasComMesaDisponiveis()}", "\n";
echo "Número de cadeiras com rodinhas disponíveis: {$s1->cadeirasComRodinhasDisponiveis()}", "\n";