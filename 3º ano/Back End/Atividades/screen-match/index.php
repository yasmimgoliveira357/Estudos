<?php

require __DIR__ . "/src/modelo/genero.php";
require __DIR__ . "/src/modelo/filme.php";

echo "\nBem-Vindo a o Screen Match!\n";

$filme1 = new Filme('Thor Ragnarok', 2021, Genero::SuperHeroi);

$filme1 ->avaliar(10);
$filme1 ->avaliar(10);
$filme1 ->avaliar(9);
$filme1 ->avaliar(9);

echo $filme1->media() . "\n";

var_dump($filme1);