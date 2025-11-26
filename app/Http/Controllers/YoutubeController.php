<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use App\Models\Comic;
use App\Models\Video as ModelsVideo;
use App\Services\YoutubeService;
use Illuminate\Http\Request;
use Google\Client as Google_Client;
use Google\Service\YouTube;
use Google\Service\YouTube\Video;
use Google\Service\YouTube\VideoSnippet;
use Google\Service\YouTube\VideoStatus;

class YoutubeController extends Controller
{
    protected $youTubeService;
    protected $client;
    protected $youtube;

    public function __construct(YoutubeService $youTubeService)
    {
        $this->youTubeService = $youTubeService;
        $this->client = new Google_Client();
        $this->client->setAuthConfig(storage_path('client_secret.json'));
        $this->client->setScopes([Youtube::YOUTUBE_UPLOAD]);
        $this->client->setRedirectUri('http://motjtruyen.com/youtube/callback');
        $this->client->setAccessType('offline');
        $this->client->setPrompt('consent');
    }

    public function uploadVideo()
    {
        return $this->youTubeService->authenticate();
    }

    public function authorizeYoutube(Request $request)
    {
        $path = storage_path('trong-sinh-chuoc-toi-voi-vo-va-con-phan-7.mp4');

        $comic = Comic::find(1);
        $maxCrawler = Chapter::where('comic_id', 1)->max('part_youtube');
        $title = $comic->youtube_title . ' - P' . $maxCrawler;
        $description = $comic->description;


        $accessToken = $this->client->fetchAccessTokenWithAuthCode($request->code);
        $this->client->setAccessToken($accessToken['access_token']);

        $video = new Video();

        $snippet = new VideoSnippet();
        $snippet->setTitle($title);
        $snippet->setDescription($description);
        $snippet->setCategoryId('24'); // People & Blogs

        $status = new VideoStatus();
        $status->privacyStatus = 'private';

        $video->setSnippet($snippet);
        $video->setStatus($status);

        $chunkSize = 1 * 1024 * 1024; // 1MB
        $this->client->setDefer(true);
        $this->youtube = new YouTube($this->client);

        $insertRequest = $this->youtube->videos->insert('status,snippet', $video);

        $media = new \Google\Http\MediaFileUpload(
            $this->client,
            $insertRequest,
            'video/*',
            null,
            true,
            $chunkSize
        );
        $media->setFileSize(filesize($path));

        $status = false;
        $handle = fopen($path, "rb");
        while (!$status && !feof($handle)) {
            $chunk = fread($handle, $chunkSize);
            $status = $media->nextChunk($chunk);
        }
        fclose($handle);

        ModelsVideo::find(20)->update(['video_youtube_id' => $status['id'], 'is_uploaded' => 1]);

        return 'Uploaded: https://www.youtube.com/watch?v=' . $status['id'];
    }
}
