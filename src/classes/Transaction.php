<?php

namespace App\Classes;

class Transaction
{
    private $transactionId;
    private $accountId;
    private $amount;
    private $transactionType;
    private $date;

    public function __construct($transactionId, $accountId, $amount, $transactionType, $date)
    {
        $this->transactionId = $transactionId;
        $this->accountId = $accountId;
        $this->amount = $amount;
        $this->transactionType = $transactionType;
        $this->date = $date;
    }

    public function getTransactionId()
    {
        return $this->transactionId;
    }

    public function getAccountId()
    {
        return $this->accountId;
    }

    public function getAmount()
    {
        return $this->amount;
    }

    public function getTransactionType()
    {
        return $this->transactionType;
    }

    public function getDate()
    {
        return $this->date;
    }
}