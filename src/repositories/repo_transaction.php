<?php

require_once __DIR__ . '/../config/database.php';
use App\Classes\Transaction;

class TransactionRepo
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function deposit(Transaction $transaction): bool
    {
        $amount = $transaction->getAmount();
        if ($amount <= 0) {
            return false;
        }

        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("SELECT id, type, sold, taux_interet FROM accounts WHERE id = :account_id FOR UPDATE");
            $stmt->execute([':account_id' => $transaction->getAccountId()]);
            $accountData = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($accountData === false) {
                $this->db->rollBack();
                return false;
            }

            $insertDeposit = $this->db->prepare("INSERT INTO transactions (account_id, amount, transaction_type)
                VALUES (:account_id, :amount, :transaction_type)");
            $insertDeposit->execute([
                ':account_id' => $transaction->getAccountId(),
                ':amount' => $amount,
                ':transaction_type' => 'deposit',
            ]);

            if ($accountData['type'] === 'courant' && $amount > 1) {
                $updateSold = $this->db->prepare("UPDATE accounts SET sold = sold + :amount - 1 WHERE id = :account_id");
                $updateSold->execute([
                    ':amount' => $amount,
                    ':account_id' => $transaction->getAccountId(),
                ]);
            } elseif ($accountData['type'] === 'epargne') {
                $updateSold = $this->db->prepare("UPDATE accounts SET sold = (sold + :amount)*(1 + $accountData[taux_interet]) WHERE id = :account_id");
                $updateSold->execute([
                    ':amount' => $amount,
                    ':account_id' => $transaction->getAccountId(),
                ]);
            } else {
                $this->db->rollBack();
                return false;
            }
            $this->db->commit();
            return true;
        } catch (\Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function withdraw(Transaction $transaction): bool
    {
        $amount = $transaction->getAmount();
        if ($amount <= 0) {
            return false;
        }

        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("SELECT id, type, sold, debit_limit FROM accounts WHERE id = :account_id FOR UPDATE");
            $stmt->execute([':account_id' => $transaction->getAccountId()]);
            $accountData = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($accountData === false) {
                $this->db->rollBack();
                return false;
            }

            if ($accountData['type'] === 'courant') {
                $newSold = $accountData['sold'] - $amount;
                if ($newSold < $accountData['debit_limit']) {
                    $this->db->rollBack();
                    return false;
                }
            } elseif ($accountData['type'] === 'epargne') {
                if ($amount > $accountData['sold']) {
                    $this->db->rollBack();
                    return false;
                }
            } else {
                $this->db->rollBack();
                return false;
            }

            $insertWithdraw = $this->db->prepare("INSERT INTO transactions (account_id, amount, transaction_type)
                VALUES (:account_id, :amount, :transaction_type)");
            $insertWithdraw->execute([
                ':account_id' => $transaction->getAccountId(),
                ':amount' => $amount,
                ':transaction_type' => 'withdraw',
            ]);

            $updateSold = $this->db->prepare("UPDATE accounts SET sold = sold - :amount WHERE id = :account_id");
            $updateSold->execute([
                ':amount' => $amount,
                ':account_id' => $transaction->getAccountId(),
            ]);

            $this->db->commit();
            return true;
        } catch (\Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function showHistory(int $accountId): array|bool
    {
        try {
            $accountData = $this->db->prepare("SELECT id FROM accounts WHERE id = :account_id");
            $accountData->execute([':account_id' => $accountId]);
            if ($accountData->fetch(PDO::FETCH_ASSOC) === false) {
                return false;
            }

            $stmt = $this->db->prepare("SELECT id, account_id, amount, transaction_type, date FROM transactions WHERE account_id = :account_id ORDER BY date DESC");
            $stmt->execute([':account_id' => $accountId]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return false;
        }
    }
}