<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>配信日時設定 - {{ $curriculum->title }}</title>
</head>
<body>

    <div>
        <a href="{{ route('admin.show.curriculum.list') }}" class="nav-btn">授業管理</a>
    </div>

    {{-- 戻るリンク --}}
    <p><a href="{{ route('admin.show.curriculum.list') }}">←戻る</a></p>

    <h1>配信日時設定</h1>

    {{-- 授業タイトル --}}
    <h3>{{ $curriculum->title }}</h3>

    <form action="{{ route('admin.update.delivery', $id) }}" method="POST">
        @csrf
        
        <div id="delivery-container">
            {{-- 既存の配信時間を表示） --}}
            @forelse ($curriculum->deliveryTimes as $index => $dt)
                <div class="input-row">
                    {{-- 日時を日付と時間に分けて表示（DBのフォーマットに合わせて調整してください） --}}
                    <input type="date" name="deliveries[{{ $index }}][from_date]" value="{{ \Carbon\Carbon::parse($dt->delivery_from)->format('Y-m-d') }}">
                    <input type="time" name="deliveries[{{ $index }}][from_time]" value="{{ \Carbon\Carbon::parse($dt->delivery_from)->format('H:i') }}">
                    〜
                    <input type="date" name="deliveries[{{ $index }}][to_date]" value="{{ \Carbon\Carbon::parse($dt->delivery_to)->format('Y-m-d') }}">
                    <input type="time" name="deliveries[{{ $index }}][to_time]" value="{{ \Carbon\Carbon::parse($dt->delivery_to)->format('H:i') }}">
                    
                    <button type="button" class="btn-delete" onclick="this.parentElement.remove()">－</button>
                </div>
            @empty
                {{-- データがない場合の初期行 --}}
                <div class="input-row">
                    <input type="date" name="deliveries[0][from_date]">
                    <input type="time" name="deliveries[0][from_time]">
                    〜
                    <input type="date" name="deliveries[0][to_date]">
                    <input type="time" name="deliveries[0][to_time]">
                </div>
            @endforelse
        </div>

        {{-- 行追加ボタン --}}
        <div style="margin-top: 20px;">
            <button type="button" class="btn-add" id="add-row">+</button>
        </div>

        {{-- 登録ボタン --}}
        <div style="text-align: center; margin-top: 30px;">
            <button type="submit" style="padding: 10px 40px; background: #666; color: white; border: none;">登録</button>
        </div>
    </form>

    <script>
        // 行追加のJavaScript
        let rowIdx = {{ $curriculum->deliveryTimes->count() ?: 1 }};
        document.getElementById('add-row').addEventListener('click', function() {
            const container = document.getElementById('delivery-container');
            const newRow = document.createElement('div');
            newRow.className = 'input-row';
            newRow.innerHTML = `
                <input type="date" name="deliveries[${rowIdx}][from_date]">
                <input type="time" name="deliveries[${rowIdx}][from_time]">
                〜
                <input type="date" name="deliveries[${rowIdx}][to_date]">
                <input type="time" name="deliveries[${rowIdx}][to_time]">
                <button type="button" class="btn-delete" onclick="this.parentElement.remove()">－</button>
            `;
            container.appendChild(newRow);
            rowIdx++;
        });
    </script>

</body>
</html>