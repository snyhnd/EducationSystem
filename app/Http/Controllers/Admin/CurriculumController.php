<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grade;      // Grade モデルを使用
use App\Models\Curriculum; // Curriculum モデルを使用
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // トランザクション用
use Illuminate\Support\Facades\Storage; // ファイル操作用
use Illuminate\Support\Facades\Validator; // バリデーション用
use Illuminate\Validation\Rule;           // バリデーション用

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
    public function store(Request $request)
    {
        //-----------------------------
        //バリデーションルール定義と実行
        //-----------------------------
        $rules = [
            'title'             => ['required','string','max:255'],
            'grade_id'          => ['required','integer'],
            'description'       => ['nullable', 'string'],
            'thumbnail'         => ['required', 'file', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
            'video_url'         => ['required', 'url', 'max:255'],
            'alway_delivery_flg'=> ['nullable', 'boolean'],
        ];

        $messages = [
            // --- 授業タイトル (title) ---
            'title.required'    => '授業タイトルは、必ず入力してください。',
            'title.string'      => '授業タイトルは、文字列で入力してください。',
            'title.max'         => '授業タイトルは、:max 文字以内で入力してください。',

            // --- 学年 (grade_id) ---
            'grade_id.required' => '授業の対象となる学年を必ず選択してください。',
            'grade_id.integer'  => '学年の値が不正です。',
            'grade_id.exists'   => '選択された学年は存在しません。正しい学年を選択してください。',

            // --- 説明文 (description) ---
            'description.string'=> '説明文は、文字列で入力してください。',

            // --- サムネイル画像 (thumbnail) ---
            'thumbnail.required'=> '授業のサムネイル画像を必ず選択してください。',
            'thumbnail.file'    => 'サムネイルとしてファイルを選択してください。',
            'thumbnail.image'   => '選択されたファイルは有効な画像形式ではありません。',
            'thumbnail.mimes'   => '画像ファイルは、JPEG, PNG, JPG のいずれかの形式でアップロードしてください。',
            'thumbnail.max'     => '画像ファイルのサイズは、:max KB（2MB）以下にしてください。',
            
            // --- 動画URL (video_url) ---
            'video_url.required'=> '動画URLは、必ず入力してください。',
            'video_url.url'     => '有効なURL形式で入力してください。（例：https://www.youtube.com/...）',
            'video_url.max'     => '動画URLは、:max 文字以内で入力してください。',

            // --- 常時公開フラグ (alway_delivery_flg) ---
            'alway_delivery_flg.boolean' => '公開フラグの値が不正です。',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            // バリデーション失敗: フォームに戻り、エラーメッセージを表示
            return redirect()->back()->withErrors($validator)->withInput();
        }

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
                // ファイル名を取得し、仕様に従い保存
                $file = $request->file('thumbnail');
                $originalName = $file->getClientOriginalName(); // ファイル名を取得
                
                // storage/app/public/images/thumbnail に保存
                $path = $file->storeAs('public/images/thumbnail', $originalName); 
                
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
                'thumbnail'      => $dbPath ?? null, // 3.で保存したパス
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
        // 編集対象の授業データを取得 (IDが見つからない場合は自動的に404エラーになる)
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
    public function update(Request $request, $id)
    {
        // 既存の授業データを取得
        $curriculum = Curriculum::findOrFail($id);
        
        // -----------------------------------------------------------------
        // バリデーションルールの定義
        // -----------------------------------------------------------------
        $rules = [
            'title'             => ['required', 'string', 'max:255'],
            'grade_id'          => ['required', 'integer', Rule::exists('grades', 'id')],
            'description'       => ['nullable', 'string'],
            'thumbnail'         => ['nullable', 'file', 'image', 'mimes:jpeg,png,jpg', 'max:2048'], 
            'video_url'         => ['required', 'url', 'max:255'],
            'alway_delivery_flg' => ['nullable', 'boolean'],
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // -----------------------------------------------------------------
        // トランザクション処理の開始
        // -----------------------------------------------------------------
        try {
            DB::beginTransaction();

            $dbPath = $curriculum->thumbnail; // 既存のパスを初期値としてセット

            // -------------------------------------------------------------
            // サムネイル画像の更新処理 (ファイルがアップロードされた場合のみ実行)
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
                $originalName = $file->getClientOriginalName();
                $path = $file->storeAs('public/images/thumbnail', $originalName);
                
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
                'thumbnail'           => $dbPath, // 更新されたパスまたは既存のパス
                'video_url'           => $request->video_url,
                // alway_delivery_flg がない場合は 0 にする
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
        // 対象の授業データを取得（データがない場合は404）
        $curriculum = Curriculum::findOrFail($id);
        
        // サーバー上のサムネイルファイルを削除
        if ($curriculum->thumbnail) {
            $path = str_replace('/storage/', 'public/', $curriculum->thumbnail);
            // Storage::delete() でファイルをディスクから完全に削除
            Storage::delete($path);
        }

        // データベースからレコードを完全に削除（物理削除）
        $curriculum->delete(); 
        
        return redirect()->route('admin.show.curriculum.list')->with('success', '授業ID:' . $id . ' を完全に削除しました。');
    }

}
