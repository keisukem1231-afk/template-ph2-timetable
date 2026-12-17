<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>授業の登録 | POSSE大学</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
  <div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">授業の登録</h1>

    @if ($errors->any())
      <ul class="mb-4 text-red-600">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    @endif

    <form method="POST" action="/entries" class="space-y-3" novalidate>
      @csrf
      <div>
        <label for="course_id" class="block mb-1">授業を選択</label>
        <select name="course_id" id="course_id" class="border px-2 py-1 w-full">
          @php
            $days = ['1' => '月', '2' => '火', '3' => '水', '4' => '木', '5' => '金'];
          @endphp
          @foreach ($courses as $course)
            <option value="{{ $course->id }}">{{ $days[$course->day] }} {{ $course->period }}限 - {{ $course->name }} ({{ $course->teacher }})</option>
          @endforeach
        </select>
        @error('course_id')
          <p class="text-red-600">{{ $message }}</p>
        @enderror

      </div>
      <button type="submit" class="border px-4 py-1">登録する</button>
    </form>
  </div>
</body>
</html>
