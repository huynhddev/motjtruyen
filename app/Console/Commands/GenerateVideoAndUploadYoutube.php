<?php

namespace App\Console\Commands;

use App\Models\Chapter;
use App\Models\Comic;
use App\Models\Video;
use App\Services\TextToSpeechService;
use App\Services\VideoService;
use Exception;
use Google\Service\YouTube;
use Google\Client as Google_Client;
use Google\Service\YouTube\VideoSnippet;
use Google\Service\YouTube\VideoStatus;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class GenerateVideoAndUploadYoutube extends Command
{
    protected $client;
    protected $youtube;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:generate-video-and-upload-youtube {--comic_id=1}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $comic_id = $this->option('comic_id') ?? null;
        $comic = Comic::find($comic_id);
        if (!$comic) {
            Log::info("Comic is not found");
            return;
        }
        // $maxCrawler = Chapter::where('comic_id', $comic->id)->max('part_youtube') + 1;
        $audioFile = storage_path("app/dai-lao-sua-sai-lam-ca-doi-phan-3.20.mp3");

        // $audioFile = storage_path("app/tran-bac-vuong-the-tu-phan-2.20.mp3");
        // $audioFile = storage_path("app/tu-chan-lieu-thien-quan-phan-2.15.mp3");
        // $audioFile = storage_path("app/ta-tuyet-doi-khong-to-tinh-voi-em-phan-3.10.mp3");
        // $audioFile = storage_path("app/gioi-thieu-dai-lao-trong-sinh-phan-3.mp3");

        // $chapterGenerate = Chapter::where('comic_id', $comic->id)
        //         ->where('is_crawler', 0)
        //         ->orderBy('id')
        //         ->take(5)
        //         ->get();

        // $contentYoutube = $chapterGenerate->pluck('content')->implode(" Các bạn đang nghe truyện tại kênh Trọng Sinh Kỳ truyện ");
        // app(TextToSpeechService::class)->textToSpeech($contentYoutube, $audioFile);
        app(TextToSpeechService::class)->textToSpeech($audioFile);

        // foreach ($chapterGenerate as $chapter) {
        //     $chapter->update(['is_crawler' => 1, 'part_youtube' => $maxCrawler]);
        // }

        // DB::beginTransaction();
        // try {
        //     $comic_id = $this->option('comic_id') ?? null;
        //     $comic = Comic::find($comic_id);
        //     if (!$comic) {
        //         Log::info("Comic is not found");
        //         return;
        //     }

        //     app(VideoService::class)->createVideo();

        //     DB::commit();
        //     return 0;
        // } catch (Exception $e) {
        //     DB::rollBack();
        //     Log::error('ERROR: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
        //     return 1;
        // }

        // try {
        //     $comic_id = $this->option('comic_id') ?? null;
        //     $comic = Comic::find($comic_id);
        //     if (!$comic) {
        //         Log::info("Comic is not found");
        //         return;
        //     }

        //     Log::info("START Generate video");

        //     $chapterGenerate = Chapter::where('comic_id', $comic->id)
        //         ->where('is_crawler', 0)
        //         ->orderBy('id')
        //         ->take(10)
        //         ->get();

        //     if ($chapterGenerate->isEmpty()) {
        //         Log::info("No chapter to generate.");
        //         return;
        //     }

        //     $contentYoutube = $chapterGenerate->pluck('content')->implode(" Các bạn đang nghe truyện tại kênh mot j truyện ");
        //     $maxCrawler = Chapter::where('comic_id', $comic->id)->max('part_youtube') + 1;

        //     $audioFile = storage_path("app/trong-sinh-chuoc-toi-voi-vo-va-con-phan-$maxCrawler.mp3");
        //     $videoFile = storage_path("trong-sinh-chuoc-toi-voi-vo-va-con-phan-$maxCrawler.mp4");

        //     if (!file_exists($audioFile)) {
        //         app(TextToSpeechService::class)->textToSpeech($contentYoutube, $audioFile);
        //         foreach ($chapterGenerate as $chapter) {
        //             $chapter->update(['is_crawler' => 1, 'part_youtube' => $maxCrawler]);
        //         }
        //     }

            // if (!file_exists($videoFile)) {
            //     app(VideoService::class)->createVideo(
            //         $audioFile,
            //         storage_path('images/china_style.jpg'),
            //         $videoFile,
            //         $maxCrawler,
            //         $comic->youtube_title,
            //         $comic->description
            //     );
            // }
            // $video = Video::create([
            //     'title' => $comic->youtube_title . ' - P' . $maxCrawler,
            //     'video_youtube_id' => null,
            //     'playlist_youtube_id' => null,
            //     'from_chapter' => $chapterGenerate->first()->id,
            //     'to_chapter' => $chapterGenerate->last()->id,
            //     'is_uploaded' => 0,
            // ]);
        //     DB::table('video_comic')->insert([
        //         'video_id' => $video->id,
        //         'comic_id' => $comic->id,
        //     ]);

        //     Log::info('END Generate Video');
        //     Log::info('=======================================');

        //     DB::commit();
        //     return 0;
        // } catch (Exception $e) {
        //     DB::rollBack();
        //     Log::error('ERROR: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
        //     return 1;
        // }
    }
}
