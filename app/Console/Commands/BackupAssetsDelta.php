<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Finder\Finder;

class BackupAssetsDelta extends Command
{
    protected $signature = 'backup:assets-delta
                            {--dry-run : Hanya scan & hitung, tidak upload}
                            {--reset-manifest : Hapus manifest lalu full reupload}
                            {--disk= : Override disk S3 (default dari .env / config)}
                            {--manifest= : Override nama file manifest di disk local}
                            {--root-prefix= : Tambahan prefix di depan key S3 (override .env / config)}';

    protected $description = 'Delta sync aset (tanpa zip) ke S3/MinIO: upload hanya file yang berubah';

    public function handle()
    {
        @set_time_limit(0);
        ini_set('memory_limit', '-1');

        // ====== Ambil preferensi dari options lalu .env (fallback ke config) ======
        $diskName   = $this->option('disk')
                    ?: env('ASSET_SYNC_DISK', config('asset_sync.disk', 's3'));

        $manifestFn = $this->option('manifest')
                    ?: env('ASSET_SYNC_MANIFEST', config('asset_sync.manifest', 'backup-assets-manifest.json'));

        $rootPrefix = trim(
            (string) ($this->option('root-prefix')
            ?? env('ASSET_SYNC_ROOT_PREFIX', config('asset_sync.root_prefix', ''))),
            '/'
        );

        // Kalau root tidak ada: treat as warning saja (default true untuk lokal)
        $skipMissing = filter_var(env('ASSET_SKIP_MISSING', true), FILTER_VALIDATE_BOOL);

        // ====== Bangun daftar ROOT dari .env (dengan fallback ke config/asset_sync.php) ======
        // format ENV opsional tambahan: ASSET_ROOTS="/path1=>assets,/path2=>files"
        $roots = [];

        // 1) dari ENV spesifik
        $pPublic = env('ASSET_PATH_PUBLIC_STORAGE'); // kalau mau ikut storage/app/public
        if ($pPublic && is_dir($pPublic)) $roots[$pPublic] = 'public/';

        $pAssets = env('ASSET_PATH_ASSETS');
        if ($pAssets && is_dir($pAssets)) $roots[$pAssets] = 'assets/';

        $pFiles  = env('ASSET_PATH_FILES');
        if ($pFiles && is_dir($pFiles))  $roots[$pFiles]  = 'files/';

        // 2) dari ENV komposit (comma-separated "path=>prefix")
        $pairs = trim((string) env('ASSET_ROOTS', ''));
        if ($pairs !== '') {
            foreach (explode(',', $pairs) as $pair) {
                $pair = trim($pair);
                if ($pair === '') continue;
                [$path, $pref] = array_map('trim', array_pad(explode('=>', $pair, 2), 2, ''));
                if ($path !== '' && is_dir($path)) {
                    $roots[$path] = $pref !== '' ? rtrim($pref, '/').'/' : '';
                }
            }
        }

        // 3) merge dari config (kalau ada & path-nya exist)
        foreach ((array) config('asset_sync.roots', []) as $cfgPath => $cfgPrefix) {
            if (is_dir($cfgPath)) {
                $roots[$cfgPath] = $cfgPrefix !== '' ? rtrim($cfgPrefix, '/').'/' : '';
            }
        }

        // 4) fallback terakhir: storage/app/public kalau ada
        $fallbackPublic = storage_path('app/public');
        if (empty($roots) && is_dir($fallbackPublic)) {
            $roots[$fallbackPublic] = 'public/';
        }

        if (empty($roots)) {
            $this->error('Tidak ada roots yang valid. Set di .env: ASSET_PATH_ASSETS / ASSET_PATH_FILES / ASSET_ROOTS.');
            return self::FAILURE;
        }

        // Exclude (boleh tetap dari config)
        $exDirs   = (array) config('asset_sync.exclude_dirs', []);
        $exNames  = (array) config('asset_sync.exclude_names', []);

        $s3    = Storage::disk($diskName);
        $local = Storage::disk('local');

        if ($this->option('reset-manifest') && $local->exists($manifestFn)) {
            $local->delete($manifestFn);
            $this->warn("Manifest dihapus: {$manifestFn}");
        }

        $manifest = $local->exists($manifestFn)
            ? json_decode($local->get($manifestFn), true) : [];
        if (!is_array($manifest)) $manifest = [];

        $stats = ['scanned' => 0, 'uploaded' => 0, 'skipped' => 0, 'errors' => 0, 'roots' => []];

        foreach ($roots as $root => $prefix) {
            $root   = rtrim($root, DIRECTORY_SEPARATOR);
            $prefix = trim((string) ($prefix ?? ''), '/');

            $rootStats = ['root' => $root, 'prefix' => $prefix, 'uploaded' => 0, 'skipped' => 0, 'errors' => 0, 'scanned' => 0];

            if (!is_dir($root)) {
                $this->warn("Skip (tidak ditemukan): {$root}");
                if (!$skipMissing) { $stats['errors']++; $rootStats['errors']++; }
                $stats['roots'][] = $rootStats;
                continue;
            }

            $finder = (new Finder())->files()->in($root)->ignoreDotFiles(false);
            foreach ($exDirs as $d)  $finder->exclude($d);
            foreach ($exNames as $n) $finder->notName($n);

            foreach ($finder as $file) {
                $stats['scanned']++;
                $rootStats['scanned']++;

                $path = $file->getRealPath();
                $rel  = ltrim(str_replace($root, '', $path), DIRECTORY_SEPARATOR);
                $rel  = str_replace(DIRECTORY_SEPARATOR, '/', $rel);

                // rakit key: [rootPrefix]/[prefix]/[rel]
                $parts = [];
                if ($rootPrefix !== '') $parts[] = $rootPrefix;
                if ($prefix !== '')     $parts[] = $prefix;
                $parts[] = ltrim($rel, '/');

                $key = preg_replace('#/+#', '/', implode('/', $parts));

                // signature sederhana
                $sig = ['s' => $file->getSize(), 'm' => $file->getMTime()];

                if (isset($manifest[$key]) && $manifest[$key] === $sig) {
                    $rootStats['skipped']++;
                    $stats['skipped']++;
                    continue;
                }

                try {
                    if (!$this->option('dry-run')) {
                        $stream = fopen($path, 'rb');
                        $s3->put($key, $stream, ['visibility' => 'private']);
                        if (is_resource($stream)) fclose($stream);
                        $manifest[$key] = $sig;
                    }
                    $rootStats['uploaded']++;
                    $stats['uploaded']++;
                    $this->line(($this->option('dry-run') ? '[DRY] ' : '') . "PUT  s3://{$diskName}/{$key}");
                } catch (\Throwable $e) {
                    $rootStats['errors']++;
                    $stats['errors']++;
                    $this->error("ERR  {$key} : " . $e->getMessage());
                }
            }

            $stats['roots'][] = $rootStats;
        }

        if (!$this->option('dry-run')) {
            $local->put($manifestFn, json_encode($manifest));
        }

        $this->newLine();
        $this->info('Selesai.');
        $this->table(
            ['scanned', 'uploaded', 'skipped', 'errors'],
            [[$stats['scanned'], $stats['uploaded'], $stats['skipped'], $stats['errors']]]
        );

        return $stats['errors'] > 0 ? self::FAILURE : self::SUCCESS;
    }
}
