<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Client\ConnectionException;

class RegisteredUserController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'cf-turnstile-response' => ['required', 'string', 'max:2048'],
        ], [
            'email.unique' => 'This email is already registered. Please login instead.',
            'cf-turnstile-response.required' => 'Please complete the human verification.',
        ]);

        // Cloudflare Turnstile verification
        try {
            $response = Http::asForm()
                ->timeout(10)
                ->post(
                    'https://challenges.cloudflare.com/turnstile/v0/siteverify',
                    [
                        'secret' => config('services.turnstile.secret_key'),
                        'response' => $request->input('cf-turnstile-response'),
                        'remoteip' => $request->ip(),
                    ]
                );
        } catch (ConnectionException $e) {
            throw ValidationException::withMessages([
                'cf-turnstile-response' => 'Verification service is temporarily unavailable. Please try again.',
            ]);
        }

        if (!$response->successful() || !$response->json('success')) {
            throw ValidationException::withMessages([
                'cf-turnstile-response' => 'Human verification failed. Please try again.',
            ]);
        }

        // Create user only after successful verification
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        event(new Registered($user));

        return redirect()
            ->route('verification.notice')
            ->with('email_sent', true);
    }
}
