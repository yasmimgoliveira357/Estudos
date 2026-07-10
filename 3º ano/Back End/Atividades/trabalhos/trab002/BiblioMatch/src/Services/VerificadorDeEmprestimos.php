<?php

class VerificadorDeEmprestimos
{
    private int $tempoEmporestimo = 0;

    public function incluirTempo(MaterialDidatico $materialDidatico)
    {
        $this->tempoEmporestimo += $materialDidatico->calcularDiasEmprestimo();
    }

    public function calcular()
    {

    }
}