<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>わたしの時間割づくり | POSSE大学</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
  <div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">わたしの時間割づくり</h1>
    <a href="/entries/create" class="underline">授業を登録する</a>
    <a href="/courses" class="underline ml-4">授業一覧へ</a>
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
        @forelse ($timetableEntries as $entry)
            <tr>
                <td>{{ $entry->course->day }}</td>
                <td>{{ $entry->course->period }}</td>
                <td>{{ $entry->course->name }}</td>
                <td>{{ $entry->course->teacher }}</td>
                <td>{{ $entry->course->room }}</td>
                <td>
                    <form method="POST" action="/entries/{{ $entry->id }}" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit">削除</button> 
                    </form>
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
