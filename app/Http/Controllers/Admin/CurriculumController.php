<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grade;      // Grade モデルを使用
use App\Models\Curriculum; // Curriculum モデルを使用
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // トランザクション用
use Illuminate\Support\Facades\Storage; // ファイル操作用
use App\Http\Requests\Admin\CurriculumStoreRequest; //バリデーション用
use App\Http\Requests\Admin\CurriculumUpdateRequest; //バリデーション用

class CurriculumController extends Controller
{
    /**
    * 授業一覧画面を表示する
    */
    public function showCurriculumList(Request $request)
    {
        // 全ての学年データを取得 (サイドバー表示用)
        $grades = Grade::all();

        // 表示対象の学年IDを決定
        // URLパラメータ 'grade_id' があればそれを使い、なければID=1 (小学校1年生)をデフォルトとする
        $selectedGradeId = $request->query('grade_id', 1);

        // 選択された学年のカラムを取得
        $selectedGrade = Grade::find($selectedGradeId);
        
        // 選択された学年に紐づくカリキュラム（授業）データを取得
        // with('deliveryTimes') で配信期間データも同時に取得
        $curriculums = Curriculum::where('grade_id', $selectedGradeId)->with('deliveryTimes')->get();

        // 画面に渡すデータ
        $data = [
            'grades' => $grades,             // 全学年データ
            'selectedGrade' => $selectedGrade, // 選択されている学年データ
            'curriculums' => $curriculums,   // 取得した授業データ
            'selectedGradeId' => $selectedGradeId, // 選択されている学年ID
        ];

        // 授業一覧Bladeファイルにデータを渡して表示
        return view('admin.culliculum_list', $data);
    }
    
    
    /**
    * 新規登録画面を表示する
    */
    public function showCurriculumCreate() {
        // 全ての学年データを取得 (選択肢用)
        $grades = Grade::all();

        $data = [
            'grades' => $grades,
        ];

        // 授業新規登録Bladeファイルにデータを渡して表示
        return view('admin.culliculum_create', $data);
    }

    /**
     * 授業データをDBに保存する (store)
     */
    public function store(CurriculumStoreRequest $request) // ★ 引数を Request から CurriculumStoreRequest に変更
    {
        //-----------------------------
        //バリデーションは CurriculumStoreRequest で実施済み
        //-----------------------------

        // -------------------------------------
        // トランザクション処理の開始
        // -------------------------------------
        try {
            DB::beginTransaction();
            // -------------------------------------------------------------
            // サムネイル画像の保存処理
            // -------------------------------------------------------------
            $dbPath = null;
            if ($request->hasFile('thumbnail')) {
                $file = $request->file('thumbnail');
                $path = $file->store('public/images/thumbnail'); 
                
                // DBへは「/storage/images/thumbnail/ファイル名」形式で保存
                $dbPath = str_replace('public/', '/storage/', $path);
            }

            // -------------------------------------------------------------
            // 授業データをDBに保存
            // -------------------------------------------------------------
            Curriculum::create([
                'title'               => $request->title,
                'grade_id'            => $request->grade_id,
                'description'         => $request->description,
                'thumbnail'           => $dbPath ?? null, // 3.で保存したパス
                'video_url'           => $request->video_url,
                'alway_delivery_flg'  => $request->alway_delivery_flg ? 1 : 0, 
            ]);
            DB::commit(); // DBへの変更を確定
            // 一覧画面へリダイレクト
            return redirect()->route('admin.show.curriculum.list')->with('success', '授業を新規登録しました。');


        } catch (\Exception $e) {
            DB::rollBack(); 
            \Log::error("授業登録エラー: " . $e->getMessage());
            return redirect()->back()->withInput()->with('error', '画像の保存中にエラーが発生しました。'); 
        }
    }

    /**
     * 授業編集画面を表示する (showCurriculumEdit)
     */
    public function showCurriculumEdit($id)
    {
        // 編集対象の授業データを取得
        $curriculum = Curriculum::findOrFail($id); 
        
        // 登録フォームで選択肢として使うため、全学年データを取得
        $grades = Grade::all(); 

        $data = [
            'curriculum' => $curriculum, // 編集対象の授業データ
            'grades'     => $grades,     // 全学年データ
        ];

        // 授業編集Bladeファイルにデータを渡して表示
        return view('admin.culliculum_edit', $data);
    }

    /**
     * 授業データを更新する (update)
     */
    public function update(CurriculumUpdateRequest $request, $id)
    {
        // 既存の授業データを取得
        $curriculum = Curriculum::findOrFail($id);

        // -----------------------------------------------------------------
        // トランザクション処理の開始
        // -----------------------------------------------------------------
        try {
            DB::beginTransaction();

            $dbPath = $curriculum->thumbnail; // 既存のパスを初期値としてセット

            // -------------------------------------------------------------
            // サムネイル画像の更新処理
            // -------------------------------------------------------------
            if ($request->hasFile('thumbnail')) {
                // 古いファイルが存在すれば削除
                if ($curriculum->thumbnail) {
                    // DBに保存されているパスを public/ から始まるパスに変換
                    $oldPath = str_replace('/storage/', 'public/', $curriculum->thumbnail);
                    Storage::delete($oldPath);
                }

                // 新しいファイルを保存
                $file = $request->file('thumbnail');
                $path = $file->store('public/images/thumbnail');
                
                // DBに保存する新しいパスを更新
                $dbPath = str_replace('public/', '/storage/', $path);
            }

            // -------------------------------------------------------------
            // 授業データをDBに更新
            // -------------------------------------------------------------
            $curriculum->update([
                'title'               => $request->title,
                'grade_id'            => $request->grade_id,
                'description'         => $request->description,
                'thumbnail'           => $dbPath, 
                'video_url'           => $request->video_url,
                'alway_delivery_flg'  => $request->has('alway_delivery_flg') ? 1 : 0, 
            ]);

            DB::commit();

            return redirect()->route('admin.show.curriculum.list')->with('success', '授業ID:' . $id . ' を更新しました。');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error("授業更新エラー: " . $e->getMessage());
            return redirect()->back()->withInput()->with('error', '授業の更新中にエラーが発生しました。');
        }
    }

    /**
     * 授業データを削除
     */
    public function destroy($id)
    {
        // 対象の授業データを取得
        $curriculum = Curriculum::findOrFail($id);
        
        try {
            DB::beginTransaction(); // トランザクション開始

            // サーバー上のサムネイルファイルを削除
            if ($curriculum->thumbnail) {
                $path = str_replace('/storage/', 'public/', $curriculum->thumbnail);
                Storage::delete($path);
            }

            // データベースからレコードを完全に削除
            $curriculum->delete(); 
            
            DB::commit(); // 確定

            return redirect()->route('admin.show.curriculum.list')->with('success', '授業ID:' . $id . ' を完全に削除しました。');

        } catch (\Exception $e) {
            DB::rollBack(); // 途中で失敗したら、すべてを削除前の状態に戻す
            \Log::error("授業削除エラー: " . $e->getMessage());
            return redirect()->back()->with('error', '削除中にエラーが発生しました。');
        }
    }

}
