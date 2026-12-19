<?php

declare(strict_types=1);

use App\Enums\GalleryType;
use App\Enums\TaxonomyType;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\GalleryPhotoController;
use App\Http\Controllers\GalleryVideoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::impersonate();

Route::get('/', HomeController::class)
    ->name('home');
Route::get('pages/{slug}', PageController::class)
    ->where('slug', '[a-z0-9-]+')
    ->name('pages.show');
Route::get('announcements/{slug}', AnnouncementController::class)
    ->where('slug', '[a-z0-9-]+')
    ->name('announcements.show');
Route::get('contact', ContactController::class)
    ->name('contact');

Route::get('news/category/{slug}', CategoryController::class)
    ->where('slug', '[a-z0-9-]+')
    ->setDefaults([
        'component' => 'news/category',
        'type' => TaxonomyType::News,
    ])
    ->name('news.category');
Route::get('documents/category/{slug}', CategoryController::class)
    ->where('slug', '[a-z0-9-]+')
    ->setDefaults([
        'component' => 'documents/category',
        'type' => TaxonomyType::Documents,
    ])
    ->name('documents.category');
Route::get('gallery/photos/category/{slug}', CategoryController::class)
    ->where('slug', '[a-z0-9-]+')
    ->setDefaults([
        'component' => 'gallery/photos/category',
        'type' => TaxonomyType::Gallery,
        'gallery' => GalleryType::Photos,
    ])
    ->name('gallery.photos.category');
Route::get('gallery/videos/category/{slug}', CategoryController::class)
    ->where('slug', '[a-z0-9-]+')
    ->setDefaults([
        'component' => 'gallery/videos/category',
        'type' => TaxonomyType::Gallery,
        'gallery' => GalleryType::Videos,
    ])
    ->name('gallery.videos.category');

Route::controller(NewsController::class)->group(function () {
    Route::get('news', 'index')
        ->name('news.index');
    Route::get('news/{slug}', 'show')
        ->where('slug', '[a-z0-9-]+')
        ->name('news.show');
});

Route::controller(DocumentController::class)->group(function () {
    Route::get('documents', 'index')
        ->name('documents.index');
    Route::get('documents/{slug}', 'show')
        ->where('slug', '[a-z0-9-]+')
        ->name('documents.show');
});

Route::controller(GalleryPhotoController::class)->group(function () {
    Route::get('gallery/photos', 'index')
        ->name('gallery.photos.index');
    Route::get('gallery/photos/{slug}', 'show')
        ->where('slug', '[a-z0-9-]+')
        ->name('gallery.photos.show');
});

Route::controller(GalleryVideoController::class)->group(function () {
    Route::get('gallery/videos', 'index')
        ->name('gallery.videos.index');
    Route::get('gallery/videos/{slug}', 'show')
        ->where('slug', '[a-z0-9-]+')
        ->name('gallery.videos.show');
});
