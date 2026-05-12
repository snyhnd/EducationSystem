<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>管理画面 - 授業新規登録</title>
</head>
<body>
    <h1>管理画面 - 授業新規登録</h1>
    
    <form action="{{ route('admin.store.curriculum') }}" method="POST" enctype="multipart/form-data">
        @csrf {{-- セキュリティ保護のためのトークン --}}

        <div>
            <label for="title">授業タイトル:</label>
            <input type="text" id="title" name="title" required>
        </div>

        <div>
            <label for="grade_id">学年:</label>   
            <select id="grade_id" name="grade_id" required>
                @foreach ($grades as $grade)
                    <option value="{{ $grade->id }}">{{ $grade->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="description">説明文:</label>
            <textarea id="description" name="description" rows="4"></textarea>
        </div>

        <div>
            <label for="thumbnail">サムネイル画像:</label>
            <input type="file" id="thumbnail" name="thumbnail" accept="image/*" required>
        </div>
        
        <div>
            <label for="video_url">動画URL:</label>
            <input type="url" id="video_url" name="video_url" required>
        </div>

        <div>
            <input type="checkbox" id="alway_delivery_flg" name="alway_delivery_flg" value="1">
            <label for="alway_delivery_flg">常時公開する</label>
        </div>

        <button type="submit">登録</button>
        <a href="{{ route('admin.show.curriculum.list') }}">一覧に戻る</a>
    </form>

    <hr>

</body>
</html>