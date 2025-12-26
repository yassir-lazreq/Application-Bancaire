<?php

namespace App\Classes;
abstract class Account
{
    protected int $accountId;
    protected int $clientId;
    protected float $sold;
    protected string $type;

    public function __construct(
        int $accountId,
        int $clientId,
        float $sold,
        string $type
    ) {
        $this->accountId = $accountId;
        $this->clientId = $clientId;
        $this->sold = $sold;
        $this->type = $type;
    }

    public function getAccountId(): int
    {
        return $this->accountId;
    }

    public function getClientId(): int
    {
        return $this->clientId;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getSold(): float
    {
        return $this->sold;
    }

    public function setSold(float $sold): void
    {
        $this->sold = $sold;
    }
}

class AccountCourant extends Account
{
    private float $debitLimit = -500.0;

    public function __construct(
        int $accountId,
        int $clientId,
        float $sold,
        float $debitLimit
    ) {
        parent::__construct($accountId, $clientId, $sold, 'courant');
        $this->debitLimit = $debitLimit;
    }

    public function getDebitLimit(): float
    {
        return $this->debitLimit;
    }
}

class AccountEpargne extends Account
{
    private float $taux_interet = 0.05;

    public function __construct(
        int $accountId,
        int $clientId,
        float $sold,
        float $taux_interet
    ) {
        parent::__construct($accountId, $clientId, $sold, 'epargne');
        $this->taux_interet = $taux_interet;
    }

    public function getTauxInteret(): float
    {
        return $this->taux_interet;
    }
}