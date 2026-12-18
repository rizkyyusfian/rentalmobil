<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

final class RentalPassword
{
    public static function fields(Request $request, bool $optional = false): array
    {
        if ($optional && !$request->filled('password')) {
            return [];
        }

        $input = $request->validate(['password' => ['required', 'string', 'min:8']]);
        // Bcrypt accepts at most 72 bytes, including multibyte characters.
        abort_if(strlen($input['password']) > 72, 422);

        return ['password' => Hash::make($input['password'])];
    }

    public static function matches(mixed $password, ?string $hash): bool
    {
        // Legacy plaintext accounts must reset before access.
        return is_string($password) && strlen($password) <= 72
            && $hash !== null && Hash::info($hash)['algoName'] === 'bcrypt'
            && Hash::check($password, $hash);
    }
}
