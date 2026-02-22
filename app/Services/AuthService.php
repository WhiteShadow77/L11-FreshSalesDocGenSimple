<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;

class AuthService
{
    public function generateToken()
    {
        $user = User::where('email', 'auth_token_user@example.com')->first();

        $previousAccessTokensIds = PersonalAccessToken::where('tokenable_id', $user->id)->pluck('id')->toArray();
        PersonalAccessToken::destroy($previousAccessTokensIds);
        $token = $user->createToken('Bearer auth token', ['*'], null);

        return $token->plainTextToken;
    }
}