<?php

class Geladeira extends Produto
{
    public function __construct(
        string $nome,
        int $precoBase, 
        CategoriaEletronico $categoriaEletronico,
        public readonly int $qtdMesesGarantia)
    {
        parent::__construct($nome, $precoBase, $categoriaEletronico);
    }

    public function calcularTaxaEnvio(): float
    {
         return $this->qtdMesesGarantia*50;
    }
}