<?php

namespace App\Http\Controllers;

use Google\Client as Google_Client;
use Google\Service\Gmail as Google_Service_Gmail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class MailController extends Controller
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

            // Fetch recent Gmail messages
            $gmail = new Google_Service_Gmail($this->client);
            $messages = $gmail->users_messages->listUsersMessages('me', [
                'maxResults' => 20
            ])->getMessages();

            // Enrich Gmail messages with headers
            $enrichedMessages = [];
            foreach ($messages as $message) {
                $fullMessage = $gmail->users_messages->get('me', $message->getId(), ['format' => 'full']);
                $headers = collect($fullMessage->getPayload()->getHeaders());
                
                // Parse date properly
                $dateHeader = $headers->firstWhere('name', 'Date')?->value ?? '';
                $parsedDate = $this->parseGmailDate($dateHeader);
                
                $enrichedMessages[] = [
                    'id' => $message->getId(),
                    'subject' => $headers->firstWhere('name', 'Subject')?->value ?? 'No Subject',
                    'from' => $headers->firstWhere('name', 'From')?->value ?? 'Unknown Sender',
                    'date' => $parsedDate,
                    'snippet' => $fullMessage->getSnippet() ?? ''
                ];
            }

            $data = [
                'messages' => $enrichedMessages,
                'user' => session('google_user')
            ];

            return view('mail.index', $data);
            
        } catch (\Exception $e) {
            Log::error('Mail error: ' . $e->getMessage());
            session()->forget(['google_token', 'google_user']);
            return redirect()->route('google.login')
                ->with('error', 'Failed to load mail data. Please try again.');
        }
    }

    private function parseGmailDate($dateString)
    {
        if (empty($dateString)) {
            return null;
        }

        try {
            // Remove the timezone name part that causes parsing issues
            $cleanDate = preg_replace('/\s+\([^)]+\)$/', '', $dateString);
            
            // Try to parse with Carbon
            return \Carbon\Carbon::parse($cleanDate);
        } catch (\Exception $e) {
            Log::warning('Failed to parse Gmail date: ' . $dateString . ' - ' . $e->getMessage());
            return null;
        }
    }
} 