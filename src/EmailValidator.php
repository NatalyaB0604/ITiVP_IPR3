<?php
declare(strict_types=1);

namespace App;

class EmailValidator
{
    public function validate(string $email): bool
    {
        $email = trim($email);

        if ($email === '') {
            return false;
        }

        if (strlen($email) > 254) {
            return false;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        $parts = explode('@', $email);
        if (count($parts) !== 2) {
            return false;
        }
        [$local, $domain] = $parts;

        if (strlen($local) > 64 || strlen($local) === 0) {
            return false;
        }

        if ($local[0] === '.' || substr($local, -1) === '.' || $domain[0] === '.' || substr($domain, -1) === '.') {
            return false;
        }

        if (strpos($local, '..') !== false || strpos($domain, '..') !== false) {
            return false;
        }

        $labels = explode('.', $domain);
        foreach ($labels as $label) {
            if ($label === '') {
                return false;
            }
            if (strlen($label) > 63) {
                return false;
            }
        }

        return true;
    }
}
