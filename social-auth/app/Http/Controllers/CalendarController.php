<?php

namespace App\Http\Controllers;

use Google\Client as Google_Client;
use Google\Service\Calendar as Google_Service_Calendar;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class CalendarController extends Controller
{
    private $client;

    public function __construct()
    {
        $this->client = new Google_Client();
        $this->client->setClientId(config('services.google.client_id'));
        $this->client->setClientSecret(config('services.google.client_secret'));
        $this->client->setRedirectUri(config('services.google.redirect'));
    }

    public function index()
    {
        try {
            $tokenArray = session('google_token');
            $this->client->setAccessToken($tokenArray);

            // Fetch Calendar events
            $calendar = new Google_Service_Calendar($this->client);
            $events = $calendar->events->listEvents('primary', [
                'maxResults' => 20,
                'orderBy' => 'startTime',
                'singleEvents' => true,
                'timeMin' => date('c')
            ])->getItems();

            $data = [
                'events' => $events,
                'user' => session('google_user')
            ];

            return view('calendar.index', $data);
            
        } catch (\Exception $e) {
            Log::error('Calendar error: ' . $e->getMessage());
            session()->forget(['google_token', 'google_user']);
            return redirect()->route('google.login')
                ->with('error', 'Failed to load calendar data. Please try again.');
        }
    }
} 