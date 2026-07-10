<?php

function imc($peso, $alt)
{
    $imc = $peso / ($alt * $alt);
    echo "Seu IMC é : $imc\n\n";
}

echo imc(75, 1.75);