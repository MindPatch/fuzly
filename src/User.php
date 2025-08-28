<?php

namespace DevSecOps;

class User
{
    private $id;
    private $name;
    private $email;
    private $age;

    public function __construct(int $id, string $name, string $email)
    {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    // Bug 1: Wrong return type - should return int but returns string
    public function getId(): int
    {
        return (string) $this->id;
    }

    // Bug 2: Missing return statement for non-void function
    public function getAge(): int
    {
        if ($this->age !== null) {
            return $this->age;
        }
        // Missing return statement here
    }

    // Bug 3: Type mismatch - parameter expects string but might receive int
    public function setAge(string $age): void
    {
        $this->age = $age;
    }

    // Bug 4: Undefined variable usage
    public function getFullInfo(): string
    {
        return $this->name . " (" . $undefinedVar . ")";
    }

    // Bug 5: Calling undefined method
    public function processData(): array
    {
        return $this->nonExistentMethod();
    }
}