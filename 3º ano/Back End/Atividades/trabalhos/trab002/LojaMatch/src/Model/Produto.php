<?php

abstract class Produto
{
    public function __construct(public string $nome, public int $precoBase, public CategoriaEletronico $categoriaEletronico){}

    abstract public function calcularTaxaEnvio():float;
}