<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>授業の編集 | POSSE大学</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
  <div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">授業の編集</h1>

    <form method="POST" action="/entries/{{ $timetableEntry->id }}" class="space-y-3" novalidate>
      @csrf
      @method('PUT')

      {{-- 曜日・時限は登録時のみ決められるので、表示だけにする --}}
      <p>曜日 {{ $timetableEntry->day }}・{{ $timetableEntry->period }}限</p>

      <div>
        <label for="title">授業名</label>
        <input type="text" id="title" name="title" value="{{ old('title', $timetableEntry->title) }}" required class="border">
        @error('title')
          <p class="text-red-600">{{ $message }}</p>
        @enderror
      </div>
      <div>
        <label for="room">教室</label>
        <input type="text" id="room" name="room" value="{{ old('room', $timetableEntry->room) }}" class="border">
        @error('room')
          <p class="text-red-600">{{ $message }}</p>
        @enderror
      </div>
      <button type="submit" class="border px-4 py-1">更新する</button>
    </form>

    <a href="/entries" class="underline">一覧に戻る</a>
  </div>
</body>
</html>
