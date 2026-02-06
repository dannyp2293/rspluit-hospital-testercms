<?php

return [
    // MinIO via S3 driver (pakai disk 's3' dari config/filesystems.php)
    'disk'     => env('ASSET_SYNC_DISK', 's3'),

    // Manifest (cache delta) disimpan di disk 'local'
    'manifest' => env('ASSET_SYNC_MANIFEST', 'backup-assets-manifest.prod.json'),

    // Semuanya dibungkus ke folder ini di bucket
    'root_prefix' => env('ASSET_SYNC_ROOT_PREFIX', 'pluit-hospital-backup-files'),

    // Sumber → subfolder di bawah root_prefix
    'roots' => [
        // Upload Laravel (kalau CMS kamu juga simpan file ke Storage::disk('public'))
        // storage_path('app/public')          => 'public/',

        // Folder publik cPanel yang mau di-backup
        '/home/pluithoc/public_html/assets' => 'assets/',
        '/home/pluithoc/public_html/files'  => 'files/',
    ],

    // Pengecualian
    'exclude_dirs'  => ['.git','node_modules','vendor','cache','tmp','.well-known','build','cgi-bin'],
    'exclude_names' => ['*.tmp','*.log'],
];
