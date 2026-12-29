<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Hash;

/**
 * Checks that the submitted value matches the signed in user's password.
 */
class CurrentPassword implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $user = auth()->user();

        if (! $user || ! Hash::check((string) $value, $user->password)) {
            $fail('The current password is incorrect.');
        }
    }
}
