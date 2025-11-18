<?php

require_once 'Conta.php';
require_once 'Titular.php';

class ContaCorrente extends Conta
{
    public function __construct(int $numero = 0, Titular $titular = null)
    {
        if ($numero > 0) {
            $this->setId($numero);
        }

        if ($titular !== null) {
            $this->setTitular($titular);
        }

        $this->saldo = 0;
        $this->limite = 0;
    }

    public function Depositar(float $valor): void
    {
        if ($valor <= 0) {
            throw new Exception("O valor do depósito deve ser positivo.");
        }

        // Taxa de 1% → recebe 99% do valor
        $this->saldo += $valor * 0.99;
    }

    public function Sacar(float $valor): void
    {
        if ($valor <= 0) {
            throw new Exception("O valor do saque deve ser positivo.");
        }

        $valorComTaxa = $valor * 1.01; // Taxa de saque de 1%

        if ($valorComTaxa > $this->saldo) {
            throw new Exception("Saldo insuficiente para o saque.");
        }

        $this->saldo -= $valorComTaxa;
    }

    public function __toString(): string
    {
        return "Conta Corrente - " . parent::__toString();
    }
}
