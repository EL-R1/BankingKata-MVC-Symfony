<?php

namespace App\Controller;

use App\DTO\CreateCurrentAccountRequest;
use App\DTO\CreateSavingsAccountRequest;
use App\DTO\TransactionRequest;
use App\Service\BankAccountService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api')]
class BankAccountController extends AbstractController
{
    private BankAccountService $bankAccountService;
    private SerializerInterface $serializer;
    private ValidatorInterface $validator;

    public function __construct(BankAccountService $bankAccountService, SerializerInterface $serializer, ValidatorInterface $validator)
    {
        $this->bankAccountService = $bankAccountService;
        $this->serializer = $serializer;
        $this->validator = $validator;
    }

    #[Route('/accounts/current', methods: ['POST'])]
    public function createCurrentAccount(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $dto = new CreateCurrentAccountRequest();
        $dto->accountNumber = $data['accountNumber'] ?? '';
        $dto->overdraftLimit = $data['overdraftLimit'] ?? 0.0;

        $errors = $this->validator->validate($dto);
        if (count($errors) > 0) {
            return $this->json(['errors' => (string) $errors], Response::HTTP_BAD_REQUEST);
        }

        try {
            $account = $this->bankAccountService->createCurrentAccount($dto->accountNumber, $dto->overdraftLimit);
            return $this->json($account, Response::HTTP_CREATED);
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
    }

    #[Route('/accounts/savings', methods: ['POST'])]
    public function createSavingsAccount(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $dto = new CreateSavingsAccountRequest();
        $dto->accountNumber = $data['accountNumber'] ?? '';
        $dto->depositCap = $data['depositCap'] ?? 0.0;

        $errors = $this->validator->validate($dto);
        if (count($errors) > 0) {
            return $this->json(['errors' => (string) $errors], Response::HTTP_BAD_REQUEST);
        }

        try {
            $account = $this->bankAccountService->createSavingsAccount($dto->accountNumber, $dto->depositCap);
            return $this->json($account, Response::HTTP_CREATED);
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
    }

    #[Route('/accounts/{accountNumber}/deposit', methods: ['POST'])]
    public function deposit(string $accountNumber, Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $dto = new TransactionRequest();
        $dto->amount = $data['amount'] ?? 0.0;

        try {
            $this->bankAccountService->deposit($accountNumber, $dto->amount);
            return $this->json(['message' => 'Deposit successful'], Response::HTTP_OK);
        } catch (\DomainException $e) {
            return $this->json(['error' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        } catch (\InvalidArgumentException $e) {
            return $this->json(['error' => $e->getMessage()], Response::HTTP_NOT_FOUND);
        }
    }

    #[Route('/accounts/{accountNumber}/withdraw', methods: ['POST'])]
    public function withdraw(string $accountNumber, Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $dto = new TransactionRequest();
        $dto->amount = $data['amount'] ?? 0.0;

        try {
            $this->bankAccountService->withdraw($accountNumber, $dto->amount);
            return $this->json(['message' => 'Withdrawal successful'], Response::HTTP_OK);
        } catch (\DomainException $e) {
            return $this->json(['error' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        } catch (\InvalidArgumentException $e) {
            return $this->json(['error' => $e->getMessage()], Response::HTTP_NOT_FOUND);
        }
    }

    #[Route('/accounts/{accountNumber}/statement', methods: ['GET'])]
    public function getStatement(string $accountNumber): JsonResponse
    {
        try {
            $statement = $this->bankAccountService->getStatement($accountNumber);
            return $this->json($statement, Response::HTTP_OK);
        } catch (\InvalidArgumentException $e) {
            return $this->json(['error' => $e->getMessage()], Response::HTTP_NOT_FOUND);
        }
    }
}
