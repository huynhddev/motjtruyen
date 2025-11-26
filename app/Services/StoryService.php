<?php

namespace App\Services;

use Goutte\Client;

class StoryService
{
    public function getStory($url)
    {
        $client = new Client();
        $crawler = $client->request('GET', $url);

        // Lấy tiêu đề chương
        $title = $crawler->filter('.truyen-title')->text();
        $content = $crawler->filter('#chapter-c')->text();

        return [
            'title' => $title,
            'content' => $content
        ];
    }
}
