<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use Google\Client as Google_Client;
use Google\Service\Calendar as Google_Service_Calendar;
use Google\Service\Gmail as Google_Service_Gmail;
use Google\Service\Tasks as Google_Service_Tasks;
use Illuminate\Support\Facades\Log;

class GoogleController extends Controller
{
    private $client;

    public function __construct()
    {
        $this->client = new Google_Client();
        $this->client->setClientId(config('services.google.client_id'));
        $this->client->setClientSecret(config('services.google.client_secret'));
        $this->client->setRedirectUri(config('services.google.redirect'));
    }

    public function redirectToGoogle()
    {
        try {
            // Clear any existing session data to prevent conflicts
            session()->forget(['google_token', 'google_user']);
            
            return Socialite::driver('google')
                ->with([
                    'prompt' => 'consent',
                    'access_type' => 'offline'
                ])
                ->scopes([
                    'openid', 
                    'profile',
                    'email',
                    Google_Service_Calendar::CALENDAR_READONLY,
                    Google_Service_Gmail::GMAIL_READONLY,
                    Google_Service_Tasks::TASKS_READONLY,
                ])
                ->redirect();
        } catch (\Exception $e) {
            Log::error('Google redirect error: ' . $e->getMessage());
            return redirect('/')->with('error', 'Unable to connect to Google. Please try again.');
        }
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            
            // Debug: Log what we received from Google
            Log::info('Google user received', [
                'has_token' => !empty($googleUser->token),
                'has_refresh_token' => !empty($googleUser->refreshToken),
                'expires_in' => $googleUser->expiresIn,
            ]);
            
            // Get the complete token array (includes access_token, refresh_token, etc.)
            $tokenArray = [
                'access_token' => $googleUser->token,
                'refresh_token' => $googleUser->refreshToken,
                'expires_in' => $googleUser->expiresIn,
                'created' => time(),
            ];
            
            // Store both token array and user data in session
            session([
                'google_token' => $tokenArray,
                'google_user' => [
                    'email' => $googleUser->email,
                    'name' => $googleUser->name,
                    'avatar' => $googleUser->avatar
                ]
            ]);
            
            // Configure Google client with new token
            $this->client->setAccessToken($tokenArray);
            
            Log::info('Successfully stored token and redirecting to dashboard');
            return redirect()->route('dashboard')->with('success', 'Successfully logged in!');
        } catch (\Exception $e) {
            \Log::error('Google callback error: ' . $e->getMessage());
            return redirect('/')->with('error', 'Google authentication failed: ' . $e->getMessage());
        }
    }

    public function dashboard()
    {
        try {
            // Token validation is already handled by the middleware
            // Just get the token array and fetch data
            $tokenArray = session('google_token');
            $this->client->setAccessToken($tokenArray);

            $data = $this->fetchGoogleData();
            $data['user'] = session('google_user');
            return view('dashboard', $data);
            
        } catch (\Exception $e) {
            Log::error('Dashboard error: ' . $e->getMessage());
            session()->forget(['google_token', 'google_user']);
            return redirect()->route('google.login')
                ->with('error', 'Failed to load data. Please try again.');
        }
    }

    private function fetchGoogleData()
    {
        try {
            // Fetch Calendar events
            $calendar = new Google_Service_Calendar($this->client);
            $events = $calendar->events->listEvents('primary', [
                'maxResults' => 10,
                'orderBy' => 'startTime',
                'singleEvents' => true,
                'timeMin' => date('c')
            ])->getItems();

            // Fetch recent Gmail messages
            $gmail = new Google_Service_Gmail($this->client);
            $messages = $gmail->users_messages->listUsersMessages('me', [
                'maxResults' => 10
            ])->getMessages();

            // Enrich Gmail messages with headers
            $enrichedMessages = [];
            foreach ($messages as $message) {
                $fullMessage = $gmail->users_messages->get('me', $message->getId(), ['format' => 'full']);
                $headers = collect($fullMessage->getPayload()->getHeaders());
                
                $enrichedMessages[] = [
                    'id' => $message->getId(),
                    'subject' => $headers->firstWhere('name', 'Subject')?->value ?? 'No Subject',
                    'from' => $headers->firstWhere('name', 'From')?->value ?? 'Unknown Sender',
                    'date' => $headers->firstWhere('name', 'Date')?->value ?? ''
                ];
            }

            // Fetch Tasks
            $tasksSvc = new Google_Service_Tasks($this->client);
            $tasklists = $tasksSvc->tasklists->listTasklists()->getItems();
            $tasks = [];
            
            if (count($tasklists) > 0) {
                $tasks = $tasksSvc->tasks->listTasks($tasklists[0]->getId(), [
                    'maxResults' => 10,
                    'showCompleted' => true
                ])->getItems();
            }

            return [
                'events' => $events,
                'messages' => $enrichedMessages,
                'tasks' => $tasks
            ];
        } catch (\Exception $e) {
            Log::error('Error fetching Google data: ' . $e->getMessage());
            throw $e;
        }
    }
}
