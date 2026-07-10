<?php

echo "Seja Bem-Vindo Prentys!\n";
$saldoatual = 1000;

echo "*************************** \n";
echo "Titular: Prentys Assis \n";
echo "Saldo Atual: R$1000 \n";
echo "*************************** \n";

do
{
    echo "1.Consultar saldo atual \n";
    echo "2.Sacar valor \n";
    echo "3.Depositar valor \n";
    echo "4.Sair \n";

    $opcao = (float) fgets(STDIN);

    switch ($opcao)
    {
        case 1: 
            echo "Seu saldo atual é $saldoatual \n"; 
            break;

        case 2: 
            echo "Quanto você deseja sacar? \n";
            $saque = (float) fgets(STDIN);

            if($saque<$saldoatual)
            {
            $saldoatual-=$saque;
            echo "Saldo atual $saldoatual.\n";
            }
            else
            {
                echo "Saldo insuficiente!";
            }
            break;

        case 3:
            echo "Qual valor você deseja depositar? \n";
            $valordep = (float) fgets(STDIN);

            if($valordep<0)
            {
                echo "Valor inválido para depósito";
            }
            else
            {
                $saldoatual += $valordep;
                echo "Saldo atual $saldoatual.\n";
                break;
            }

        case 4:
            echo "Adeus!\n";
            break;
        
        default:
        echo "Opção inválida!\n";
    }

}
while($opcao!=4);