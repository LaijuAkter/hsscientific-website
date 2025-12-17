<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class FileUploadService
{


    // public static function fileUpload($file, $path)
    // {

    //     $imageName = null;

    //     if ($file) {
    //         $imageName = date('YmdHis') . '.' . $file->getClientOriginalExtension();
    //         $file->storeAs($path, $imageName);
    //     }
    //     return $imageName;
    // }


 public static function fileUpload($file, $path)
{
    $imageName = null;

    if ($file) {
        // Just use uniqid() with extension
        $imageName = uniqid() . '.' . $file->getClientOriginalExtension();
        $file->storeAs($path, $imageName);
    }

    return $imageName;
}


//     public static function fileUpload($file, string $path)
// {
//     $uploadedImages = [];

//     if (is_array($file)) {
//         // Multiple files
//         foreach ($file as $singleFile) {
//             if ($singleFile && $singleFile->isValid()) {
//                 $imageName = date('YmdHis') . '_' . uniqid() . '.' . $singleFile->getClientOriginalExtension();
//                 $singleFile->storeAs($path, $imageName);
//                 $uploadedImages[] = $imageName;
//             }
//         }
//     } elseif ($file && $file->isValid()) {
//         // Single file
//         $imageName = date('YmdHis') . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
//         $file->storeAs($path, $imageName);
//         return $imageName;
//     }

//     return $uploadedImages;
// }





     public static function pdfUpload($file, $path)
    {

        // $fileName = null;

        // if ($file) {
        //     $fileName = date('YmdHis') . '.' . $file->getClientOriginalExtension();
        //     $file->storeAs($path, $fileName);
        // }
        // return $fileName;


        if (!$file) return null;

        // Full path to the public directory
        $directory = public_path($path);
    
        // Create the directory if it doesn't exist
        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }
    
        // Get all files in the directory
        $files = File::files($directory);
    
        // Extract numeric file names (e.g., 01.pdf => 1)
        $numbers = [];
        foreach ($files as $existingFile) {
            $name = pathinfo($existingFile->getFilename(), PATHINFO_FILENAME);
            if (ctype_digit($name)) {
                $numbers[] = (int) $name;
            }
        }
    
        // Determine next number in sequence
        $nextNumber = empty($numbers) ? 1 : max($numbers) + 1;
        $paddedNumber = str_pad($nextNumber, 2, '0', STR_PAD_LEFT); // e.g., 01
    
        // Generate filename
        $extension = $file->getClientOriginalExtension();
        $fileName = $paddedNumber . '.' . $extension;
    
        // Move the file to the directory
        $file->move($directory, $fileName);
    
        return $fileName;
    }



    
    public static function deleteFile($imageUrl, $folderPath)
    {
        if (!$imageUrl || !$folderPath) return;
    
        $fileName = basename($imageUrl); 
        $filePath = public_path($folderPath . $fileName);
    
        if (File::exists($filePath)) {
            File::delete($filePath);
        } else {
            Log::warning("File not found for deletion: $filePath");
        }
    }
}
