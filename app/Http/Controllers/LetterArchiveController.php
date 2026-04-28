<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use Illuminate\Http\Request;
use ZipArchive;

class LetterArchiveController extends Controller
{
    // Path to letters in public folder
    protected $lettersPath;
    protected $backupPath;

    public function __construct()
    {
        $this->lettersPath = public_path('uploads/litters');
        $this->backupPath = storage_path('app/letter_backups');
        
        // Create backup directory if it doesn't exist
        if (!File::exists($this->backupPath)) {
            File::makeDirectory($this->backupPath, 0755, true);
        }
    }

    /**
     * Zip and download all letters
     */
    public function downloadLetters()
    {
        $zipFileName = 'letters_archive_' . date('Y-m-d_His') . '.zip';
        $zipPath = $this->backupPath . '/' . $zipFileName;
        
        $zip = new ZipArchive;
        if ($zip->open($zipPath, ZipArchive::CREATE) === TRUE) {
            $files = File::files($this->lettersPath);
            
            foreach ($files as $file) {
                $relativeName = basename($file);
                $zip->addFile($file, $relativeName);
            }
            
            $zip->close();
            
            return response()->download($zipPath)->deleteFileAfterSend(true);
        }
        
        return back()->with('error', 'Could not create zip file');
    }

    /**
     * Show form to upload and restore backup
     */
    public function showRestoreForm()
    {
        return view('letters.restore');
    }

    /**
     * Restore letters from zip backup
     */
    public function restoreLetters(Request $request)
    {
        $request->validate([
            'zip_file' => 'required|file|mimes:zip'
        ]);
        
        $zip = new ZipArchive;
        $file = $request->file('zip_file');
        $res = $zip->open($file->getRealPath());
        
        if ($res === TRUE) {
            // Clear existing letters
            File::cleanDirectory($this->lettersPath);
            
            // Extract zip contents
            $zip->extractTo($this->lettersPath);
            $zip->close();
            
            return back()->with('success', __('layout.LettersRestoredSuccessfully'));
        }
        
        return back()->with('error',__('layout.CouldNotExtractZipFile'));
    }

    /**
     * List available backups
     */
    public function listBackups()
    {
        $backups = array_filter(File::files($this->backupPath), function ($file) {
            return pathinfo($file, PATHINFO_EXTENSION) === 'zip';
        });
        
        return view('letters.backups', compact('backups'));
    }
}