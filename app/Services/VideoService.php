<?php

namespace App\Services;
use Illuminate\Support\Str;

class VideoService {
    public function createVideo()
    {
        // $audioFile = storage_path("app/phan-1-chap1-10.mp3");
        $audioFile = storage_path("app/trong-sinh-chuoc-toi-voi-vo-va-con-phan-1.mp3");
        $image1 = storage_path("images/thumbnail-han-dai-lao-khong-then-thien-dia-chi-then-vo-con.png");
        $image2 = storage_path("images/image-part-1.png");
        // $imageOverlay = storage_path("app/like-and-subcribe.mp4");
        $imageOverlay = storage_path("app/hieu-ung-hoa-anh-dao.mp4");
        $videoFile = storage_path("han-dai-lao-khong-then-thien-dia-chi-then-vo-con-lieu.mp4");

        // $fontPath = '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf';
        // $firstTitle = Str::words($title, 13, '');
        // $words = explode(' ', $title);
        // $secondTitle = implode(' ', array_slice($words, 13));



//         $command = "ffmpeg -y " .
// "-loop 1 -t 1800 -i $image1 " .
// "-loop 1 -t 1770 -i $image2 ".
// "-stream_loop -1 -i $imageOverlay ".
// "-i $audioFile ".
// "-filter_complex ".
// "[1:v]format=rgba,colorchannelmixer=aa=0.25[img2]; ".
// "[2:v]format=rgba,colorchannelmixer=aa=0.25[gif]; ".
// "[img2][gif]overlay=shortest=1:format=auto[blend]; ".
// "[0:v][blend]overlay=enable='gte(t,30)':format=auto[video] ".
// "-map '[video]' -map 3:a ".
// "-c:v libx264 -t 1800 -pix_fmt yuv420p -c:a aac -shortest $videoFile";

    $command = 'ffmpeg -y '
    . '-loop 1 -i "' . $image1 . '" '
    . '-loop 1 -i "' . $image2 . '" '
    . '-stream_loop -1 -i "' . $imageOverlay . '" '
    . '-i "' . $audioFile . '" '
    . '-filter_complex "[2:v]format=rgba,colorchannelmixer=aa=0.25[gif];'
    . '[1:v][gif]overlay=shortest=1:format=auto[blend];'
    . '[0:v][blend]overlay=enable=\'gte(t,30)\':format=auto[video]" '
    . '-map "[video]" -map 3:a '
    . '-c:v libx264 -pix_fmt yuv420p -c:a aac '
    . '-shortest "' . $videoFile . '"';
//         $command = <<<EOL
// ffmpeg -y -loop 1 -t 1800 -i $image1 \
// -loop 1 -t 1770 -i $image2 \\
// -i $imageOverlay \
// -i $audioFile \
// -filter_complex "
// [1:v]format=rgba,colorchannelmixer=aa=0.25[img2];
// [2:v]format=rgba,colorchannelmixer=aa=0.25[vidOverlay];
// [img2][vidOverlay]overlay=shortest=1:format=auto[blend];
// [0:v][blend]overlay=enable='gte(t,30)':format=auto[video]
// " \
// -map "[video]" -map 3:a \
// -c:v libx264 -pix_fmt yuv420p -c:a aac -shortest $videoFile
// EOL;

shell_exec($command);


        // $cmd = "ffmpeg -loop 1 -i \"$imageFile\" -i \"$audioFile\" "
        // . "-filter_complex \""
        // . "drawbox=x=0:y=0:w=iw:h=50:color=black@1.0:t=fill,"
        // . "drawtext=fontfile='$fontPath':text='$firstTitle':fontcolor=yellow:fontsize=35:x=(w-text_w)/2:y=10,"
        // . "drawtext=fontfile='$fontPath':text='motjtruyen':fontcolor=white:fontsize=50:x=(w-text_w)-30:y=60,"
        // . "drawtext=fontfile='$fontPath':text='Phần $part\\:':fontcolor=red:fontsize=50:x=30:y=(h-text_h)-60,"
        // . "drawbox=x=0:y=ih-50:w=iw:h=50:color=black@1.0:t=fill,"
        // . "drawtext=fontfile='$fontPath':text='$secondTitle':fontcolor=yellow:fontsize=35:x=(w-text_w)/2:y=h-40"
        // . "\" -c:v libx264 -c:a aac -b:a 192k -shortest \"$outputFile\"";

        return $videoFile;
    }
}
