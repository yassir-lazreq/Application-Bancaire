<?php

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/vendor/autoload.php';

use App\Classes\Client;
use App\Classes\Account;
use App\Classes\User;
use App\Classes\AccountCourant;
use App\Classes\AccountEpargne;

$dbInstance = Database::getInstance()->getConnection();
if ($dbInstance === null) {
    die("Database connection failed.");
}

$clientRepo = new ClientRepo($dbInstance);


$client = new Client(
    null,
    "John Doe",
    "john.doe@example.com",
    "1234567890",
    "CNI123456"
);

$clientRepo->addNewClient($client);

