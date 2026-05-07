<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Curriculum;

class DeliveryController extends Controller
{
    public function showDeliveryEdit($id)
    {
        // 授業データと、それに紐づく配信時間を一気に取得
        $curriculum = Curriculum::with('deliveryTimes')->findOrFail($id);
        
        return view('admin.delivery', compact('curriculum', 'id'));
    }

    public function update(Request $request, $id)
    {
        // 対象の授業を確認
        $curriculum = Curriculum::findOrFail($id);

        // この授業に紐づいている既存の配信日時を一旦すべて削除
        $curriculum->deliveryTimes()->delete();

        // 画面から送られてきた複数の配信日時をループで保存
        // $request->deliveries は Blade側の <input name="deliveries[0][from_date]"> と対応
        if ($request->has('deliveries')) {
            foreach ($request->deliveries as $item) {
                // 日付と時間を結合してDBの形式（Y-m-d H:i:s）に整える
                $deliveryFrom = $item['from_date'] . ' ' . $item['from_time'];
                $deliveryTo   = $item['to_date'] . ' ' . $item['to_time'];

                // 新しく保存
                $curriculum->deliveryTimes()->create([
                    'delivery_from' => $deliveryFrom,
                    'delivery_to'   => $deliveryTo,
                ]);
            }
        }

        // 一覧画面に戻る
        return redirect()->route('admin.show.curriculum.list')
                        ->with('success', '配信日時を更新しました。');
    }
}