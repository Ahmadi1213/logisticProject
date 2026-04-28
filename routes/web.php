<?php

use App\Http\Controllers\AttachmentCategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LetterController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReferenceDepartmentController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\LetterArchiveController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UniversityController;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UnitMeasureController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\WarehouseController;




use Illuminate\Support\Facades\Route;

use Illuminate\Http\Request;


Route::get('/', function () {

    $message = \App\Models\Message::inRandomOrder()->first();
    return view('welcome',compact('message'));
});

Route::get('/home', function () {
    return view('layout.app');
});

Route::get('/app2', function () {
    return view('layout.app2');
});

//my routes
Route::resource('universities', UniversityController::class);
Route::resource('faculties', FacultyController::class);
Route::resource('departments', DepartmentController::class);
Route::resource('categories', CategoryController::class);
Route::resource('unit_measures', UnitMeasureController::class);
Route::resource('items', ItemController::class);
Route::resource('suppliers', SupplierController::class);
Route::resource('warehouses', WarehouseController::class);
Route::resource('purchases', PurchaseController::class);



















// Route::get('/dashboard', function () {
//     // return view('dashboard');
//     return view('home');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Route::get('/dashboard',[HomeController::class,'index'])->name('dashboard');
    // Route::resource('messages',MessageController::class);
    // Route::resource('letters',LetterController::class);
    Route::resource('attachment_categories',AttachmentCategoryController::class);
    // Route::resource('reference_departments',ReferenceDepartmentController::class);
    // Route::resource('roles', RoleController::class);

    // Route::middleware(['permission:letter-list'])->group(function () {
    //     Route::get('letters', [LetterController::class, 'index'])->name('letters.index');
    // });


    // Route::resource('letters', LetterController::class)
    //     ->middleware([
    //         'permission:letter-list' => ['index'],
    //         'permission:letter-create' => ['create', 'store'],
    //         'permission:letter-show' => ['show'],
    //         'permission:letter-edit' => ['edit', 'update'],
    //         'permission:letter-delete' => ['destroy'],
    //     ]);

    Route::middleware(['permission:dashboard-list'])->get('/dashboard', [HomeController::class, 'index'])->name('dashboard');



    Route::middleware(['permission:letter-list'])->get('letters', [LetterController::class, 'index'])->name('letters.index');
    Route::middleware(['permission:letter-create'])->get('letters/create', [LetterController::class, 'create'])->name('letters.create');
    Route::middleware(['permission:letter-create'])->post('letters', [LetterController::class, 'store'])->name('letters.store');
    Route::middleware(['permission:letter-show'])->get('letters/{letter}', [LetterController::class, 'show'])->name('letters.show');
    Route::middleware(['permission:letter-edit'])->get('letters/{letter}/edit', [LetterController::class, 'edit'])->name('letters.edit');
    Route::middleware(['permission:letter-edit'])->put('letters/{letter}', [LetterController::class, 'update'])->name('letters.update');
    Route::middleware(['permission:letter-delete'])->delete('letters/{letter}', [LetterController::class, 'destroy'])->name('letters.destroy');
    Route::middleware(['permission:letter-display'])->get('letterBrowse/{id}/{path?}', [LetterController::class, 'browse'])->name('letters.browse')->where('path', '(.*)');
    Route::middleware(['permission:letter-download'])->get('letterDownload/{id}/{path?}', [LetterController::class, 'download'])->name('letters.download')->where('path', '(.*)');
    Route::get('deispalyImage/{file}', function($request){
        return view('letters.displayImage',compact('request'));
    });


    Route::middleware(['permission:role-list'])->get('roles', [RoleController::class, 'index'])->name('roles.index');
    Route::middleware(['permission:role-create'])->get('roles/create', [RoleController::class, 'create'])->name('roles.create');
    Route::middleware(['permission:role-create'])->post('roles', [RoleController::class, 'store'])->name('roles.store');
    Route::middleware(['permission:role-show'])->get('roles/{role}', [RoleController::class, 'show'])->name('roles.show');
    Route::middleware(['permission:role-edit'])->get('roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit');
    Route::middleware(['permission:role-edit'])->put('roles/{role}', [RoleController::class, 'update'])->name('roles.update');
    Route::middleware(['permission:role-delete'])->delete('roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');


    Route::middleware(['permission:message-list'])->get('messages', [MessageController::class, 'index'])->name('messages.index');
    Route::middleware(['permission:message-create'])->get('messages/create', [MessageController::class, 'create'])->name('messages.create');
    Route::middleware(['permission:message-create'])->post('messages', [MessageController::class, 'store'])->name('messages.store');
    Route::middleware(['permission:message-show'])->get('messages/{message}', [MessageController::class, 'show'])->name('messages.show');
    Route::middleware(['permission:message-edit'])->get('messages/{message}/edit', [MessageController::class, 'edit'])->name('messages.edit');
    Route::middleware(['permission:message-edit'])->put('messages/{message}', [MessageController::class, 'update'])->name('messages.update');
    Route::middleware(['permission:message-delete'])->delete('messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');

    Route::middleware(['permission:referenceDepartment-list'])->get('reference_departments', [ReferenceDepartmentController::class, 'index'])->name('reference_departments.index');
    Route::middleware(['permission:referenceDepartment-create'])->get('reference_departments/create', [ReferenceDepartmentController::class, 'create'])->name('reference_departments.create');
    Route::middleware(['permission:referenceDepartment-create'])->post('reference_departments', [ReferenceDepartmentController::class, 'store'])->name('reference_departments.store');
    Route::middleware(['permission:referenceDepartment-show'])->get('reference_departments/{reference_department}', [ReferenceDepartmentController::class, 'show'])->name('reference_departments.show');
    Route::middleware(['permission:referenceDepartment-edit'])->get('reference_departments/{reference_department}/edit', [ReferenceDepartmentController::class, 'edit'])->name('reference_departments.edit');
    Route::middleware(['permission:referenceDepartment-edit'])->put('reference_departments/{reference_department}', [ReferenceDepartmentController::class, 'update'])->name('reference_departments.update');
    Route::middleware(['permission:referenceDepartment-delete'])->delete('reference_departments/{reference_department}', [ReferenceDepartmentController::class, 'destroy'])->name('reference_departments.destroy');


    Route::middleware(['permission:user-list'])->get('users', [UserController::class, 'index'])->name('users.index');
    Route::middleware(['permission:user-create'])->get('users/create', [UserController::class, 'create'])->name('users.create');
    Route::middleware(['permission:user-create'])->post('users/store', [UserController::class, 'store'])->name('users.store');
    Route::middleware(['permission:user-edit'])->get('users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::middleware(['permission:user-edit'])->put('users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::middleware(['permission:user-delete'])->delete('users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
        
        
        
   
    

    

});

