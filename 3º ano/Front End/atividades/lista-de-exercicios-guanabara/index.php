<?php

$numero = $argv[1];
$nomeDaFuncao = 'ex' . $numero;

echo "========================================\n";
echo "   Executando o Exercício $numero\n";
echo "========================================\n\n";

$nomeDaFuncao(); 

echo "\n========================================\n";


// ÁREA DOS EXERCÍCIOS: Funções com a lógica de cada questão
// ==============================================================================

function ex01() 
{
    echo "\nOlá, Mundo!\n\n";
}

function ex02() 
{
    $nome = readline("Qual é o seu nome? ");
    echo "Olá $nome, é um prazer te conhecer!\n";
}

function ex03()
{
    $nome = readline("Qual é o seu nome? ");
    $salario = readline("Qual valor do seu salário?");

    echo "O Funcionário $nome tem um salário de R$ $salario em Junho.";
}

function ex04()
{
    $valor1 = readline("Fale um número inteiro: ");
    $valor2 = readline("Fale mais um número inteiro: ");
    
    echo "A soma entre $valor1 e $valor2 é igual a " . $valor1 + $valor2 . ".";
}

function ex05()
{
    $nota1 = readline("Qual Valor da sua primeira nota? ");
    $nota2 = readline("Qual valor da sua segunda nota? ");

    echo "A média entre $nota1 e $nota2 é igual a " . ($nota1 + $nota2) / 2 . ".";
}

function ex06()
{
    $num1 = readline("Fale um número inteiro: ");

    echo "O antecessor de $num1 é " . $num1 - 1 . "\n";
    echo "O sucessor de $num1 é " . $num1 + 1 . "\n";
}

function ex07()
{
    $num1 = readline("Me fale um número real: ");

    echo "O dobro de $num1 é " . $num1 * 2 . "\n";
    echo "A terça parte de $num1 é " . $num1 / 3 . "\n";
}

function ex08()
{
    $dist = readline("Me fale uma distância em metros: ");

    echo 
    (
        "A distância de $dist corresponde a: \n" .
        $dist / 1000 . "Km.\n" .
        $dist / 100 . "Hm. \n" .
        $dist / 10 . "Dam. \n" .
        $dist * 10 . "dm. \n" .
        $dist * 100 . "cm. \n" .
        $dist * 1000 . "mm. \n" 
    );
}

function ex09()
{
    $din = readline("Quantos reais você tem? ");

    echo "Você pode comprar " . $din / 3.45 . " dólares. \n";
}

function ex10()
{
    $alt = readline("Qual a altura dessa parede: \n");
    $larg = readline("Qual a largura dessa parede: \n");

    echo "A área dessa parede é ". $alt * $larg . " m² e será necessário " . ($alt * $larg) / 2 . " latas de tinta.";
}

function ex11()
{
    $a = readline("Valor de A: \n");
    $b = readline("Valor de B: \n");
    $c = readline("Valor de C: \n");

    echo "O valor de delta é: " . pow($b, 2) - 4 * $a * $c . ".";
}

function ex12()
{
    $preco = readline("Qual valor do produto? ");

    echo ('O valor desse produto com o desconto de 5% é: ' . $preco * 0.95 . '.');
}

function ex13()
{
    $salario = readline("Qual valor do seu salario: ");

    echo ("Novo salario será R$" . $salario * 1.15 . ".");
}

function ex14()
{
    define("precoDia", 90);
    define("precoKm", 0.20);

    $km = readline("Quantos Km foram rodados: ");
    $dias = readline("Quantos dias foram alugados: ");
    $carroTotal = ($km * precoKm) + ($dias * precoDia);


    echo ("O custo total do carro alugado será R$" . $carroTotal . ".");
}

function ex15()
{
    define("horasPorD", 8);
    define("horaTrab", 25);

    $diaTrab = readline("Quantos dias você trabalhou em um mês: ");
    $salario = ($diaTrab * horasPorD) * horaTrab;

    echo ('Ele trabalha ' . $diaTrab . ' dias e seu salario vai ser: ' . $salario . '.');
}

function ex16()
{
    define("minDeVida", 10);
    define("minPorDia", 1440);
    define("ano", 365);

    $cigarros = readline("Quantos cigaros você fuma por dia? ");
    $anosFumo = readline("A quantos anos você fuma? ");

    echo ('Você perdeu ' . ((($cigarros * ano * $anosFumo) * minDeVida) / minPorDia) . ' dias. ');
}

