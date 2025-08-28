<?php

namespace DevSecOps;

class App
{
    public function run(): void
    {
        $userManager = new UserManager();
        $calculator = new Calculator();

        // Bug 17: Passing wrong types to methods
        $user = new User("invalid_id", 123, true);  // Wrong types for constructor

        // Bug 18: Calling static method as instance method
        $result = $calculator->staticMethod();

        // Bug 19: Method call on potentially null object
        $nullUser = $this->getUserOrNull();
        echo $nullUser->getName();  // $nullUser might be null

        // Bug 20: Array access on non-array
        $number = 42;
        echo $number[0];  // Trying to access int as array
    }

    // Bug 21: Missing return type declaration but returns value
    public function getUserOrNull()
    {
        if (rand(0, 1)) {
            return new User(1, "Test", "test@example.com");
        }
        return null;
    }

    // Bug 22: Infinite recursion
    public function recursiveFunction(): int
    {
        return $this->recursiveFunction() + 1;
    }

    // Bug 23: Using undefined constant
    public function getConstant(): string
    {
        return UNDEFINED_CONSTANT;
    }
}