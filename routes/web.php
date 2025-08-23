<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/',[Controller::class, 'show_home_page'])->name('home');

Route::get('/action',[Controller::class, 'showaction'])->name('action');

Route::get('/romance',[Controller::class, 'showromance'])->name('romance');

Route::get('/adventure',[Controller::class, 'showadventure'])->name('adventure');

Route::get('/comedy',[Controller::class, 'showcomedy'])->name('comedy');

Route::get('/horror',[Controller::class, 'showhorror'])->name('horror');

Route::get('/fantasy',[Controller::class, 'showfantasy'])->name('fantasy');

Route::get('/manga/{id}', [Controller::class, 'showManga'])->name('manga.show');

//search route
Route::get('/search', [Controller::class, 'search'])->name('search');  



// // sort chapters by date
// Route::get('/chapters/sortD', [Controller::class, 'sortChaptersByDesc'])->name('chapters.sortD');
// Route::get('/chapters/sortA', [Controller::class, 'sortChaptersByAsc'])->name('chapters.sortA');