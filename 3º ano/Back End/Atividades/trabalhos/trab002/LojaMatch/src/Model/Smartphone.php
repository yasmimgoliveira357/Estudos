<?php

class Smartphone extends Produto
{
    public function __construct(
        string $nome,
        int $precoBase, 
        CategoriaEletronico $categoriaEletronico, 
        public readonly int $qtdAcessorio)
    {
        parent::__construct($nome, $precoBase, $categoriaEletronico);
    }

    public function calcularTaxaEnvio(): float
    {
         return $this->qtdAcessorio*15;
    }
}