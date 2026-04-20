<?php

namespace App\Libraries;

class FileUploadHelper
{
    /**
     * Handle file uploads with common logic
     *
     * @param object $request CodeIgniter request object
     * @param array $fileFields Array of file field names to process
     * @param array $existingData Existing data to preserve if no upload
     * @param string $uploadPath Upload directory path (relative to ROOTPATH)
     * @return array Updated post data with file names
     */
    public static function handleFileUploads($request, $uploadPath = 'public/uploads')
    {
        $postData = $request->getPost();
        $imgData = [];
        
        // Get all uploaded files directly from request
        $allFiles = $request->getFiles();
        
        // Process all uploaded files
        foreach ($allFiles as $field => $file) {
            // Only process fields with _img suffix
            if (strpos($field, '_img') !== false) {
                // Check if file exists and is valid
                if ($file && $file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName();
                    
                    // Ensure upload directory exists
                    $uploadDir = ROOTPATH . $uploadPath;
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }
                    
                    if ($file->move($uploadDir, $newName)) {
                        $imgData[$field] = $newName;
                    }
                }
            }
        }
        
        return $imgData;
    }
    
    /**
     * Handle multiple file uploads with custom naming
     *
     * @param object $request CodeIgniter request object
     * @param array $fileConfig Array of file configurations
     * @param array $existingData Existing data to preserve
     * @param string $uploadPath Upload directory path
     * @return array Updated post data
     */
    public static function handleMultipleFileUploads($request, $fileConfig, $existingData = [], $uploadPath = 'public/uploads')
    {
        $postData = $request->getPost();
        
        foreach ($fileConfig as $field => $config) {
            $file = $request->getFile($field);
            
            if ($file && $file->isValid() && !$file->hasMoved()) {
                // Use custom naming pattern if provided
                if (isset($config['name_pattern'])) {
                    $ext = $file->getExtension();
                    $newName = $config['name_pattern'] . '.' . $ext;
                } else {
                    $newName = $file->getRandomName();
                }
                
                if ($file->move(ROOTPATH . $uploadPath, $newName)) {
                    $postData[$field] = $newName;
                } else {
                    $postData[$field] = $existingData[$field] ?? '';
                }
            } else {
                $postData[$field] = $existingData[$field] ?? '';
            }
        }
        
        return $postData;
    }
    
    /**
     * Get file upload validation rules
     *
     * @param array $fileFields Array of file field names
     * @param array $allowedTypes Allowed file types
     * @param int $maxSize Maximum file size in bytes
     * @return array Validation rules
     */
    public static function getValidationRules($fileFields, $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'], $maxSize = 2048)
    {
        $rules = [];
        
        foreach ($fileFields as $field) {
            $rules[$field] = [
                'label' => ucfirst(str_replace('_', ' ', $field)),
                'rules' => [
                    'uploaded[' . $field . ']',
                    'max_size[' . $field . ',' . $maxSize . ']',
                    'ext_in[' . $field . ',' . implode(',', $allowedTypes) . ']'
                ]
            ];
        }
        
        return $rules;
    }
    
    /**
     * Delete uploaded file
     *
     * @param string $filename File name to delete
     * @param string $uploadPath Upload directory path
     * @return bool Success status
     */
    public static function deleteFile($filename, $uploadPath = 'public/uploads')
    {
        $filePath = ROOTPATH . $uploadPath . '/' . $filename;
        
        if (file_exists($filePath)) {
            return unlink($filePath);
        }
        
        return false;
    }
    
    /**
     * Get file information
     *
     * @param string $filename File name
     * @param string $uploadPath Upload directory path
     * @return array|false File information or false if not found
     */
    public static function getFileInfo($filename, $uploadPath = 'public/uploads')
    {
        $filePath = ROOTPATH . $uploadPath . '/' . $filename;
        
        if (file_exists($filePath)) {
            return [
                'name' => $filename,
                'path' => $filePath,
                'size' => filesize($filePath),
                'type' => mime_content_type($filePath),
                'modified' => filemtime($filePath)
            ];
        }
        
        return false;
    }
}
