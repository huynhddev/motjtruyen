<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\StoryService;

class StoryController extends Controller {
    protected $storyService;

    public function __construct(StoryService $storyService) {
        $this->storyService = $storyService;
    }

    public function index() {
        return view('index');
    }

    public function crawl(Request $request) {
        $url = $request->input('url');
        $story = $this->storyService->getStory($url);

        return view('story', compact('story'));
    }
}
