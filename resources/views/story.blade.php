<h1>{{ $story['title'] }}</h1>
<p>{{ $story['content'] }}</p>

<form action="/convert" method="POST">
    @csrf
    <input type="hidden" name="text" value="{{ $story['content'] }}">
    <button type="submit">Chuyển thành audio</button>
</form>