function ex17()
{
    define("multa", 5);
    $km = readline("Qual a velocidade do carro? ");

    if($km > 80)
    {
        echo ('Você recebeu uma multa de ' . (($km - 80) * multa));
    }
    else
    {
        echo('Boa viagem!');
    }
}

function ex18()
{
    define("idadeVotar", 16 );

    $idade = readline("Quantos anos você tem? ");

    if($idade < idadeVotar)
    {
        echo ('Você ainda não tem idade para votar!');
    }
    else
    {
        echo ('Você tem idade para votar!');
    }
}

function ex19()
{
    define("media", 7);
    $nome = readline("Qual seu nome? ");
    $nota1 = readline("Qual foi sua primeira nota? ");
    $nota2 = readline("E a sua segunda nota? ");
    $mediaNota = ($nota1 + $nota2) / 2;

    if($mediaNota > media)
    {
        echo ('O aluno(a) ' . $nome . ' teve um ótimo aproveitamento já que sua média de ' . $mediaNota . ' está maior que a média geral que é ' . media . '.' );
    }
    else
    {
        echo('A media de ' . $mediaNota . ' do aluno(a) ' . $nome . ' está bem mais baixa que a média geral, ele(a) precisa melhorar!');
    }
}

function ex20()
{
    $numero = readline("Fale um número inteiro: ");
    if($numero % 2 == 0)
    {
        echo ('O seu número ' . $numero . ' é par.');
    }
    else
    {
        echo ('O seu número ' . $numero . ' é ímpar.');
    }
}

function ex21()
{
    $ano = readline("Me fale um ano: ");

    if($ano % 4 == 0 )
    {
        echo ('O seu ano é bissexto!');
    }
    else
    {
        echo('O seu ano não é bissexto!');
    }
}

function ex22()
{
    define("anoAtual", 2026);
    define("idadeAlistar", 18);

    $anoNasceu = readline("Qual seu ano de nascimento? ");

    if((anoAtual - $anoNasceu) < idadeAlistar)
    {
        echo ('Você não pode se alistar faltam ' . (idadeAlistar -(anoAtual - $anoNasceu)) . ' anos.');
    }
    else
    {
        echo ('Você pode se alistar no exercito já que terá '. (anoAtual - $anoNasceu) . ' anos.');
    }
}

function ex23()
{
    define("desHomens", 5);
    define("desMulher", 13);
    define("sexo1", 'Feminino');
    define("sexo2", 'Masculino');

    $nome = readline("Qual seu nome? ");
    $sexo = readline("Qual seu gênero sexual? ");
    $valorCompras = readline("Quanto deu o valor das suas compras? ");

    if($sexo == sexo1)
    {
        echo ('Você ' . $nome . ' ganhou um desconto de ' . desMulher . '% e sua compra ficou no valor de R$' . ($valorCompras -(($valorCompras * desMulher)/100)) . '. Parabéns!');
    }
    else
    {
         echo ('Você ' . $nome . ' ganhou um desconto de ' . desHomens . '% e sua compra ficou no valor de R$' . ($valorCompras -(($valorCompras * desHomens)/100)) . '. Parabéns!');
    }
}

function ex24()
{
    define("Km1", 0.50);
    define("Km2", 0.45);

    $km = readline("Quanto Km você deseja percorrer? ");

    if($km < 200)
    {
        echo ('Você irá percorrer Km' . $km . ' e o valor da sua passagem será R$' . ($km * Km1));
    }
    else
    {
        echo ('Você irá percorrer Km' . $km . ' e o valor da sua passagem será R$' . ($km * Km2));
    }

}

function ex25()
{
    $a = readline("Fale o primeiro valor da reta: ");
    $b = readline("Agora fale o segundo: ");
    $c = readline("Fale o terceiro valor para finalizar: ");

    if(($a < $b + $c) && ($b < $a + $c) && ($c < $b + $a))
    {
        echo ('Você consegue formar um triângulo com esses três segmentos de reta!');
    }
    else
    {
        echo ('Você não vai conseguir formar um triângulo com esses três segmentos de reta. Sinto muito!');
    }
}

