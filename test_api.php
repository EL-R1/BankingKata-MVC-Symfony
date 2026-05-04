<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Entity\CurrentAccount;
use App\Entity\SavingsAccount;
use App\Repository\BankAccountRepository;
use App\Repository\OperationRepository;
use App\Service\BankAccountService;

$accountRepo = new BankAccountRepository();
$operationRepo = new OperationRepository();
$service = new BankAccountService($accountRepo, $operationRepo);

echo "=== Test API via Service Layer ===\n\n";

// 1. Créer des comptes
echo "1. Création des comptes:\n";
$acc1 = $service->createCurrentAccount('ACC001', 100);
$acc2 = $service->createSavingsAccount('ACC002', 22950);
echo "   - Compte courant ACC001 créé (découvert: 100€)\n";
echo "   - Livret ACC002 créé (plafond: 22950€)\n\n";

// 2. Dépôts
echo "2. Dépôts:\n";
$service->deposit('ACC001', 1000);
$service->deposit('ACC002', 20000);
echo "   - Dépôt 1000€ sur ACC001\n";
echo "   - Dépôt 20000€ sur ACC002\n\n";

// 3. Retraits
echo "3. Retraits:\n";
$service->withdraw('ACC001', 500);
echo "   - Retrait 500€ sur ACC001 (solde: " . $acc1->getBalance() . "€)\n";

// Test découvert
$service->withdraw('ACC001', 400);
echo "   - Retrait 400€ sur ACC001 avec découvert (solde: " . $acc1->getBalance() . "€)\n";

// Test livret
$service->withdraw('ACC002', 5000);
echo "   - Retrait 5000€ sur ACC002 (solde: " . $acc2->getBalance() . "€)\n\n";

// 4. Relevés
echo "4. Relevés mensuels:\n";
$statement1 = $service->getStatement('ACC001');
echo "   - ACC001 (Current Account):\n";
echo "     Solde: " . $statement1->balance . "€\n";
echo "     Opérations: " . count($statement1->operations) . "\n";
foreach ($statement1->operations as $op) {
    echo "     * " . $op->type . ": " . $op->amount . "€ le " . $op->date . "\n";
}

echo "\n";
$statement2 = $service->getStatement('ACC002');
echo "   - ACC002 (Savings Account):\n";
echo "     Solde: " . $statement2->balance . "€\n";
echo "     Opérations: " . count($statement2->operations) . "\n";
foreach ($statement2->operations as $op) {
    echo "     * " . $op->type . ": " . $op->amount . "€ le " . $op->date . "\n";
}

echo "\n=== Tests terminés avec succès ===\n";
