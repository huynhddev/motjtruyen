<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Test Tạo Video từ Truyện</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="p-5 bg-light">

    <div class="container">
        <h1 class="mb-4">🎬 Tạo Video từ Nội Dung Truyện</h1>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }} <br>
                <strong>File:</strong> <a href="{{ session('file') }}" target="_blank">Xem video</a>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('generate.video') }}">
            @csrf

            <div class="mb-3">
                <label for="title" class="form-label">Tiêu đề truyện</label>
                <input type="text" class="form-control" name="title" id="title" required value="Chương 488: Gặp lại ân nhân">
            </div>

            <div class="mb-3">
                <label for="content" class="form-label">Nội dung truyện</label>
                <textarea class="form-control" name="content" id="content" rows="10" required>
                    Khi ánh nắng sớm mai vừa lên, cô bước ra khỏi căn nhà nhỏ với ánh mắt đầy hy vọng...
                </textarea>
            </div>

            <button type="submit" class="btn btn-primary">🎬 Tạo Video</button>
        </form>
    </div>

</body>
</html>
