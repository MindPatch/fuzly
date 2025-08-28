<?php

namespace DevSecOps;

class Calculator
{
    // Bug 11: Division by zero without proper handling
    public function divide(float $a, float $b): float
    {
        return $a / $b;  // No check for $b === 0
    }

    // Bug 12: Wrong parameter types in method signature vs usage
    public function add(int $a, int $b): int
    {
        // But we're calling it with floats elsewhere
        return $a + $b;
    }

    // Bug 13: Accessing private property from outside class
    public function getResult(): string
    {
        $calc = new self();
        return $calc->privateResult;  // This property doesn't exist
    }

    // Bug 14: Method signature mismatch with usage
    public function multiply($x, $y)  // No type hints
    {
        return $x * $y;
    }

    // Bug 15: Trying to use array as string
    public function formatNumbers(array $numbers): string
    {
        return "Numbers: " . $numbers;  // Can't concatenate array to string
    }

    // Bug 16: Wrong comparison operator usage
    public function isEqual($a, $b): bool
    {
        return $a = $b;  // Assignment instead of comparison
    }
}