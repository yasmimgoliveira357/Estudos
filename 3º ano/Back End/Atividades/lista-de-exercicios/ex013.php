<?php

function rnumero( float $n1, float $n2, string $operacao )
{
    if($operacao == "Adição")
    {
        $resultado = $n1 + $n2;
        echo "$resultado";
    }
    elseif($operacao == "Subtração")
    {
        $resutado2 == $n1 - $n2;
        echo "$resultado2";
    }
    elseif($operacao == "Multiplicação")
    {
        $resultado3 = $n1 * $n2;
        echo "$resultado3";
    }
    else
    {
        $resultado4 = $n1 / $n2;
        echo "$resultado4";
    }
}

echo rnumero(12, 2, "Multiplicação");