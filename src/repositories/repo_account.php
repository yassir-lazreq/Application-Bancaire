<?php

require_once __DIR__ . '/../config/database.php';

use App\Classes\Account;
use App\Classes\AccountCourant;
use App\Classes\AccountEpargne;
class AccountRepo
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function addNewAccount(Account $account): bool
    {
        try {
            $sql = "INSERT INTO accounts (client_id, sold, type, debit_limit, taux_interet)
                VALUES (:client_id, :sold, :type, :debit_limit, :taux_interet)";

            $stmt = $this->db->prepare($sql);

            return $stmt->execute([
                ':client_id' => $account->getClientId(),
                ':sold' => $account->getSold(),
                ':type' => $account->getType(),
                ':debit_limit' => $account instanceof AccountCourant ? $account->getDebitLimit() : null,
                ':taux_interet' => $account instanceof AccountEpargne ? $account->getTauxInteret() : null,
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function accountsList(): array
    {
        $stmt = $this->db->query("SELECT id, client_id, sold, type, debit_limit FROM accounts  ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function specificClientAccounts(int $clientId): array|bool
    {
        try {
        $stmt = $this->db->prepare("SELECT id, client_id, sold, type, debit_limit FROM accounts WHERE client_id = :client_id ORDER BY id DESC");
        $stmt->execute([':client_id' => $clientId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function deleteAccount(int $accountId): bool
    {
        try {
        $stmt = $this->db->prepare("SELECT sold FROM accounts WHERE id = :account_id");
        $stmt->execute([':account_id' => $accountId]);
        $sold = $stmt->fetchColumn();

        if ($sold === false || (float)$sold != 0.0) {
            return false;
        }

        $stmt = $this->db->prepare("DELETE FROM accounts WHERE id = :id");
        return $stmt->execute([':id' => $accountId]);
        } catch (PDOException $e) {
            return false;
        }
    }
}