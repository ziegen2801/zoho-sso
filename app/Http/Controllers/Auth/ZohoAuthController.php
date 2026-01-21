<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class ZohoAuthController extends Controller
{
    /**
     * Redirect user to Zoho login
     */
    public function redirect()
    {
        $query = http_build_query([
            'client_id'     => config('services.zoho.client_id'),
            'response_type' => 'code',
            'redirect_uri'  => config('services.zoho.redirect'),
            'scope'         => 'openid email profile',
            'prompt'        => 'consent',
        ]);

        return redirect('https://accounts.zoho.in/oauth/v2/auth?' . $query);
    }

    /**
     * Handle Zoho callback
     */
    public function callback()
    {
        $code = request('code');
        abort_if(!$code, 403, 'Authorization code missing');

        $tokenResponse = Http::asForm()->post(
            'https://accounts.zoho.in/oauth/v2/token',
            [
                'grant_type'     => 'authorization_code',
                'client_id'      => config('services.zoho.client_id'),
                'client_secret' => config('services.zoho.client_secret'),
                'redirect_uri'  => config('services.zoho.redirect'),
                'code'          => $code,
            ]
        );

        abort_if(!$tokenResponse->ok(), 403, 'Token exchange failed');

        $tokens = $tokenResponse->json();

        /**
         * ✅ id_token is REQUIRED (OpenID)
         */
        $idToken = $tokens['id_token'] ?? null;
        abort_if(!$idToken, 403, 'ID token missing');

        /**
         * Decode JWT payload (NO signature validation needed for login)
         */
        $payload = json_decode(
            base64_decode(explode('.', $idToken)[1]),
            true
        );

        $email = $payload['email'] ?? null;
        abort_if(!$email, 403, 'Email not provided by Zoho');

        $name = $payload['name'] ?? 'Zoho User';

        /**
         * Create or update user
         */
        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name'     => $name,
                'password' => bcrypt(str()->random(32)),
            ]
        );

        /**
         * Assign default role only once
         */
        if ($user->roles()->count() === 0) {
            $user->assignRole('coder');
        }

        Auth::login($user);

        return redirect()->route('dashboard');
    }
}
