<?php

class Filme 
{
    private array $notas;

    public function __construct(public readonly string $nome, public readonly int $anoLancamento, public readonly Genero $genero)
    {
        $notas = [];
    }

    public function avaliar(float $notas) : void 
    {
        $this->notas[] = $notas;
    }

    public function media(): float 
    {
        $somaDeNotas = array_sum ($this->notas);
        $quantidaDeNotas = count($this->notas);

        return $somaDeNotas / $quantidaDeNotas;
    }
}