<?php

namespace App\Http\Controllers;

use Google\Client as Google_Client;
use Google\Service\Tasks as Google_Service_Tasks;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class TasksController extends Controller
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

            // Fetch Tasks
            $tasksSvc = new Google_Service_Tasks($this->client);
            $tasklists = $tasksSvc->tasklists->listTasklists()->getItems();
            $tasks = [];
            
            if (count($tasklists) > 0) {
                $tasks = $tasksSvc->tasks->listTasks($tasklists[0]->getId(), [
                    'maxResults' => 20,
                    'showCompleted' => true
                ])->getItems();
            }

            $data = [
                'tasks' => $tasks,
                'tasklists' => $tasklists,
                'user' => session('google_user')
            ];

            return view('tasks.index', $data);
            
        } catch (\Exception $e) {
            Log::error('Tasks error: ' . $e->getMessage());
            session()->forget(['google_token', 'google_user']);
            return redirect()->route('google.login')
                ->with('error', 'Failed to load tasks data. Please try again.');
        }
    }
} 