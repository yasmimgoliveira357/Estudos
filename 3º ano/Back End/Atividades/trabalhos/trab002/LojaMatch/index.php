<?php

require __DIR__ . '/src/Model/CategoriaEletronico.php';
require __DIR__ . '/src/Model/Produto.php';
require __DIR__ . '/src/Model/Geladeira.php';
require __DIR__ . '/src/Model/Smartphone.php';
require __DIR__ . '/src/Services/CalculadoraDeFrete.php';

$eletrolux = new Geladeira
(
    'Eletrolux',
    2000,
    CategoriaEletronico:: Eletrodomestico,
    12
);

$samsung = new Smartphone
(
  'Samsung',
    2300,
    categoriaEletronico:: Telefonia,
    2
);

$carrinho = new CalculadoraDeFrete;

$carrinho->incluirNoCalculo($eletrolux);
$carrinho->incluirNoCalculo($samsung);

echo "Total de frete a pagar pelos produtos no carrinho: R$ " . $carrinho->getTotal();