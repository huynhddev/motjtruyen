<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

use App\Models\Comic;
use App\Models\Chapter;
use App\Services\TextToSpeechService;
use App\Services\VideoService;
use Exception;
use Goutte\Client;
use Illuminate\Bus\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class CrawlerComicsTruyenFullVision extends Command
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:crawler-comics-truyen';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Crawler comics from';


    // protected $baseUrl = 'https://truyenfull.vision/trong-sinh-chuoc-toi-voi-vo-va-con/';
    // protected $baseUrl = 'https://truyenfull.vision/giac-mo-trieu-phu/';
    // protected $baseUrl = 'https://truyenfull.vision/van-co-chi-ton/';
    // protected $baseUrl = 'https://metruyenhot.vn/trong-sinh-tro-thanh-manh-nhat-vu-tru';
    protected $baseUrl = 'https://metruyenhot.vn/trung-sinh-lam-tien-de-do-thi';

    public function handle()
    {
        $client = new Client();
        $crawler = $client->request('GET', $this->baseUrl);

        // Lấy tiêu đề chương
        // $title = $crawler->filter('.truyen-title')->text();
        // $content = $crawler->filter('#chapter-c')->text();


        Log::info('START crawler');
        DB::beginTransaction();
        // $page = $this->option('page') ?? 1;
        try {
            // $client = new Client();
            // // Tìm truyện, nếu chưa có thì tạo
//             $comic = Comic::firstOrCreate([
//                 'slug' => 'trong-sinh-chuoc-toi-voi-vo-va-con',
//             ], [
//                 'title' => 'Trọng Sinh Chuộc Tội Với Vợ Và Con',
//                 // 'youtube_title' => 'Hắn đại lão tuổi trẻ bồng bột có cơ hội trọng sinh làm lại cuộc đời quay về chăm sóc vợ con',
//                 'author' => 'Mại Điêu Đích Nhân',
//                 'description' => 'Sai lầm đã làm trong quá khứ, liệu có thể thay đổi?
// Chuyện xưa đau lòng, quá khứ tuổi trẻ bồng bột, chứng kiến vợ và hai cô con gái sinh đôi đáng yêu ngủ say trên giường, nhưng không bao giờ có thể thay đổi được nữa.
// Ngày sau tuy giàu sang, nhưng ba bóng hình đó vẫn ám ảnh mãi trong tâm trí.
// Ta không cần giàu sang, chỉ cần một lần được ôm lấy vợ con, vậy là đủ rồi!
// Một câu chuyện kể về tình cảm gia đình. Tình thân mới là quan trọng nhất, đừng để lúc mất đi mới thấy hối hận!

// Email: motjtruyen@gmail.com
// Link: https://www.youtube.com/@motjtruyen

// #tomtattruyentranh #reviewtruyện #audio #truyenhay #motjtruyen

// Donate ủng hộ kênh : MoMo : 0784088689',
//                 'status' => 'completed',
//                 'source_url' => $this->baseUrl,
//                 'source_url' => 'truyenfull.vision',
//                 'youtube_title' => 'Hắn !!! Đại lão tuổi trẻ bồng bột có cơ hội trọng sinh sửa chữa sai lầm hồi tiếc nhất cuộc đời',
//             ]);
            $comic = Comic::firstOrCreate([
                'slug' => 'trung-sinh-lam-tien-de-do-thi',
            ], [
                'title' => 'Trùng Sinh Làm Tiên Đế Đô Thị ',
                // 'youtube_title' => 'Hắn đại lão tuổi trẻ bồng bột có cơ hội trọng sinh làm lại cuộc đời quay về chăm sóc vợ con',
                'author' => 'Lam Phong',
                'description' => 'Tiên Để tung hoành ngang dọc khâp vũ trụ - Diệp Thành bị rơi xuống thiên kiếp, rùng sinh về Địa Cầu lúc mình 20 tuổi

Kiếp trước anh có gia cảnh tầm thường, bị vợ chưa cưới hãm hại, bị tình địch xúc phạm, đổi mặt với cường quyền, anh chỉ cõ thế củi đầu, mẹ bị mất ích, anh bất lực đứng nhìn, bổ gặp tỉnh cánh bì thám, anh cũng không có cách nào thay đối

Nhưng bây giö, Tiên Để quay tở lạ, tất cả nôi đau khổ đã gấp trước kia, anh sẽ bắt kẻđịchtrảgiá gấp trăm nghĩ, lần, đỡ sự bất công trên thế giới này đều tiêu tan theo rmây khới.

Email: trongsinhkytruyen@gmail.com
Link: https://www.youtube.com/@trongsinhkytruyen

#tomtattruyentranh #reviewtruyện #audio #truyenhay #trongsinhkytruyen

Donate ủng hộ kênh : MoMo : 0784088689',
                'status' => 'completed',
                'source_url' => $this->baseUrl,
                'youtube_title' => 'Trùng Sinh Làm Tiên Đế Đô Thị',
            ]);
            // // Tìm tổng số chương đã có
            $existingChapterCount = Chapter::where('comic_id', $comic->id)->count();
            $insertedChapters = [];

            for ($page = 11; $page <= 23; $page++) {
                // $crawler = $client->request('GET', $this->baseUrl . 'trang-' . $page);
                $crawler = $client->request('GET', $this->baseUrl . '?page=' . $page);
                $nodeLast = $crawler->filter('body > div.book-list.story-details > div > div > div.col-md-12.col-lg-9 > div.row.list-chap.book-list.story-details > div.book-list.story-details.list-chap')->last();
                $title = $nodeLast->filter('a')->text();
                $slug = $nodeLast->filter('a')->attr('href');

                // $nodeLast = $crawler->filter('#list-chapter > div.row > div > ul > li')->last();
                // $title = $nodeLast->filter('a')->text();
                // $slug = $nodeLast->filter('a')->attr('href');

                $client = new Client();
                $chapterCrawler = $client->request('GET', $slug);
                $title = $chapterCrawler->filter('h2')->text();

                $title = $chapterCrawler->filter('h2')->text();
                preg_match('/Chương\s+([0-9]+(?:\.[0-9]+)?)/u', $title, $matches);
                $chapterNumber = isset($matches[1]) ? (int) $matches[1] : null;

                // dd($crawler->filter('.book-list.story-details.list-chap ul li a'));
                // if ($chapterNumber > $existingChapterCount) {
                    // $crawler->filter('#list-chapter > div.row > div > ul > li')->each(function ($node) use ($comic, $page, $existingChapterCount) {
                    $crawler->filter('.book-list.story-details.list-chap ul li a')->each(function ($node) use ($comic, $page, $existingChapterCount) {
                        // Lấy tên chương từ node (giả sử tên chương nằm trong thẻ <a>)
                        $title = $node->filter('a')->text();

                        // Lấy URL của chương
                        $slug = $node->filter('a')->attr('href');
                        if (!str_contains($slug, 'metruyenhot.me') && !str_contains($slug, 'metruyenhot.vn')) {
                            return; // skip
                        }

                        $client = new Client();
                        $chapterCrawler = $client->request('GET', $slug);
                        $title = $chapterCrawler->filter('h2')->text();
                        preg_match('/Chương\s+([0-9]+(?:\.[0-9]+)?)/u', $title, $matches);
                        $chapterNumber = isset($matches[1]) ? (int) $matches[1] : null;
                        // if ($chapterNumber)
                        // $content = preg_replace('/\x{00A0}/u', ' ', $chapterCrawler->filter('#chapter-c')->text());
                        $content = preg_replace('/\x{00A0}/u', ' ', $chapterCrawler->filter('div.chapter-c')->text());
                        if (!Chapter::where('slug', $slug)->exists()) {
                            Chapter::create([
                                'comic_id' => $comic->id,
                                'title' => $title,
                                'slug' => $slug,
                                'content' => $content,
                                'chapter_number' => $chapterNumber,
                                'source_url' => $slug,
                                'crawler_page' => $page
                            ]);

                            // In ra hoặc lưu vào biến/DB
                            echo "Tên chương: $title\n";
                            Log::info('Write success Chapter: ' . $title);
                        }
                    });
                // }
            }
            DB::commit();

            Log::info('END crawler');

        } catch (Exception $e) {
            DB::rollBack();
            Log::info('ERROR: ' . $e->getMessage());
        }

    }
}
