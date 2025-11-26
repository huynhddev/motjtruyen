<?php

namespace App\Services;

use Google\Client as Google_Client;
use Google\Service\YouTube;

class YoutubeService
{
    protected $client;
    protected $youtube;

    public function __construct()
    {
        $this->client = new Google_Client();
        $this->client->setAuthConfig(storage_path('client_secret.json'));
        $this->client->setScopes([Youtube::YOUTUBE_UPLOAD]);
        $this->client->setRedirectUri('http://motjtruyen.com/youtube/callback');
        $this->client->setAccessType('offline');
        $this->client->setPrompt('consent');
    }

    public function authenticate()
    {
        $authUrl = $this->client->createAuthUrl();
        return redirect($authUrl);
    }
}
