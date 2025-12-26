<?php

require_once __DIR__ . '/../config/database.php';
use App\Classes\Client;

class ClientRepo
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function addNewClient(Client $client): bool
    {
        
        try {
            $sql = "INSERT INTO clients (name, email, phone_number)
                    VALUES (:name, :email, :phone)";
    
            $stmt = $this->db->prepare($sql);
            $success = $stmt->execute([
                ':name' => $client->getName(),
                ':email' => $client->getEmail(),
                ':phone' => $client->getPhoneNumber(),
            ]);

            if ($success) {
                $clientId = (int) $this->db->lastInsertId();
                $client->setId($clientId);
            }

            return $success;
        } catch (PDOException $e) {
            return false;
        }
    }

    public function getClientsList(): array
    {
        $stmt = $this->db->query("SELECT id, name, email, phone_number FROM clients ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getClientById(int $id): ?array
    {
        try {
            $stmt = $this->db->prepare("SELECT id, name, email, phone_number FROM clients WHERE id = :id");
            $stmt->execute([':id' => $id]);

        } catch (PDOException $e) {
            return null;
        }
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function updateClient(Client $client): bool
    {
        // Nécessite getId() dans Client
        
        try {
            $sql = "UPDATE clients
                    SET name = :name, email = :email, phone_number = :phone
                    WHERE id = :id";
    
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':id' => $client->getId(),
                ':name' => $client->getName(),
                ':email' => $client->getEmail(),
                ':phone' => $client->getPhoneNumber(),
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function deleteClientById(int $id)
    {
        try {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM accounts WHERE client_id = :id");
            $stmt->execute([':id' => $id]);
            if ((int) $stmt->fetchColumn() > 0) {
                return false;
            }
            $stmt = $this->db->prepare("DELETE FROM clients WHERE id = :id");
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
            return false;
        }
    }
}
