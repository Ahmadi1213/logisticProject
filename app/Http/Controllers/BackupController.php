<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Artisan;
use ZipArchive;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;
use File;
// use Excel;
use App\Exports\GeneralExport;

class BackupController extends Controller
{

public function showBackups()
{
    $currentDateTime = Carbon::now()->format('H:i Y-m-d');

    $backupDisk = 'local';
    $backupPath = 'Laravel';

    $files = Storage::disk($backupDisk)->files($backupPath);
    // dd($files);

    $backups = [];
    foreach ($files as $file) {
        $size = Storage::disk($backupDisk)->size($file);
        $size_human = formatSizeUnits($size);
        $backups[] = [
            'name' => basename($file),
            'size' => $size_human,
            'last_modified' => Storage::disk($backupDisk)->lastModified($file),
            'path' => $file
        ];
    }

    // dd($backups);
    // مرتب سازی بک‌آپ‌ها بر اساس آخرین @lang('layout.Date') تغییر
    usort($backups, function ($a, $b) {
        return $b['last_modified'] <=> $a['last_modified'];
    });

    return view('admin.backup.show_backups', compact('backups', 'currentDateTime'));
}

    
    
    



public function createBackup(Request $request)
{
    
    // تعیین نام بکاپ با استفاده از زمان فعلی در صورتی که نامی وارد نشده باشد
    $backupName = $request->input('backup_name') ? $request->input('backup_name'). '.zip' : Carbon::now()->format('Y-m-d_H-i-s') . '.zip';
    
    // dd($backupName);
    DB::beginTransaction();
    try {
        // بررسی تعداد کل بکاپ‌های موجود
        $allBackups = Storage::disk('local')->files('db-dumps');
        sort($allBackups); // مرتب سازی مسیرهای فایل

        $totalBackups = count($allBackups);

        // اگر تعداد بکاپ‌ها بیشتر از ۳۰ باشد، قدیمی‌ترین بکاپ‌ها حذف شوند
        if ($totalBackups >= 60) {
            $backupsToDelete = $totalBackups - 60;
            for ($i = 0; $i < $backupsToDelete; $i++) {
                Storage::disk('local')->delete($allBackups[$i]);
            }
        }

        // اجرای دستور بکاپ با نام مشخص شده
        Artisan::call('backup:run', [
            '--only-db' => true,
            '--filename' => "db-dumps/{$backupName}"
        ]);

        DB::commit();

        // dd(435345);

        return redirect()->back()->with('success', __('layout.CSuccess'));

        // return redirect()->back()->with('status', __('layout.Backup') . ' ' . __('messages.SavedSuccessfully'));

    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()->with('error', __('layout.BackupError'));
    }
}



public function createBackupAuto(Request $request){

    // تعیین نام بکاپ با استفاده از زمان فعلی در صورتی که نامی وارد نشده باشد
    $backupName = $request->input('backup_name') ? $request->input('backup_name'). '.zip' : Carbon::now()->format('Y-m-d_H-i-s') . '.zip';

    DB::beginTransaction();
    try {
        // بررسی تعداد کل بکاپ‌های موجود
        $allBackups = Storage::disk('local')->files('db-dumps');
        sort($allBackups); // مرتب سازی مسیرهای فایل

        $totalBackups = count($allBackups);

        // اگر تعداد بکاپ‌ها بیشتر از ۳۰ باشد، قدیمی‌ترین بکاپ‌ها حذف شوند
        if ($totalBackups >= 60) {
            $backupsToDelete = $totalBackups - 60;
            for ($i = 0; $i < $backupsToDelete; $i++) {
                Storage::disk('local')->delete($allBackups[$i]);
            }
        }

        // اجرای دستور بکاپ با نام مشخص شده
        Artisan::call('backup:run', [
            '--only-db' => true,
            '--filename' => "db-dumps/{$backupName}"
        ]);

        DB::commit();

        // پاسخ موفقیت به درخواست Vue.js
        return response()->json([
            'success' => true,
            'message' => __('layout.Backup') . ' ' . __('messages.SavedSuccessfully'),
            'backupName' => $backupName,
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        // پاسخ خطا به درخواست Vue.js
        return response()->json([
            'success' => false,
            'message' => __('layout.BackupError'),
            'error' => $e->getMessage(),
        ], 500);
    }

}


    
         public function backupdownload($file)
    {
        $backupDisk = 'local';
        $backupPath = 'Laravel';
        $fullPath = "{$backupPath}/{$file}";

        if (!Storage::disk($backupDisk)->exists($fullPath)) {
            abort(404, 'File not found');
        }

        return Storage::disk($backupDisk)->download($fullPath);
    }
    
 public function uploadBackup(Request $request)
{
    $request->validate([
        'backup_name' => 'required|mimes:zip|max:2048',
    ], [
        'backup_name.required' => __('messages.validation.backup_name_required'),
        'backup_name.mimes' => __('messages.validation.backup_name_mimes'),
        'backup_name.max' => __('messages.validation.backup_name_max'),
    ]);
  DB::beginTransaction();
    if ($request->hasFile('backup_name')) {
        $file = $request->file('backup_name');
        $fileName = $file->getClientOriginalName(); // نام اصلی فایل
        $filePath = "Laravel/{$fileName}"; // مسیر ذخیره‌سازی فایل در دیسک محلی

        // استفاده از Facade Storage برای انتقال فایل
        Storage::disk('local')->put($filePath, File::get($file));

        return redirect()->back()->with('status', __('layout.UploadBackup'));

    }
DB::commit();
        return redirect()->back()->with('error', __('layout.BackupError'));

}
    
    
    
    
    
    
    
    
    
    
     public function backupdelete($file)
    {
        $backupDisk = 'local';
        $backupPath = 'Laravel';
        $fullPath = "{$backupPath}/{$file}";
          DB::beginTransaction();

        // if (!Storage::disk($backupDisk)->exists($fullPath)) {
        //     abort(404, 'File not found');
        // }

        Storage::disk($backupDisk)->delete($fullPath);
    DB::commit();
        // return redirect()->back()->with('status', __('layout.Backup') . ' ' . __('messages.DeletedSuccessfully'));
        return redirect()->back()->with('success', __('layout.CSuccess'));
        

    }
    
    
    
    
    
    public function backuprestore($file)
    {
        $backupDisk = 'local';
        $backupPath = 'Laravel';
        $fullPath = "{$backupPath}/{$file}";
        $extractPath = storage_path('app/temp-restore');
    
        // بررسی اینکه فایل بک‌آپ وجود دارد
        if (!Storage::disk($backupDisk)->exists($fullPath)) {
            abort(404, 'File not found');
        }
    
        // ایجاد مسیر موقت در صورت عدم وجود
        if (!file_exists($extractPath)) {
            mkdir($extractPath, 0777, true);
        }
    
        // استخراج فایل ZIP
        $zip = new ZipArchive;
        if ($zip->open(storage_path("app/{$fullPath}")) === TRUE) {
            $zip->extractTo($extractPath);
            $zip->close();
        } else {
            return redirect()->back()->with('error', 'Unable to extract the backup file.');
        }
    
        // پیدا کردن فایل SQL در زیرپوشه‌ها
        $sqlFile = null;
        foreach (scandir($extractPath) as $subDir) {
            $subPath = "$extractPath/$subDir";
            if (is_dir($subPath)) {
                foreach (scandir($subPath) as $file) {
                    if (pathinfo($file, PATHINFO_EXTENSION) == 'sql') {
                        $sqlFile = "$subPath/$file";
                        break 2; // خروج از دو حلقه برای جلوگیری از ادامه @lang('layout.Search')
                    }
                }
            }
        }
    
        if (!$sqlFile) {
            return redirect()->back()->with('status', __('layout.NoSqlFind'));

        }
    
        // اجرای فایل SQL
        try {
            DB::unprepared(file_get_contents($sqlFile));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error restoring the database: '. $e->getMessage());
        }
    
        // پاکسازی فایل‌های موقت
        Storage::deleteDirectory('temp-restore');
    
        // اجرای دستور میگریشن بعد از ریستور بکاپ
        try {
            Artisan::call('migrate', [
                '--force' => true // مهاجرت‌ها باید با اجبار اجرا شوند
            ]);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error during migration: ' . $e->getMessage());
        }
    
        return redirect()->back()->with('status', __('messages.RecycleBackup'));

    }
    

    
    
}
