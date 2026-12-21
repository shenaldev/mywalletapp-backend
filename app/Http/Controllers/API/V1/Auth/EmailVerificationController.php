<?php

namespace App\Http\Controllers\API\V1\Auth;

use App\Http\Controllers\Controller;
use App\Mail\EmailVerificationMail;
use App\Models\EmailVerification;
use App\Models\User;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class EmailVerificationController extends Controller
{
    /**
     * Generate a six digit verification code, matching the char(6) column.
     */
    private function generateCode(): string
    {
        return (string) random_int(100000, 999999);
    }

    /**
     * Send Verification Email Code
     */
    public function send(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'email|required|string',
        ]);

        // check is Email Already In Database (email_verification table)
        $email = $request->email;
        $isInDatabase = EmailVerification::where('email', '=', $email)->first();
        $code = $this->generateCode();

        if ($isInDatabase) {
            $isInDatabase->code = $code;
            $isInDatabase->update();
        } else {
            EmailVerification::create([
                'email' => $email,
                'code' => $code,
            ]);
        }

        try {
            Mail::to($email)->send(new EmailVerificationMail($code));

            return response()->json(['error' => false, 'isSuccess' => true], 200);
        } catch (Exception $error) {
            return response()->json(['error' => true, 'isSuccess' => false], 500);
        }
    }

    /**
     * Validate user input code with database code
     */
    public function verify(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email|string',
            'code' => 'required',
        ]);

        $email = $request->email;
        $code = $request->code;
        $emailInDB = EmailVerification::where('email', '=', $email)->first();

        if ($emailInDB) {
            if ($emailInDB->code == $code) {
                $user = User::where('email', '=', $emailInDB->email)->first();
                $user->email_verified_at = now();
                $user->save();

                $emailInDB->delete();

                return response()->json(['status' => 'success', 'message' => 'Validation Success'], 200);
            }
        }

        return response()->json([
            'status' => 'failed',
            'message' => 'Invalid code.',
        ]);
    }
}
