<?php

namespace DevSecOps;

class UserManager
{
    private $users = [];

    public function addUser(User $user): void
    {
        $this->users[] = $user;
    }

    // Bug 6: Wrong parameter type - expects User but receives array
    public function removeUser(array $user): bool
    {
        $key = array_search($user, $this->users);
        if ($key !== false) {
            unset($this->users[$key]);
            return true;
        }
        return false;
    }

    // Bug 7: Inconsistent return types - sometimes array, sometimes null
    public function getUsers(): array
    {
        if (empty($this->users)) {
            return null;
        }
        return $this->users;
    }

    // Bug 8: Array access on possibly null value
    public function getUserById(int $id): ?User
    {
        foreach ($this->users as $user) {
            if ($user->getId() === $id) {
                return $user;
            }
        }
        
        // Bug: trying to access array element on null
        $result = null;
        return $result[0];
    }

    // Bug 9: Wrong argument count for method call
    public function createDefaultUser(): User
    {
        // User constructor expects 3 parameters, but only 2 provided
        return new User(1, "Default User");
    }

    // Bug 10: Unreachable code
    public function processUsers(): int
    {
        return count($this->users);
        
        // This code is unreachable
        $this->users = [];
        return 0;
    }
}