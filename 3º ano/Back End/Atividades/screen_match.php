<?php

$nomeFilme = "Top Gun - Maverick"; //string
$genero = match ($nomeFilme)
{
    "Top Gun - Maverick" => "Ação",
    "Thor Ragnarok" => "Super Héroi",
    "Se Beber não Case" => "Comédia",
    default => "Desconhecido",
};


$anoLacamento = 2022;             //Int

$somaDeNotas = 9;
$somaDeNotas += 6;
$somaDeNotas += 8;
$somaDeNotas += 7.5;
$somaDeNotas += 5;

$notaFilme=$somaDeNotas / 5;    //Float
$planoPrime = true;            //Bool

$incluidoNoPlano = $planoPrime || $anoLacamento <= 2000;

//Bloco de Código

if ($anolancamento > 2022) 
    {
        echo "\nLançamento!\n";
    }
elseif ($anoLacamento > 2022 && $anoLacamento <= 2022)
    {
        echo "\nAinda é Novo!\n";
    }
else
    {
        echo "\nNão é Lançamento!\n";
    }

echo "\nBem-Vindo a o screen-match!\n\n";

echo "\tNome do Filme: $nomeFilme\n";
echo "\tNome do Filme:" . $nomeFilme ."\n";
echo "\tNota do Filme: $notaFilme\n";
echo "\tNota do Filme:" . $notaFilme . "\n";
echo "\tAno De Lançamento: $incluidoNoPlano\n";
echo "\tAno De Lançamento:" . $incluidoNoPlano . "\n";
echo "\tGênero do Filme: $genero\n";
echo "\tGênero do Filme: ". $genero . "\n\n";

echo json_decode($nomeFilme);