<?php

echo "Qual horário?";
$horario = (float) fgets (STDIN);

if( $horario >= 4 && $horario <= 11)
{
    echo "Bom dia!";
}
elseif($horario >=12 && $horario <= 17)
{
    echo"Boa Tarde!";
}
else
{
    echo"Boa Noite!";
}




