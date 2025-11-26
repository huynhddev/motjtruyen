<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\TextToSpeechService;
use App\Services\VideoService;
use Illuminate\Support\Str;

class VideoController extends Controller {
    protected $ttsService, $videoService;

    public function __construct(TextToSpeechService $ttsService, VideoService $videoService) {
        $this->ttsService = $ttsService;
        $this->videoService = $videoService;
    }

    public function convertToAudio(Request $request) {
        $text = $request->input('text');
        $audioFile = storage_path('audio.mp3');
        $this->ttsService->textToSpeech($text, $audioFile);
        return response()->json(['audio' => $audioFile]);
    }

    public function createVideo(Request $request) {
        $audioFile = storage_path('audio.mp3');
        $imageFile = public_path('thumbnail.jpg');
        $videoFile = storage_path('video.mp4');

        $this->videoService->createVideo($audioFile, $imageFile, $videoFile);
        return response()->json(['video' => $videoFile]);
    }

    public function showTestPage() {
        return view('video_test');
    }

    public function convertToVideo(Request $request) {
        $text = $request->input('text');
        $image = $request->file('image');

        // Lưu ảnh thumbnail
        $imagePath = storage_path('app/public/thumbnail.jpg');
        $image->move(storage_path('app/public/'), 'thumbnail.jpg');

        // Chuyển text thành audio
        $audioFile = storage_path('app/public/audio.mp3');
        $this->ttsService->textToSpeech($text, $audioFile);

        // Tạo video
        $videoFile = storage_path('app/public/video.mp4');
        $this->videoService->createVideo($audioFile, $imagePath, $videoFile);

        return response()->json(['video' => asset('storage/video.mp4')]);
    }

    public function generate(Request $request)
    {
        $title = $request->input('title');
        $content = $request->input('content');
        $slug = Str::slug($title);
        $outputDir = public_path("videos");
        if (!is_dir($outputDir)) {
            mkdir($outputDir, 0777, true);
        }

        $mp3File = "$outputDir/{$slug}.mp3";
        $videoFile = "$outputDir/{$slug}.mp4";
        $imageFile = public_path('thumbnail.jpg'); // ảnh nền

        // Convert text to speech
        $escapedText = escapeshellarg($content);
        $commandTTS = "gtts-cli --lang vi $escapedText --output $mp3File";
        shell_exec($commandTTS);

        if (!file_exists($mp3File)) {
            return back()->with('error', 'Không tạo được file âm thanh!');
        }

        // Generate video from image + audio
        $commandFFMPEG = "ffmpeg -loop 1 -i $imageFile -i $mp3File -c:v libx264 -tune stillimage -c:a aac -b:a 192k -shortest -y $videoFile";
        shell_exec($commandFFMPEG);

        if (!file_exists($videoFile)) {
            return back()->with('error', 'Không tạo được video!');
        }

        return back()->with([
            'success' => 'Tạo video thành công!',
            'file' => asset("videos/{$slug}.mp4")
        ]);
    }

}