// Route::get('letterBrowse/{id}/{path?}', ['as' => 'letters.browse', 'uses' => 'App\Http\Controllers\LetterController@browse'])->where('path', '(.*)');
// Route::get('letterDownload/{id}/{path?}', ['as' => 'letters.download', 'uses' => 'App\Http\Controllers\LetterController@download'])->where('path', '(.*)');




// Route::get('deispalyImage/{file}', function($request){
//     // dd($request);

//     return view('letters.displayImage',compact('request'));


// });




//Backup Routes
Route::get('/showBackups', [BackupController::class, 'showBackups'])->name('showBackups');
// ->middleware('can:view-Backups');
Route::post('/createBackup', [BackupController::class, 'createBackup'])->name('admin.createBackup');
// ->middleware('can:create-Backups');
Route::post('/createBackupAuto', [BackupController::class, 'createBackupAuto'])->name('createBackupAuto')
->middleware('can:create-Backups');
Route::post('/uploadBackup', [BackupController::class, 'uploadBackup'])->name('admin.uploadBackup');
// ->middleware('can:create-Backups');
Route::get('/admin/backupdownload/{file}', [BackupController::class, 'backupdownload'])->name('admin.backupdownload');
// ->middleware('can:create-Backups');
Route::delete('/admin/backupdelete/{file}', [BackupController::class, 'backupdelete'])->name('admin.backupdelete');
// ->middleware('can:delete-Backups');
Route::post('/admin/backuprestore/{file}', [BackupController::class, 'backuprestore'])->name('admin.backuprestore');
// ->middleware('can:create-Backups');



Route::get('/scaned-file', function() {
    $files = glob(public_path('scaned_file/*')); // دریافت تمام فایل‌ها در پوشه scaned_file
    return response()->json($files);
});


Route::get('/scaned-file/{filename}', function ($filename) {
    $filePath = public_path('scaned_file/' . $filename);
    
    // بررسی وجود فایل
    if (file_exists($filePath)) {
        return response()->download($filePath);
    } else {
        return response()->json(['error' => 'File not found'], 404);
    }
});



//ZIP Archive

// Route::prefix('lett')->group(function () {
//     Route::get('/download', [LetterArchiveController::class, 'downloadLetters'])->name('lett.download');
//     Route::get('/restore', [LetterArchiveController::class, 'showRestoreForm'])->name('lett.restore.form');
//     Route::post('/restore', [LetterArchiveController::class, 'restoreLetters'])->name('lett.restore');
//     Route::get('/backups', [LetterArchiveController::class, 'listBackups'])->name('lett.backups');
// });

Route::prefix('lett')->group(function () {
    Route::middleware(['permission:fileBackup-list'])->get('/backups', [LetterArchiveController::class, 'listBackups'])->name('lett.backups');
    Route::middleware(['permission:fileBackup-download'])->get('/download', [LetterArchiveController::class, 'downloadLetters'])->name('lett.download');
    Route::middleware(['permission:fileBackup-restore'])->get('/restore', [LetterArchiveController::class, 'showRestoreForm'])->name('lett.restore.form');
    Route::middleware(['permission:fileBackup-restore'])->post('/restore', [LetterArchiveController::class, 'restoreLetters'])->name('lett.restore');
    Route::middleware(['permission:fileBackup-upload'])->post('/upload', [LetterArchiveController::class, 'uploadBackup'])->name('lett.upload');
    Route::middleware(['permission:fileBackup-delete'])->delete('/delete/{id}', [LetterArchiveController::class, 'deleteBackup'])->name('lett.delete');
});



//User routes

// Route::get('users',[UserController::class, 'index'])->name('users.index');
// Route::get('users/create',[UserController::class, 'create'])->name('users.create');
// Route::post('users/store',[UserController::class, 'store'])->name('users.store');
// Route::get('users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
// Route::put('users/{id}', [UserController::class, 'update'])->name('users.update');
// Route::delete('users/{id}', [UserController::class, 'destroy'])->name('users.destroy');


// Route::fallback(function () {
//     return response()->view('errors.404', [], 404);
// });


require __DIR__.'/auth.php';
