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
use OpenApi\Annotations as OA;

/**
 * @OA\Info(
 *     title="BankingKata API",
 *     version="1.0.0",
 *     description="API RESTful pour la gestion de comptes bancaires (Symfony MVC)"
 * )
 */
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

    /**
     * @OA\Post(
     *     path="/api/accounts/current",
     *     summary="Créer un compte courant",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/CreateCurrentAccountRequest")
     *     ),
     *     @OA\Response(response=201, description="Compte créé avec succès"),
     *     @OA\Response(response=400, description="Erreur de validation")
     * )
     */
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

    /**
     * @OA\Post(
     *     path="/api/accounts/savings",
     *     summary="Créer un livret d'épargne",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/CreateSavingsAccountRequest")
     *     ),
     *     @OA\Response(response=201, description="Livret créé avec succès"),
     *     @OA\Response(response=400, description="Erreur de validation")
     * )
     */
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

    /**
     * @OA\Post(
     *     path="/api/accounts/{accountNumber}/deposit",
     *     summary="Effectuer un dépôt sur un compte",
     *     @OA\Parameter(
     *         name="accountNumber",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/TransactionRequest")
     *     ),
     *     @OA\Response(response=200, description="Dépôt effectué avec succès"),
     *     @OA\Response(response=400, description="Erreur de validation"),
     *     @OA\Response(response=404, description="Compte non trouvé")
     * )
     */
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

    /**
     * @OA\Post(
     *     path="/api/accounts/{accountNumber}/withdraw",
     *     summary="Effectuer un retrait sur un compte",
     *     @OA\Parameter(
     *         name="accountNumber",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/TransactionRequest")
     *     ),
     *     @OA\Response(response=200, description="Retrait effectué avec succès"),
     *     @OA\Response(response=400, description="Fonds insuffisants ou erreur de validation"),
     *     @OA\Response(response=404, description="Compte non trouvé")
     * )
     */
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

    /**
     * @OA\Get(
     *     path="/api/accounts/{accountNumber}/statement",
     *     summary="Obtenir le relevé mensuel d'un compte",
     *     @OA\Parameter(
     *         name="accountNumber",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Relevé du compte",
     *         @OA\JsonContent(ref="#/components/schemas/StatementDTO")
     *     ),
     *     @OA\Response(response=404, description="Compte non trouvé")
     * )
     */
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
