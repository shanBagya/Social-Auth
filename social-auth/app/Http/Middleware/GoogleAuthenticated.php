<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Google\Client as Google_Client;

class GoogleAuthenticated
{
    private $client;

    public function __construct()
    {
        $this->client = new Google_Client();
        $this->client->setClientId(config('services.google.client_id'));
        $this->client->setClientSecret(config('services.google.client_secret'));
        $this->client->setRedirectUri(config('services.google.redirect'));
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if we're already on the login route to prevent redirect loop
        if ($request->route()->getName() === 'google.login') {
            return $next($request);
        }

        // Check for token existence
        if (!Session::has('google_token') || !Session::has('google_user')) {
            Log::info('No token or user found in session');
            Session::forget(['google_token', 'google_user']);
            return redirect()->route('google.login')
                ->with('error', 'Please login with Google to access this page');
        }

        try {
            // Get and validate token
            $tokenArray = Session::get('google_token');
            if (empty($tokenArray) || !is_array($tokenArray)) {
                Log::error('Invalid token format in session');
                throw new \Exception('Invalid token format');
            }

            $this->client->setAccessToken($tokenArray);

            // Check if token is expired
            if ($this->client->isAccessTokenExpired()) {
                Log::info('Token is expired, attempting refresh');
                // If we have a refresh token, try to refresh the access token
                if ($this->client->getRefreshToken()) {
                    try {
                        $newToken = $this->client->fetchAccessTokenWithRefreshToken();
                        // Store the new token (which includes both access and refresh tokens)
                        Session::put('google_token', $newToken);
                        Log::info('Token refreshed successfully');
                    } catch (\Exception $e) {
                        Log::error('Token refresh failed: ' . $e->getMessage());
                        throw new \Exception('Token refresh failed');
                    }
                } else {
                    Log::error('No refresh token available');
                    throw new \Exception('Token expired and no refresh token available');
                }
            } else {
                Log::info('Token is valid');
            }
        } catch (\Exception $e) {
            Log::error('Google authentication error: ' . $e->getMessage());
            Session::forget(['google_token', 'google_user']);
            return redirect()->route('google.login')
                ->with('error', 'Session expired. Please login again.');
        }

        return $next($request);
    }
}
