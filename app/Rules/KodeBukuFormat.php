<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class KodeBukuFormat implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!preg_match('/^BK-[A-Z]{2,4}-\d{3}$/', $value)) {
            $fail('Format kode buku harus: BK-XXX-000 (contoh: BK-PROG-001)');
        }
    }

    /**
     * Determine if the validation rule passes.
     * (Untuk kompatibilitas dengan cara pemanggilan lama)
     */
    public function passes($attribute, $value): bool
    {
        return (bool) preg_match('/^BK-[A-Z]{2,4}-\d{3}$/', $value);
    }

    /**
     * Get the validation error message.
     */
    public function message(): string
    {
        return 'Format kode buku harus: BK-XXX-000 (contoh: BK-PROG-001)';
    }
}
