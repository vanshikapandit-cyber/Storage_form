<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\StorageController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
// this is for the testing route 
  Route::get('/storage/test-upload', function () {
    return view('storage.test-upload');
})->name('storage.test-upload');

 

//-------------show forms-------------------------------------------------------------------------------------
Route::get('/storage/dropbox',[StorageController::class,'dropboxForm'])->name('storage.dropbox.form');
Route::get('storage/google-drive',[StorageController::class,'googleDriveForm'])->name('storage.google-drive.form');
Route::get('/storage/aws',[StorageController::class,'awsForm'])->name('storage.aws.form');
Route::get('/storage/microsoft-onedrive',[StorageController::class,'oneDriveForm'])->name('storage.microsoft-onedrive.form');
Route::get('/storage/microsoft-sharepoint',[StorageController::class,'sharePointForm'])->name('storage.microsoft-sharepoint.form');
Route::get('/storage/sftp',[StorageController::class,'sftpForm'])->name('storage.sftp.form');
Route::get('/storage/zoho-work',[StorageController::class,'zohoForm'])->name('storage.zoho.form');
//-------------------------post routes----------------------------------------------------------
Route::post('/storage/google-drive',[StorageController::class,'storeGoogleDrive'])->name('storage.google-drive.store');
Route::post('/storage/dropbox',[StorageController::class,'storeDropbox'])->name('storage.dropbox.store');
Route::post('/storage/aws',[StorageController::class,'storeAws'])->name('storage.aws.store');
Route::post('/storage/sftp',[StorageController::class,'storeSftp'])->name('storage.sftp.store');
Route::post('/storage/microsoft-onedrive',[StorageController::class,'storeOneDrive'])->name('storage.onedrive.store');
Route::post('/storage/microsoft-sharepoint',[StorageController::class,'storeSharePoint'])->name('storage.microsoft-sharepoint.store');
Route::post('/storage/zoho-work',[StorageController::class,'storeZoho'])->name('storage.zoho.store');