function ex26()
{
    $valor1 = readline("Fale o valor do primeiro número: ");
    $valor2 = readline("Fale o valor do segundo número: ");

    if($valor1 > $valor2)
    {
        echo ('O número '. $valor1 .' é maior.');
    }
    elseif($valor1 = $valor2)
    {
         echo ('O número '. $valor2 .' é maior.');
    }
    else
    {
        echo ('Os número '. $valor2 . ' e ' . $valor1 .' são iguais. Não existe valor maior!');
    }
}

function ex27()
{
    define("reprovado", 4.9);
    define("recuperacaoMin", 5.0);
    define("recuperacaoMax", 6.9);
    define("aprovado", 7.0);

    $nota1 = readline("Qual foi sua primeira nota? ");
    $nota2 = readline("Qual foi a sua segunda nota? ");

    if((($nota1 + $nota2)/2) <= reprovado)
    {
        echo ('A sua média é ' . (($nota1 + $nota2)/2) . '. Você foi REPROVADO!');
    }
    elseif((($nota1 + $nota2)/2) >= recuperacaoMin && (($nota1 + $nota2)/2) <= recuperacaoMax)
    {
        echo ('A sua média é '. (($nota1 + $nota2)/2) . '. Você está de RECUPERAÇÃO!');
    }
    else
    {
        echo ('A sua média é '. (($nota1 + $nota2)/2) . '. Você está de APROVADO, Parabéns!');
    }
}

function ex28()
{
    $alt = readline("Qual a altura do seu terreno? ");
    $larg = readline("Qual a largura desse terreno? ");

    if(($alt*$larg) < 100)
    {
        echo ('A área do seu terreno é de '. ($alt*$larg) .'m² que é classificado como TERRENO POPULAR!');
    }
    elseif(($alt*$larg) < 500)
    {
         echo ('A área do seu terreno é de '. ($alt*$larg) .'m² que é classificado como TERRENO MASTER!');
    }
    else
    {
         echo ('A área do seu terreno é de '. ($alt*$larg) .'m² que é classificado como TERRENO VIP!');
    }
}

function ex29()
{
    define("Sal1",3);
    define("Sal2",12.5);
    define("Sal3",20);

    $nome = readline("Qual seu nome? ");
    $salario = readline("Quanto você recebe? ");
    $anos = readline("A quanto anos você trabalha na empresa? ");

    if($anos < 3)
    {
        echo ($nome . 'o seu reajuste de salário será de '. Sal1 . '%. O valor que antes era R$'. $salario .' vai passar a ser R$'. (($salario * 0.3)+ $salario) .'. Parabéns!');
    }
    elseif($anos < 10)
    {
        echo ($nome . 'o seu reajuste de salário será de '. Sal2 . '%. O valor que antes era R$'. $salario .' vai passar a ser R$'. (($salario * 1.25)+ $salario) .'. Parabéns!');
    }
    else
    {
        echo ($nome . 'o seu reajuste de salário será de '. Sal3 . '%. O valor que antes era R$'. $salario .' vai passar a ser R$'. (($salario * 2.0)+ $salario) .'. Parabéns!');
    }
}

function ex30()
{
    $a = readline("Fale o primeiro valor da reta: ");
    $b = readline("Agora fale o segundo: ");
    $c = readline("Fale o terceiro valor para finalizar: ");

    if(($a < $b + $c) && ($b < $a + $c) && ($c < $b + $a))
    {
        echo "Os lados formam um triângulo: ";

        if($a == $b && $b == $c && $c == $a)
        {
            echo ('Equilátero (todos os lados iguais).');
        }
        elseif($a != $b && $b != $c &&  $a != $c)
        {
            echo ('Escaleno (todos os lados diferentes).');
        }
        else
        {
            echo ('Isósceles (dois lados iguais).');
        }
    }
    else
    {
        echo ('Os lados informados NÃO formam um triângulo.');
    }
}

function ex31()
{
    
}

function ex32()
{

}

function ex33()
{
    define("anoMeses", 12);
    define("valor", 30);

    $valCasa = readline("Qual o valor da casa? ");
    $salario = readline("Qual valor do seu salário? ");
    $anoPag = readline("Em quantos anos você deseja pagar essa casa? ");

    if(($valCasa / ($anoPag * anoMeses)) <= ($salario * 0.30))
    {
        echo ('Empréstimo aprovado!'. "\n");
        echo ('O valor da prestação será R$ '. ($valCasa / ($anoPag * anoMeses)) . '.');
    }
    else
    {
        echo ('Empréstimo foi negado!'. "\n");
        echo ('O valor da prestação excede '. valor . '% do seu salário de R$'. $salario . '.');
    }
}

