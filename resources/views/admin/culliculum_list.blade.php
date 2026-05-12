<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>管理画面 - 授業一覧</title>
</head>
<body>
    <h1>管理画面 - 授業一覧</h1>

    @if (session('success'))
        <div style="color: green; border: 1px solid green; padding: 10px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif
    
    @if (session('error'))
        <div style="color: red; border: 1px solid red; padding: 10px; margin-bottom: 20px;">
            {{ session('error') }}
        </div>
    @endif

    
    <h3>学年一覧 (サイドバー用)</h3>
    <ul>
        @foreach ($grades as $grade)
            <li>
                <a href="{{ route('admin.show.curriculum.list', ['grade_id' => $grade->id]) }}">
                    {{ $grade->name }} @if($grade->id == $selectedGradeId) (選択中) @endif
                </a>
            </li>
        @endforeach
    </ul>

    <h3>選択中の学年: {{ $selectedGrade->name ?? '不明な学年' }}</h3>

    <h2>授業一覧 ({{ $selectedGrade->name ?? '不明な学年' }})</h2>
    @forelse ($curriculums as $curriculum)
        <div>
            @if ($curriculum->thumbnail)
                {{-- DBに保存されたパス（/storage/images/thumbnail/xxx.jpg）をimgタグのsrcに指定 --}}
                <img src="{{ asset($curriculum->thumbnail) }}" alt="{{ $curriculum->title }}のサムネイル" style="max-width: 150px; height: auto; display: block; margin-bottom: 5px;">
            @endif
            <h4>ID: {{ $curriculum->id }} - {{ $curriculum->title }}</h4>
            <p>説明: {{ Str::limit($curriculum->description, 50) }}</p>
            <p>常時公開フラグ: {{ $curriculum->alway_delivery_flg == 1 ? 'ON' : 'OFF' }}</p>

            <div style="margin-top: 10px; margin-bottom: 10px;">
                {{-- 授業内容編集へのリンク --}}
                <a href="{{ route('admin.show.curriculum.edit', ['id' => $curriculum->id]) }}">
                授業内容を編集
                </a>

                {{-- 配信日時設定へのリンク --}}
                <a href="{{ route('admin.show.delivery.edit', ['id' => $curriculum->id]) }}">
                    配信日時を設定
                </a>
            </div>

            <h5>配信期間:</h5>
            @forelse ($curriculum->deliveryTimes as $dt)
                <p>
                    {{ $dt->delivery_from }} から {{ $dt->delivery_to }} まで 
                    <a href="#">[配信日時編集]</a>
                </p>
            @empty
                <p>※配信期間の設定はありません。</p>
            @endforelse
            
            <hr>
        </div>
    @empty
        <p>この学年には、まだ授業が登録されていません。</p>
    @endforelse

</body>
</html>