<?php

namespace App\Http\Controllers\API\V1\Auth;

use App\Http\Controllers\Controller;
use App\Mail\PasswordResetMail;
use App\Models\PasswordReset;
use App\Models\User;
use App\Traits\UtilsTrait;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class ForgotPasswordController extends Controller
{
    use UtilsTrait;

    private int $TOKEN_EXPIRATION_MINUTES = 15;

    /**
     * Send Password Reset Token Email
     */
    public function send_password_reset_email(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $email = $request->email;

        // Check Email Have An Account If Not Return Error
        $is_email_in_db = User::where('email', '=', $email)->first();
        if (! $is_email_in_db) {
            throw ValidationException::withMessages([
                'email' => 'Email address not found in our records.',
            ]);
        }

        $generated_token = $this->generateStringToken(16);

        /**
         * If Email Already In Database Table Update Code Else Create New One
         */
        $token = PasswordReset::where('email', '=', $email)
            ->first();

        if ($token) {
            $token->token = $generated_token;
            $token->created_at = Carbon::now();
            $token->save();
        } else {
            PasswordReset::create([
                'email' => $email,
                'token' => $generated_token,
                'created_at' => Carbon::now(),
            ]);
        }

        try {
            Mail::to($email)->send(new PasswordResetMail($generated_token));

            return response()->json(['message' => 'Success', 'error' => false], 200);
        } catch (Exception $error) {
            if (config('app.debug')) {
                return response()->json(['message' => $error->getMessage(), 'error' => true], 500);
            }

            PasswordReset::where('email', '=', $email)->delete();

            return response()->json(['message' => 'Failed to send email', 'error' => true], 500);
        }
    }

    /**
     * Verify Token That User Enters
     */
    public function verify_reset_token(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'token' => 'required',
        ]);

        $passwordResetRecord = PasswordReset::where('email', '=', $request->email)
            ->first();

        $this->validate_reset_token($passwordResetRecord, $request->string('token')->value());

        return response()->json([
            'message' => 'success',
            'error' => false,
        ], 200);
    }

    /**
     * Reset the user's password
     */
    public function reset_password(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'token' => 'required',
            'password' => 'required|min:8|max:20',
        ]);

        $userEmail = $request->email;
        $passwordResetRecord = PasswordReset::where('email', '=', $userEmail)->first();

        $this->validate_reset_token($passwordResetRecord, $request->string('token')->value());

        // If all validation passes, reset the password
        $user = User::where('email', '=', $userEmail)->first();
        $user->password = Hash::make($request->password);
        $user->save();

        $passwordResetRecord->delete();

        return response()->json([
            'message' => 'Your password has been successfully reset.',
            'error' => false,
        ], 200);
    }

    /**
     * Validate the password reset token
     *
     * @phpstan-assert PasswordReset $passwordResetRecord
     *
     * @throws ValidationException
     */
    private function validate_reset_token(?PasswordReset $passwordResetRecord, string $providedToken): void
    {
        $currentTime = Carbon::now();

        if (! $passwordResetRecord || ! $passwordResetRecord->created_at) {
            throw ValidationException::withMessages([
                'token' => 'Invalid token. Please request a new token.',
            ]);
        }

        $tokenCreationTime = Carbon::parse($passwordResetRecord->created_at);
        $tokenExpirationTime = $tokenCreationTime->addMinutes($this->TOKEN_EXPIRATION_MINUTES);

        if ($currentTime->isAfter($tokenExpirationTime)) {
            throw ValidationException::withMessages([
                'token' => 'The reset token has expired. Please request a new token.',
            ]);
        }

        // If Token Does Not Match
        if ($providedToken !== $passwordResetRecord->token) {
            throw ValidationException::withMessages([
                'token' => 'Invalid reset token',
            ]);
        }
    }
}
