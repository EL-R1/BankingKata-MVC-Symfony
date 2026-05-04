<?php

namespace App\Command;

use App\Entity\CurrentAccount;
use App\Entity\SavingsAccount;
use App\Repository\BankAccountRepository;
use App\Repository\OperationRepository;
use App\Service\BankAccountService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'app:test-bank', description: 'Test banking features')]
class TestBankCommand extends Command
{
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $accountRepo = new BankAccountRepository();
        $operationRepo = new OperationRepository();
        $service = new BankAccountService($accountRepo, $operationRepo);

        $output->writeln('=== Test Banking Features ===');

        // Feature 1: Compte bancaire de base
        $output->writeln("\n--- Feature 1: Basic Account ---");
        $account = $service->createCurrentAccount('ACC001');
        $service->deposit('ACC001', 1000);
        $output->writeln('Deposit 1000: Balance = ' . $account->getBalance());

        try {
            $service->withdraw('ACC001', 500);
            $output->writeln('Withdraw 500: Balance = ' . $account->getBalance());
        } catch (\Exception $e) {
            $output->writeln('Error: ' . $e->getMessage());
        }

        try {
            $service->withdraw('ACC001', 600);
            $output->writeln('ERROR: Should not allow withdrawal');
        } catch (\DomainException $e) {
            $output->writeln('Correctly blocked withdrawal > balance: ' . $e->getMessage());
        }

        // Feature 2: Découvert
        $output->writeln("\n--- Feature 2: Overdraft ---");
        $account2 = $service->createCurrentAccount('ACC002', 200);
        $service->deposit('ACC002', 100);
        $output->writeln('Account ACC002: Balance = ' . $account2->getBalance() . ', Overdraft = ' . $account2->getOverdraftLimit());

        $service->withdraw('ACC002', 250);
        $output->writeln('Withdraw 250 (with overdraft): Balance = ' . $account2->getBalance());

        try {
            $service->withdraw('ACC002', 100);
            $output->writeln('ERROR: Should not allow withdrawal beyond overdraft');
        } catch (\DomainException $e) {
            $output->writeln('Correctly blocked withdrawal beyond overdraft: ' . $e->getMessage());
        }

        // Feature 3: Livret
        $output->writeln("\n--- Feature 3: Savings Account ---");
        $account3 = $service->createSavingsAccount('ACC003', 22950);
        $service->deposit('ACC003', 20000);
        $output->writeln('Savings: Deposit 20000, Balance = ' . $account3->getBalance());

        try {
            $service->deposit('ACC003', 5000);
            $output->writeln('ERROR: Should not allow deposit > cap');
        } catch (\DomainException $e) {
            $output->writeln('Correctly blocked deposit > cap: ' . $e->getMessage());
        }

        try {
            $service->withdraw('ACC003', 100);
            $output->writeln('Withdraw 100: Balance = ' . $account3->getBalance());
        } catch (\Exception $e) {
            $output->writeln('Error: ' . $e->getMessage());
        }

        // Feature 4: Relevé
        $output->writeln("\n--- Feature 4: Statement ---");
        $statement = $service->getStatement('ACC001');
        $output->writeln('Account Type: ' . $statement->accountType);
        $output->writeln('Balance: ' . $statement->balance);
        $output->writeln('Operations: ' . count($statement->operations));

        $output->writeln("\n=== All tests completed ===");
        return Command::SUCCESS;
    }
}