function ex34()
{
    define("abaixo", 18.5);
    define("pesoId", 25);
    define("sobrepeso", 30);
    define("obesidade", 40);

    $alt = readline("Qual sua altura? ");
    $peso = readline("Quanto você pesa? ");

    if(($peso / ($alt * $alt)) < abaixo)
    {
        echo ('Seu IMC é de '. ($peso / ($alt * $alt)) . ' e você está cloassificada como ABAIXO DO PESO!');
    }
    elseif(($peso / ($alt * $alt)) < 25)
    {
        echo ('Seu IMC é de '. ($peso / ($alt * $alt)) . ' e você está cloassificada como PESO IDEAL!');
    }
    elseif(($peso / ($alt * $alt)) < 30)
    {
        echo ('Seu IMC é de '. ($peso / ($alt * $alt)) . ' e você está cloassificada como SOBREPESO, tome cuidado!');
    }
    elseif(($peso / ($alt * $alt)) < 40)
    {
        echo ('Seu IMC é de '. ($peso / ($alt * $alt)) . ' e você está cloassificada como OBESIDADE, Vá se cuidar agora!'); 
    }
    else
    {
         echo ('Seu IMC é de '. ($peso / ($alt * $alt)) . ' e você está cloassificada como OBESIDADE MÓRBIDA, você precisa de ajuda urgentemente!');
    }
}

function ex35()
{
    define("carro1", "popular");
    define("carro2", "luxo");

    $carroTipo = readline("Qual tipo de carro você alugou? ");
    $diasPer = readline("Quantos dias você alugou o carro? ");
    $km = readline("Quantos Km foram percorridos? ");

    if($carroTipo == carro1)
    {
        if($km <= 100)
        {
            echo ('Você irá pagar no aluguel R$'. (($km * 0.20) + (90 * $diasPer)) . '.');
        }
        else
        {
            echo ('Você irá pagar no aluguel R$'. (($km * 0.10) + (90 * $diasPer)) . '.');
        }
    }
    else
    {
        if($km <= 200)
        {
            echo ('Você irá pagar no aluguel R$'. (($km * 0.30)+ (150 * $diasPer)) . '.');
        }
        else
        {
            echo ('Você irá pagar no aluguel R$'. (($km * 0.25)+ (150 * $diasPer)) . '.');
        }
    }
}

function ex36()
{
    define("fatura", 0.05);

    $horasMes = readline("Quantas horas de atividade física você tem? ");

    if($horasMes <= 10)
    {
        echo('Você adiquiriu '. (2 * $horasMes) . ' pontos e conseguiu arrecadar R$'. ((2 * $horasMes)*fatura) . ' com '. $horasMes . ' horas.');
    }
    elseif($horasMes <= 20)
    {
        echo('Você adiquiriu '. (5 * $horasMes) . ' pontos e conseguiu arrecadar R$'. ((2 * $horasMes)*fatura) . ' com '. $horasMes . ' horas.');
    }
    else
    {
        echo ('Você adiquiriu '. (10 * $horasMes) . ' pontos e conseguiu arrecadar R$'. ((2 * $horasMes)*fatura) . ' com '. $horasMes . ' horas.');
    }
}

function ex37()
{
    define("genero1", "feminino");
    define("genero2", "masculino");

    $genero = readline("Qual seu gênero? ");

    if($genero == genero1)
    {
        if($km <= 100)
        {
            echo ('Você irá pagar no aluguel R$'. (($km * 0.20) + (90 * $diasPer)) . '.');
        }
        else
        {
            echo ('Você irá pagar no aluguel R$'. (($km * 0.10) + (90 * $diasPer)) . '.');
        }
    }
    else
    {
        if($km <= 200)
        {
            echo ('Você irá pagar no aluguel R$'. (($km * 0.30)+ (150 * $diasPer)) . '.');
        }
        else
        {
            echo ('Você irá pagar no aluguel R$'. (($km * 0.25)+ (150 * $diasPer)) . '.');
        }
    }
}











