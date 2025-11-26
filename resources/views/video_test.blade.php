<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Convert Video</title>
</head>
<body>
    <h2>Chuyển nội dung thành video</h2>
    <form action="/video-test" method="POST" enctype="multipart/form-data">
        @csrf
        <label for="text">Nội dung:</label><br>
        <textarea name="text" id="text" rows="6" cols="50"></textarea><br><br>

        <label for="image">Chọn ảnh nền:</label>
        <input type="file" name="image" required><br><br>

        <button type="submit">Tạo Video</button>
    </form>
</body>
</html>
