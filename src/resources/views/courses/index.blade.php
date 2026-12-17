<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>授業一覧 | POSSE大学</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
  <div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">授業一覧</h1>
    <a href="/entries" class="underline">今の時間割を参照する</a>
    @if ($errors->any())
  <ul class="mb-4 text-red-600">
    @foreach ($errors->all() as $error)
      <li>{{ $error }}</li>
    @endforeach
  </ul>
@endif
    <table class="min-w-full bg-white">
      <thead>
        <tr>
            <th>曜日</th>
            <th>時限</th>
            <th>授業名</th>
            <th>担当教員</th>
            <th>教室</th>
            <th>操作</th>
        </tr>
    </thead>
    <tbody>
        @php  
            $days = ["1" => "月", "2" => "火", "3" => "水", "4" => "木", "5" => "金"];
            @endphp
    @forelse ($courses as $course)
            <tr>
                <td>{{ $days[$course->day] ?? '' }}</td>
                <td>{{ $course->period }}</td>
                <td>{{ $course->name }}</td>
                <td>{{ $course->teacher }}</td>
                <td>{{ $course->room }}</td>
                <td>
                    @if ($course->entries->isNotEmpty())
                        <span class="bg-blue-500 text-white px-2 py-1 rounded">登録済み</span>
                    @else
                        <form method="POST" action="/entries" style="display:inline;">
                            @csrf
                            <input type="hidden" name="course_id" value="{{ $course->id }}">
                            <button type="submit" class="bg-green-500 text-white px-2 py-1 rounded">登録</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">まだ授業が登録されていません。</td>
            </tr>
        @endforelse 
    </tbody>
</table>

</div>
</body>
</html>
