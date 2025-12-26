<?php

namespace App\Classes;
class Client
{
    private ?int $clientId;
    private string $name;
    private string $email;
    private string $phoneNumber;
    private string $CNI;
    public function __construct(
        ?int $clientId,
        string $name,
        string $email,
        string $phoneNumber,
        string $CNI
    )
    {
        $this->clientId = $clientId;
        $this->name = $name;
        $this->email = $email;
        $this->phoneNumber = $phoneNumber;
        $this->CNI = $CNI;
    }

    public function getId(): ?int
    {
        return $this->clientId;
    }

    public function setId(?int $id)
    {
        $this->clientId = $id;
        return $this;
    }

    public function getName()
    {
        return $this->name;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function getPhoneNumber()
    {
        return $this->phoneNumber;
    }

    public function getCNI()
    {
        return $this->CNI;
    }
}