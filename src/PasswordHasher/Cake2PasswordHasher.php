<?php
declare(strict_types=1);

namespace App\PasswordHasher;

use Authentication\PasswordHasher\AbstractPasswordHasher;
use Cake\Utility\Security;

/**
 * CakePHP 2 SimplePasswordHasher parity (AuthComponent::password / User::beforeSave).
 */
class Cake2PasswordHasher extends AbstractPasswordHasher
{
    public function hash($password): string
    {
        return sha1((string)Security::getSalt() . (string)$password);
    }

    public function check($password, string $hashedPassword): bool
    {
        if ($hashedPassword === '') {
            return false;
        }

        return hash_equals($hashedPassword, $this->hash((string)$password));
    }

    public function needsRehash(string $password): bool
    {
        return false;
    }
}
