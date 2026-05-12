<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>管理画面 - 授業編集</title>
</head>
<body>
    <h1>管理画面 - 授業編集 (ID: {{ $curriculum->id }})</h1>
    
    {{-- エラーメッセージ表示（新規登録画面と同じ） --}}
    @if ($errors->any())
        <div style="color: red; border: 1px solid red; padding: 10px; margin-bottom: 20px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <form action="{{ route('admin.update.curriculum', $curriculum->id) }}" method="POST" enctype="multipart/form-data">
        @csrf {{-- セキュリティ保護のためのトークン --}}
        {{-- ★★★ 更新処理であることを明示するために必要 ★★★ --}}
        @method('POST') 

        {{-- value属性に既存データを表示（old()でバリデーションエラー時の入力を保持） --}}
        <div>
            <label for="title">授業タイトル:</label>
            {{-- ★★★ 既存データとold()を併用 ★★★ --}}
            <input type="text" id="title" name="title" value="{{ old('title', $curriculum->title) }}" required>
        </div>

        <div>
            <label for="grade_id">学年:</label>
            <select id="grade_id" name="grade_id" required>
                @foreach ($grades as $grade)
                    {{-- ★★★ 選択中の学年IDに 'selected' を付与 ★★★ --}}
                    <option value="{{ $grade->id }}" 
                        {{ old('grade_id', $curriculum->grade_id) == $grade->id ? 'selected' : '' }}>
                        {{ $grade->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="description">説明文:</label>
            {{-- ★★★ テキストエリアはvalueではなくタグの間に記述 ★★★ --}}
            <textarea id="description" name="description" rows="4">{{ old('description', $curriculum->description) }}</textarea>
        </div>
        
        <div>
            <p>現在のサムネイル:</p>
            @if ($curriculum->thumbnail)
                <img src="{{ asset($curriculum->thumbnail) }}" alt="現在のサムネイル" style="max-width: 150px; height: auto; display: block; margin-bottom: 10px;">
            @else
                <p>サムネイル画像は登録されていません。</p>
            @endif
        </div>
        
        <div>
            <label for="thumbnail">新しいサムネイル画像 (変更する場合のみ選択):</label>
            <input type="file" id="thumbnail" name="thumbnail" accept="image/*">
            <small>※ 既存の画像を上書きします。</small>
        </div>
        
        <div>
            <label for="video_url">動画URL:</label>
            <input type="url" id="video_url" name="video_url" value="{{ old('video_url', $curriculum->video_url) }}" required>
        </div>

        <div>
            {{-- ★★★ チェックボックスは'checked'属性で判定 ★★★ --}}
            <input type="checkbox" id="alway_delivery_flg" name="alway_delivery_flg" value="1"
                {{ old('alway_delivery_flg', $curriculum->alway_delivery_flg) == 1 ? 'checked' : '' }}>
            <label for="alway_delivery_flg">常時公開する</label>
        </div>

        <button type="submit">更新</button>
        <a href="{{ route('admin.show.curriculum.list') }}">一覧に戻る</a>
        </form>

        {{-- ★★★ ここから、更新フォームの外に削除フォームを配置 ★★★ --}}
        <form action="{{ route('admin.destroy.curriculum', $curriculum->id) }}" method="POST" style="display: inline; margin-left: 20px;" 
        onsubmit="return confirm('警告！この授業を完全に削除します。よろしいですか？');">
            @csrf
            @method('POST') 
            <button type="submit" style="background-color: darkred; color: white;">削除（物理削除）</button>
        </form>
        {{-- ★★★ ここまで ★★★ --}}
    </form>

    <hr>

</body>
</html>