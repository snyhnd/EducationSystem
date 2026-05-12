<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CurriculumController;
use App\Http\Controllers\Admin\DeliveryController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\ArticleController;


// ... (既存の Route::get('/') はそのまま)

// 管理画面ルーティングの定義
Route::prefix('admin')->name('admin.')->group(function () {
    
    // 授業/カリキュラム管理
    
    // トップページ
    Route::get('/top', [CurriculumController::class, 'showTop'])->name('show.top');
    
    //授業一覧画面
    Route::get('/curriculum_list', [CurriculumController::class, 'showCurriculumList'])->name('show.curriculum.list');
    
    // 授業新規登録画面
    Route::get('/curriculum_create', [CurriculumController::class, 'showCurriculumCreate'])->name('show.curriculum.create');
    
    // 授業編集画面
    Route::get('/curriculum_edit/{id}', [CurriculumController::class, 'showCurriculumEdit'])->name('show.curriculum.edit');
    
    // 配信日時設定画面
    Route::get('/delivery_edit/{id}', [DeliveryController::class, 'showDeliveryEdit'])->name('show.delivery.edit');
    
    //  登録・更新・削除の処理用ルーティング（CRUD）
    Route::post('/curriculum_create', [CurriculumController::class, 'store'])->name('store.curriculum');
    Route::post('/curriculum_update/{id}', [CurriculumController::class, 'update'])->name('update.curriculum');
    Route::post('/curriculum_delete/{id}', [CurriculumController::class, 'destroy'])->name('destroy.curriculum');
    Route::post('/delivery_update/{id}', [DeliveryController::class, 'update'])->name('update.delivery');
    
    
    // -------------------------------------------------------------
    // お知らせ管理
    // -------------------------------------------------------------
    // 一覧
    Route::get('/article_list', [ArticleController::class, 'showArticleList'])->name('show.article.list');
    // 新規登録画面
    Route::get('/article_create', [ArticleController::class, 'showArticleCreate'])->name('show.article.create');
    // 編集画面
    Route::get('/article_edit/{id}', [ArticleController::class, 'showArticleEdit'])->name('show.article.edit');
    
    // ★ 登録・更新・削除の処理用ルーティング
    Route::post('/article_create', [ArticleController::class, 'store'])->name('store.article');
    Route::post('/article_update/{id}', [ArticleController::class, 'update'])->name('update.article');
    Route::post('/article_delete/{id}', [ArticleController::class, 'destroy'])->name('destroy.article');
    
    
    // -------------------------------------------------------------
    // バナー管理
    // -------------------------------------------------------------
    // 設定画面
    Route::get('/banner_edit', [BannerController::class, 'showBannerEdit'])->name('show.banner.edit');
    
    //  登録・更新・削除の処理用ルーティング
    Route::post('/banner_update', [BannerController::class, 'update'])->name('update.banner');
    Route::post('/banner_delete', [BannerController::class, 'destroy'])->name('destroy.banner');
});

