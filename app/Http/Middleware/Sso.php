<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class Sso
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $login = $this->setLogin();

        if (! $login) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            setcookie('si-dara-token', '', time() - 3600, '/', config('setting.domain'));

            return redirect('/');
        } else {
            $user = User::where('sso_id', $login->payload->id)->first();
            if (! $user) {
                if (config('setting.auto_create_user')) {
                    $user = $this->createUserFromSso($login->payload);
                }
            } else {
                if ($user->photo !== $login->payload->photo) {
                    $user->photo = $login->payload->photo;
                    $user->save();
                }
                if ($user->name !== $login->payload->name) {
                    $user->name = $login->payload->name;
                    $user->save();
                }
                Auth::login($user);
            }

            return $next($request);
        }
    }

    public static function setLogin()
    {
        $token = $_COOKIE['si-dara-token'] ?? null;

        if (! $token) {
            return false;
        }

        try {
            $response = Http::withToken($token)
                ->withoutVerifying()
                ->get(config('services.sidara.url') . '/api/me');

            if ($response->successful() && $response->json()) {
                return (object) [
                    'success' => true,
                    'payload' => $response->object(),
                ];
            } else {
                setcookie('si-dara-token', '', time() - 3600, '/', config('setting.domain'));

                return false;
            }
        } catch (\Exception $e) {
            logger('SSO login error: ' . $e->getMessage());
        }

        return false;
    }

    public static function getLoginLink()
    {
        $baseUrl = config('services.sidara.url') . '/sso/login';

        $state = bin2hex(random_bytes(16));
        session(['sso_state' => $state]);

        $params = [
            'redirect_uri' => url('/dashboard'),
            'state' => $state,
        ];

        return $baseUrl . '?' . http_build_query($params);
    }

    public function createUserFromSso($payload)
    {
        $user = ($payload->email ?? null)
            ? User::where('email', $payload->email)->whereNull('sso_id')->first()
            : null;

        $user ??= new User();

        $user->sso_id = $payload->id;
        $user->identifier = $payload->identifier;
        $user->name = $payload->name;
        $user->username = $user->username ?? preg_replace('/\s+/', '_', trim($payload->name));
        $user->slug = $user->slug ?? Str::slug($payload->name . '-' . $payload->identifier);
        $user->unit_id = $payload->unit_id ?? 1;
        $user->type = $payload->type;
        $user->email = $payload->email ?: null;
        $user->photo = $payload->photo ?? null;
        $user->save();

        return $user;
    }
}
