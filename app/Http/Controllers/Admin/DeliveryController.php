<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Curriculum;
use Illuminate\Support\Facades\DB;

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

        try {
        // トランザクション開始
        DB::transaction(function () use ($request, $curriculum) {
            // 既存の配信日時を一旦すべて削除
            $curriculum->deliveryTimes()->delete();

            // 画面から送られてきたデータをループで保存
            if ($request->has('deliveries')) {
                foreach ($request->deliveries as $item) {
                    $deliveryFrom = $item['from_date'] . ' ' . $item['from_time'];
                    $deliveryTo   = $item['to_date'] . ' ' . $item['to_time'];

                    $curriculum->deliveryTimes()->create([
                        'delivery_from' => $deliveryFrom,
                        'delivery_to'   => $deliveryTo,
                    ]);
                }
            }
        });

        return redirect()->route('admin.show.curriculum.list')
                        ->with('success', '配信日時を更新しました。');

        } catch (\Exception $e) {
            // エラーが起きた場合の処理
            return redirect()->back()
                            ->withInput()
                            ->with('error', '更新に失敗しました。');
        }
    }
}