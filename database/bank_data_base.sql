CREATE TABLE IF NOT EXISTS clients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone_number VARCHAR(15),
    CNI VARCHAR(20) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS accounts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT,
    account_type ENUM('Courant', 'Epargne') NOT NULL,
    solde DECIMAL(15, 2) DEFAULT 0.00,
    debit_limit DECIMAL(15, 2) DEFAULT NULL,
    taux_interet DECIMAL(5, 2) DEFAULT NULL,
    FOREIGN KEY (client_id) REFERENCES clients(id),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    account_id INT,
    transaction_type ENUM('Deposit', 'Withdrawal') NOT NULL,
    amount DECIMAL(15, 2) NOT NULL,
    FOREIGN KEY (account_id) REFERENCES accounts(id),
    transaction_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

--@block
SELECT * FROM clients;
SELECT * FROM accounts;
SELECT * FROM transactions;

--@block
DROP TABLE IF EXISTS transactions;
DROP TABLE IF EXISTS accounts;
DROP TABLE IF EXISTS clients;
