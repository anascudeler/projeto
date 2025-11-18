<?php

require_once 'Titular.php';
require_once 'Conta.php';
require_once 'ContaCorrente.php';
require_once 'ContaPoupanca.php';

echo "<pre>";

// Criando titulares
$titular1 = new Titular("João da Silva", "123.456.789-00");
$titular2 = new Titular("Maria Oliveira", "987.654.321-00");

// Criando contas
$contaCorrente = new ContaCorrente(1, $titular1);
$contaPoupanca = new ContaPoupanca(2, $titular2);

// Depósitos
$contaCorrente->Depositar(1000);
$contaPoupanca->Depositar(1500);

// Saques
$contaCorrente->Sacar(200);
$contaPoupanca->Sacar(300);

// Transferência entre contas
$contaCorrente->Transferir($contaPoupanca, 100);

echo "=== Situação das Contas ===\n";
echo $contaCorrente . "\n";
echo $contaPoupanca . "\n";

echo "</pre>";
