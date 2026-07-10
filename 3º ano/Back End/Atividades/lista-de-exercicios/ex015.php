<?php

function fahr($grauC)
{
    $resultado = $grauC * 1.8;
    echo "$resultado";
}

echo fahr(30);