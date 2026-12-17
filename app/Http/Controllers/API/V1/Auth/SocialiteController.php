<?php

namespace App\Http\Controllers\API\V1\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserProfile;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Crypt;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\GoogleProvider;
use Laravel\Socialite\Two\User as GoogleUser;

class SocialiteController extends Controller
{
    protected int $COOKIE_EXPIRE_TIME = 1 * (60 * 24 * 7);

    /** @var non-empty-string */
    protected string $AUTH_COOKIE_NAME = 'mywallet_token';

    public function authenticate(Request $request): JsonResponse
    {
        $request->validate([
            'token' => 'required|string',
        ]);

        try {
            /** @var GoogleProvider $google */
            $google = Socialite::driver('google');

            $googleUser = $google->userFromToken($request->token);
            $user = $this->FindOrCreate($googleUser);

            $token = $user->createToken('authToken')->plainTextToken;
            $encToken = Crypt::encryptString($token);
            $response = [
                'user' => $user,
                'token' => $encToken,
            ];

            $cookie = Cookie::make($this->AUTH_COOKIE_NAME, $encToken, $this->COOKIE_EXPIRE_TIME);

            return response()->json($response, 201)->withCookie($cookie);
        } catch (Exception $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 401);
        }
    }

    private function FindOrCreate(GoogleUser $oauthUser): User
    {
        $userInDB = User::where('email', $oauthUser->email)
            ->with('profile')
            ->first();

        // If user not found, create new user
        if (! $userInDB) {
            $newUser = User::create([
                'name' => $oauthUser->name,
                'email' => $oauthUser->email,
            ]);

            UserProfile::create([
                'user_id' => $newUser->id,
                'avatar' => $oauthUser->avatar,
            ]);

            $newUser->markEmailAsVerified();
            $newUser = $newUser->load('profile');

            return $newUser;
        }

        return $userInDB;
    }
}
