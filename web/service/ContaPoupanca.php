<?php

require_once 'Conta.php';
require_once 'Titular.php';

class ContaPoupanca extends Conta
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

        $this->saldo += $valor;
    }

    public function Sacar(float $valor): void
    {
        if ($valor <= 0) {
            throw new Exception("O valor do saque deve ser positivo.");
        }

        // Taxa de 0,5% → 1.005
        $valorComTaxa = $valor * 1.005;

        if ($valorComTaxa > $this->saldo) {
            throw new Exception("Saldo insuficiente para o saque.");
        }

        $this->saldo -= $valorComTaxa;
    }

    public function __toString(): string
    {
        return "Conta Poupança - " . parent::__toString();
    }
}
