<?php

namespace App\Libraries;

class AcademicIndexValidator
{

    public function normalize(?string $value): ?string
    {
        $value = trim((string) $value);

        if ($value === '' || $value === '-') {
            return null;
        }

        return $value;
    }

    public function isValidGoogleScholarId(?string $id): bool
    {
        if ($id === null) {
            return false;
        }

        return (bool) preg_match('/^[A-Za-z0-9_-]{12}$/', $id);
    }

    public function isValidIndexCopernicusId(?string $id): bool
    {
        if ($id === null) {
            return false;
        }

        return ctype_digit($id) && strlen($id) >= 4 && strlen($id) <= 8;
    }

    public function isValidIndexScimagoId(?string $id): bool
    {
        if ($id === null) {
            return false;
        }

        return ctype_digit($id) && strlen($id) >= 4 && strlen($id) <= 8;
    }
}
