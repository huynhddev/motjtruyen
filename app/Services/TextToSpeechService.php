<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;

class TextToSpeechService {
    // public function textToSpeech($contentYoutube, $outputFile)
    public function textToSpeech($outputFile)
    {
        // dd("/usr/local/bin/gtts-cli --lang vi $escapedText --output $outputFile");
        // $txtPath = storage_path('app/temp_text.txt');
        // $contentYoutubeTest = file_get_contents($txtPath);
        // file_put_contents($txtPath, $contentYoutube . ' nếu bạn thấy hay hãy gửi đến kênh Trọng Sinh Kỳ Truyện một lai cùng một đăng ký để kênh ra thêm video tiếp theo nhé.');
        // exec("/usr/local/bin/gtts-cli --lang vi < `$txtPath` --output `$outputFile`", $output, $status);

        // $cmd = "/usr/local/bin/edge-tts --voice vi-VN-NamMinhNeural --text " . escapeshellarg($contentYoutubeTest) . " --write-media " . escapeshellarg($outputFile);
        // // $cmd = "/usr/local/bin/gtts-cli --lang vi --output " . escapeshellarg($outputFile) . " --file " . escapeshellarg($txtPath);
        // exec($cmd, $output, $status);

        // $cmd = "/usr/local/bin/edge-tts --voice vi-VN-NamMinhNeural "
        //     . "--text " . escapeshellarg($contentYoutubeTest)
        //     . " --write-media " . escapeshellarg($outputFile);

        // $txtPath = storage_path('app/temp_text.txt');
        // $contentYoutubeTest = file_get_contents($txtPath);
        // $cmd = "/usr/bin/python3 -m edge_tts --voice vi-VN-NamMinhNeural "
        //     . "--text " . escapeshellarg($contentYoutubeTest)
        //     . " --write-media " . escapeshellarg($outputFile);

        // exec($cmd . " 2>&1", $output, $status);

        // if ($status !== 0) {
        //     Log::error("GTTs lỗi: " . implode("\n", $output));
        // } else {
        //     Log::info("Tạo file mp3 thành công: $outputFile");
        // }

        // $txtPath = storage_path('app/temp_text.txt');
        // // $tmpFile = storage_path('app/file_temp.mp3');
        // // $outputWav = storage_path('app/output.wav');

        // // $cmdTTS = "/usr/bin/python3 -m edge_tts --voice vi-VN-NamMinhNeural "
        // //     . "--file " . escapeshellarg($txtPath) . " "
        // //     . "--write-media " . escapeshellarg($outputFile);

        // $cmd = "/usr/bin/python3 -m edge_tts --voice vi-VN-HoaiMyNeural "
        //     . "--file " . escapeshellarg($txtPath) . " "
        //     . "--write-media " . escapeshellarg($outputFile);
        // exec($cmd, $outputFile, $status);

        // $txtPath = storage_path('app/temp_text.txt');

        // // Giọng đọc - bạn có thể thay 'en-US-GuyNeural' hoặc 'vi-VN-HoaiMyNeural'
        // $voice = 'vi-VN-HoaiMyNeural';

        // // Cờ kiểm tra tồn tại
        // if (!file_exists($txtPath)) {
        //     die("❌ File input không tồn tại: $txtPath");
        // }

        // // Escape an toàn
        // $python = '/usr/bin/python3';
        // $cmd = sprintf(
        //     '%s -m edge_tts --voice %s --file %s --write-media %s',
        //     escapeshellcmd($python),
        //     escapeshellarg($voice),
        //     escapeshellarg($txtPath),
        //     escapeshellarg($outputFile)
        // );

        // // Chạy lệnh
        // exec($cmd, $outputFile, $status);

        // $outputWav = storage_path('app/output-gioi-thieu-bung-bu.wav');

        // // Kiểm tra kết quả
        // // if ($status === 0 && file_exists($outputFile)) {
        // //     echo "✅ Tạo file audio thành công: $outputFile\n";
        // // } else {
        // //     echo "❌ Lỗi khi tạo audio:\n";
        // //     echo implode("\n", $outputFile);
        // // }

        // // 3️⃣ Chuẩn hóa file WAV với FFmpeg
        // $ffmpegCmd = [
        //     'ffmpeg',
        //     '-y',
        //     '-i', $outputFile,
        //     '-ac', '1',         // mono
        //     '-ar', '24000',     // 24 kHz
        //     '-b:a', '384k',     // bitrate 384 kbps
        //     '-sample_fmt', 's16', // 16-bit
        //     $outputWav
        // ];

        // // exec($cmdTTS, $output, $returnVar);

        // // if ($returnVar !== 0) {
        // //     die("Lỗi khi tạo audio bằng edge-tts\n");
        // // }

        // // $bitrate = "320k"; // bạn có thể chỉnh 128k, 192k, 320k tuỳ nhu cầu
        // // $cmdFFmpeg = "ffmpeg -y -i "
        // //     . escapeshellarg($outputWav) . " "
        // //     . "-b:a " . $bitrate . " "
        // //     . escapeshellarg($outputFile);

        // exec($cmdFFmpeg, $outputWav, $statusFFMPEG);

        // if ($statusFFMPEG !== 0) {
        //     die("Lỗi khi convert bằng ffmpeg\n");
        // }


        // $outputTts = storage_path('app/temp_tts.wav');
        // if ($statusTTS !== 0 || !file_exists($outputTts)) {
        //     die("❌ Lỗi khi tạo audio bằng edge-tts\n" . implode("\n", $output));
        // }

        // echo "✅ Tạo audio tạm thành công: $outputTts\n";

        // // --- 2️⃣ Chuẩn hóa file WAV bằng FFmpeg ---
        // $cmdFFmpeg = sprintf(
        //     'ffmpeg -y -i %s -ac 1 -ar 24000 -af "aresample=resampler=soxr,dynaudnorm" -sample_fmt s16 %s',
        //     escapeshellarg($outputTts),
        //     escapeshellarg($outputWav)
        // );

        // exec($cmdFFmpeg, $ffmpegOutput, $statusFFMPEG);

        // if ($statusFFMPEG !== 0 || !file_exists($outputWav)) {
        //     die("❌ Lỗi khi convert bằng ffmpeg\n" . implode("\n", $ffmpegOutput));
        // }

        // echo "✅ Tạo file WAV chuẩn thành công: $outputWav\n";

        // Moi nhat =======================================
        $txtPath = storage_path('app/temp_text.txt');
        $voice = 'vi-VN-HoaiMyNeural';

        if (!file_exists($txtPath)) {
            die("❌ File input không tồn tại: $txtPath");
        }

        // --- 1️⃣ Tạo audio từ text bằng edge-tts ---
        $python = '/usr/bin/python3';
        $cmdTTS = sprintf(
            '%s -m edge_tts --voice %s --file %s --write-media %s',
            escapeshellcmd($python),
            escapeshellarg($voice),
            escapeshellarg($txtPath),
            storage_path('app/output_temp.wav')
        );

        // exec($cmdTTS, $outputFile, $statusTTS);
        // $txtPath = storage_path('app/temp_text.txt');
        // $voice = 'vi-VN-HoaiMyNeural';
        // $python = '/usr/bin/python3';

        // // Đường dẫn output
        // $wavPath = storage_path('app/output_temp.wav');

        // // Kiểm tra file text
        // if (!file_exists($txtPath)) {
        //     die("❌ File input không tồn tại: $txtPath");
        // }

        // // Đọc nội dung text
        // $text = trim(file_get_contents($txtPath));
        // if (empty($text)) {
        //     die("❌ File text rỗng: $txtPath");
        // }

        // // --- 1️⃣ Tạo file WAV chất lượng cao bằng edge-tts ---
        // $cmdTTS = sprintf(
        //     '%s -m edge_tts --text %s --voice %s --write-media %s',
        //     escapeshellcmd($python),
        //     escapeshellarg($text),
        //     escapeshellarg($voice),
        //     escapeshellarg($wavPath)
        // );

        exec($cmdTTS, $outputLines, $statusTTS);
        // if ($statusTTS !== 0 || !file_exists($wavPath)) {
        //     die("❌ Lỗi tạo file WAV bằng edge-tts");
        // }

        // --- 2️⃣ Convert WAV → MP3 320kbps bằng ffmpeg ---
        $cmdFFMPEG = sprintf(
            'ffmpeg -y -i %s -codec:a libmp3lame -b:a 320k %s 2>&1',
            storage_path('app/output_temp.wav'),
            escapeshellarg($outputFile)
        );

        exec($cmdFFMPEG, $outputFFmpeg, $statusFFMPEG);
        if ($statusFFMPEG !== 0 || !file_exists($outputFile)) {
            die("❌ Lỗi convert WAV sang MP3");
        }

        // --- 3️⃣ Dọn dẹp file tạm ---
        // @unlink($wavPath);

        echo "✅ Đã tạo file âm thanh chất lượng cao: {$outputFile}\n";
        return $outputFile;
    }
}
