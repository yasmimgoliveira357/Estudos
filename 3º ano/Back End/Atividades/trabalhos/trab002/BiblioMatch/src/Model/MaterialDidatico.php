<?php

abstract class MaterialDidatico
{
    public function __construct(
        public string $titulo,
        public int $anoPublicacao,
        public EstadoConservacao $estadoConservacao
    ){}

    abstract public function calcularDiasEmprestimo():float;
}