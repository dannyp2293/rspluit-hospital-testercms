<?php

namespace App\Http\Controllers\AdminPage;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Component\Process\Process;

class ComposerController extends Controller
{
    public function index()
    {
        return view('adminpage.composer-exec.index');
    }

    /**
     * Jalankan perintah composer.
     * Input:
     *  - command: string, wajib diawali "composer "
     *  - background: bool, default true
     *
     * Return: JSON
     */
    // public function run(Request $request)
    // {
    //     $cmdInput   = trim((string) $request->input('command', ''));
    //     $background = (bool) $request->input('background', true);

    //     if ($cmdInput === '' || !str_starts_with($cmdInput, 'composer ')) {
    //         return response()->json([
    //             'ok'    => false,
    //             'error' => 'Only commands starting with "composer " are allowed.',
    //         ], 400);
    //     }

    //     // Working dir & log
    //     $wd      = env('APP_WORKING_DIR', base_path());
    //     $logPath = env('COMPOSER_LOG', storage_path('logs/composer-run.log'));

    //     // Pastikan folder log ada
    //     @is_dir(dirname($logPath)) || @mkdir(dirname($logPath), 0775, true);

    //     // ==== Siapkan HOME/COMPOSER_HOME & cache yg bisa ditulis (fix error Factory.php:730) ====
    //     $composerHome  = env('COMPOSER_HOME_PATH',  storage_path('composer-home'));
    //     $composerCache = env('COMPOSER_CACHE_PATH', storage_path('composer-cache'));
    //     if (!is_dir($composerHome))  @mkdir($composerHome,  0775, true);
    //     if (!is_dir($composerCache)) @mkdir($composerCache, 0775, true);

    //     // Env untuk proses Composer (aman untuk web/cron/shared hosting)
    //     $envVars = [
    //         'HOME'                      => $composerHome,
    //         'COMPOSER_HOME'             => $composerHome,
    //         'XDG_CACHE_HOME'            => $composerCache,
    //         'COMPOSER_ALLOW_SUPERUSER'  => '1',
    //         'COMPOSER_NO_INTERACTION'   => '1',
    //         'COMPOSER_MEMORY_LIMIT'     => env('COMPOSER_MEMORY_LIMIT', '-1'),
    //     ];

    //     // ==== Auto-detect composer (phar/binary) & php cli ====
    //     $composer = $this->resolveComposer();
    //     if (!$composer['ok']) {
    //         return response()->json(['ok' => false, 'error' => $composer['error']], 404);
    //     }
    //     $php = $this->resolvePhpCli(); // hanya diperlukan jika pakai phar

    //     // Ambil argumen setelah "composer "
    //     $args = substr($cmdInput, strlen('composer '));

    //     // Bentuk perintah final
    //     if ($composer['type'] === 'phar') {
    //         if (!$php['ok']) {
    //             return response()->json([
    //                 'ok' => false,
    //                 'error' => 'PHP CLI not found. Set PHP_CLI_PATH in .env or ensure "php" is available.',
    //             ], 404);
    //         }
    //         $finalCmd = "{$php['path']} {$composer['path']} {$args} --working-dir={$wd} --no-interaction --no-progress";
    //     } else {
    //         $finalCmd = "{$composer['path']} {$args} --working-dir={$wd} --no-interaction --no-progress";
    //     }

    //     // === Mode background (disarankan agar tidak timeout) ===
    //     if ($background) {
    //         @file_put_contents($logPath, "[START " . now() . "]\n> {$finalCmd}\n", LOCK_EX);

    //         // Jalankan di background & tulis marker selesai supaya UI tahu "Done"
    //         $bgCmd = "cd {$wd} && ({$finalCmd}; echo '__COMPOSER_DONE__') >> {$logPath} 2>&1 & echo $!";

    //         $proc = Process::fromShellCommandline($bgCmd, $wd, $envVars, null, 15);
    //         $proc->run();

    //         $pid = trim($proc->getOutput() ?: $proc->getErrorOutput() ?: '');
    //         if ($pid === '') {
    //             return response()->json(['ok' => false, 'error' => 'Failed to start background process.'], 500);
    //         }

    //         @file_put_contents($logPath, "[PID {$pid}]\n", FILE_APPEND);

    //         return response()->json([
    //             'ok'   => true,
    //             'mode' => 'background',
    //             'pid'  => $pid,
    //             'log'  => $logPath,
    //             'using' => [
    //                 'composer' => $composer['path'],
    //                 'mode'     => $composer['type'], // phar|binary
    //                 'php_cli'  => $composer['type'] === 'phar' ? ($php['path'] ?? null) : null,
    //             ],
    //         ]);
    //     }

    //     // === Mode sync (untuk perintah ringan; bisa kena timeout kalau lama) ===
    //     try {
    //         $timeout = (int) env('COMPOSER_TIMEOUT', 300);
    //         $proc = Process::fromShellCommandline($finalCmd, $wd, $envVars, null, $timeout);
    //         $proc->run();

    //         $out = ($proc->getOutput() ?: '') . ($proc->getErrorOutput() ?: '');

    //         return response()->json([
    //             'ok'       => $proc->isSuccessful(),
    //             'mode'     => 'sync',
    //             'exitcode' => $proc->getExitCode(),
    //             'using'    => [
    //                 'composer' => $composer['path'],
    //                 'mode'     => $composer['type'],
    //                 'php_cli'  => $composer['type'] === 'phar' ? ($php['path'] ?? null) : null,
    //             ],
    //             'output'   => $out !== '' ? $out : '(no output)',
    //         ], $proc->isSuccessful() ? 200 : 500);
    //     } catch (\Throwable $e) {
    //         return response()->json(['ok' => false, 'error' => $e->getMessage()], 500);
    //     }
    // }

        public function run(Request $request)
    {
        $cmdInput   = trim((string) $request->input('command', ''));
        $background = (bool) $request->input('background', true);

        // ======== Tambahan: izinkan php artisan juga ========
        $isComposer = str_starts_with($cmdInput, 'composer ');
        $isArtisan  = str_starts_with($cmdInput, 'php artisan');

        if ($cmdInput === '' || (!$isComposer && !$isArtisan)) {
            return response()->json([
                'ok'    => false,
                'error' => 'Only commands starting with "composer " or "php artisan" are allowed.',
            ], 400);
        }
        // =====================================================

        // Working dir & log
        $wd      = env('APP_WORKING_DIR', base_path());
        $logPath = env('COMPOSER_LOG', storage_path('logs/composer-run.log'));

        // Pastikan folder log ada
        @is_dir(dirname($logPath)) || @mkdir(dirname($logPath), 0775, true);

        // ==== Siapkan HOME/COMPOSER_HOME & cache yg bisa ditulis ====
        $composerHome  = env('COMPOSER_HOME_PATH',  storage_path('composer-home'));
        $composerCache = env('COMPOSER_CACHE_PATH', storage_path('composer-cache'));
        if (!is_dir($composerHome))  @mkdir($composerHome,  0775, true);
        if (!is_dir($composerCache)) @mkdir($composerCache, 0775, true);

        $envVars = [
            'HOME'                      => $composerHome,
            'COMPOSER_HOME'             => $composerHome,
            'XDG_CACHE_HOME'            => $composerCache,
            'COMPOSER_ALLOW_SUPERUSER'  => '1',
            'COMPOSER_NO_INTERACTION'   => '1',
            'COMPOSER_MEMORY_LIMIT'     => env('COMPOSER_MEMORY_LIMIT', '-1'),
        ];

        // ==== Auto-detect composer & php cli ====
        $composer = $this->resolveComposer();
        $php = $this->resolvePhpCli();

        // ======== Tambahan: bangun command artisan ========
        if ($isArtisan) {
            // contoh: php artisan make:export McuRecordsExport
            if (!$php['ok']) {
                return response()->json([
                    'ok' => false,
                    'error' => 'PHP CLI not found. Set PHP_CLI_PATH in .env or ensure "php" is available.',
                ], 404);
            }
            $finalCmd = "{$php['path']} " . base_path('artisan') . ' ' .
                substr($cmdInput, strlen('php artisan ')) .
                " --no-interaction";
        }
        // ====================================================

        // Ambil argumen setelah "composer " (untuk composer mode)
        if ($isComposer) {
            $args = substr($cmdInput, strlen('composer '));
            if ($composer['type'] === 'phar') {
                if (!$php['ok']) {
                    return response()->json([
                        'ok' => false,
                        'error' => 'PHP CLI not found. Set PHP_CLI_PATH in .env or ensure "php" is available.',
                    ], 404);
                }
                $finalCmd = "{$php['path']} {$composer['path']} {$args} --working-dir={$wd} --no-interaction --no-progress";
            } else {
                $finalCmd = "{$composer['path']} {$args} --working-dir={$wd} --no-interaction --no-progress";
            }
        }
        // ====================================================

        // === Mode background (disarankan agar tidak timeout) ===
        if ($background) {
            @file_put_contents($logPath, "[START " . now() . "]\n> {$finalCmd}\n", LOCK_EX);
            $bgCmd = "cd {$wd} && ({$finalCmd}; echo '__COMPOSER_DONE__') >> {$logPath} 2>&1 & echo $!";
            $proc = Process::fromShellCommandline($bgCmd, $wd, $envVars, null, 15);
            $proc->run();
            $pid = trim($proc->getOutput() ?: $proc->getErrorOutput() ?: '');
            if ($pid === '') {
                return response()->json(['ok' => false, 'error' => 'Failed to start background process.'], 500);
            }
            @file_put_contents($logPath, "[PID {$pid}]\n", FILE_APPEND);
            return response()->json([
                'ok'   => true,
                'mode' => 'background',
                'pid'  => $pid,
                'log'  => $logPath,
                'using' => [
                    'composer' => $isComposer ? $composer['path'] : null,
                    'artisan'  => $isArtisan  ? base_path('artisan') : null,
                    'php_cli'  => $php['path'] ?? null,
                ],
            ]);
        }

        // === Mode sync ===
        try {
            $timeout = (int) env('COMPOSER_TIMEOUT', 300);
            $proc = Process::fromShellCommandline($finalCmd, $wd, $envVars, null, $timeout);
            $proc->run();
            $out = ($proc->getOutput() ?: '') . ($proc->getErrorOutput() ?: '');
            return response()->json([
                'ok'       => $proc->isSuccessful(),
                'mode'     => 'sync',
                'exitcode' => $proc->getExitCode(),
                'using'    => [
                    'composer' => $isComposer ? $composer['path'] : null,
                    'artisan'  => $isArtisan  ? base_path('artisan') : null,
                    'php_cli'  => $php['path'] ?? null,
                ],
                'output'   => $out !== '' ? $out : '(no output)',
            ], $proc->isSuccessful() ? 200 : 500);
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Endpoint untuk membaca log & status selesai (dipakai polling di UI).
     */
    public function log(Request $request)
    {
        $logPath = env('COMPOSER_LOG', storage_path('logs/composer-run.log'));
        if (!is_file($logPath)) {
            return response()->json(['ok' => false, 'error' => 'Log not found'], 404);
        }

        $content = @file_get_contents($logPath) ?: '';

        // Heuristik "selesai"
        $done = str_contains($content, '__COMPOSER_DONE__')
            || str_contains($content, 'Generating optimized autoload files')
            || str_contains($content, 'Package manifest generated successfully')
            || str_contains($content, 'Writing lock file')
            || str_contains($content, 'Nothing to install, update or remove');

        return response()->json([
            'ok'  => true,
            'done' => $done,
            'log' => $content,
        ]);
    }

    // ============ Helpers ============

    /**
     * Cari PHP CLI: .env -> lokasi umum -> `which php`
     */
    private function resolvePhpCli(): array
    {
        $env = env('PHP_CLI_PATH');
        if ($env && is_file($env) && is_executable($env)) {
            return ['ok' => true, 'path' => $env, 'src' => 'env'];
        }

        foreach (['/usr/bin/php', '/usr/local/bin/php'] as $p) {
            if (is_file($p) && is_executable($p)) {
                return ['ok' => true, 'path' => $p, 'src' => 'well-known'];
            }
        }

        $w = $this->which('php');
        if ($w) return ['ok' => true, 'path' => $w, 'src' => 'which'];

        return ['ok' => false];
    }

    /**
     * Cari Composer: phar di project -> COMPOSER_BIN_PATH -> `which composer`
     */
    private function resolveComposer(): array
    {
        // A) composer.phar di project (atau via .env)
        $phar = env('COMPOSER_PHAR_PATH', base_path('composer.phar'));
        if ($phar && is_file($phar)) {
            return ['ok' => true, 'type' => 'phar', 'path' => $phar];
        }

        // B) binary composer via .env
        $bin = env('COMPOSER_BIN_PATH');
        if ($bin && is_file($bin) && is_executable($bin)) {
            return ['ok' => true, 'type' => 'binary', 'path' => $bin];
        }

        // C) which composer (global)
        $w = $this->which('composer');
        if ($w) {
            return ['ok' => true, 'type' => 'binary', 'path' => $w];
        }

        return ['ok' => false, 'error' => 'Composer not found: upload composer.phar to project OR set COMPOSER_BIN_PATH.'];
    }

    /**
     * Helper `which` untuk mencari executable di PATH.
     */
    private function which(string $bin): ?string
    {
        try {
            $p = Process::fromShellCommandline("command -v {$bin}", base_path(), null, null, 5);
            $p->run();
            if ($p->isSuccessful()) {
                $out = trim($p->getOutput());
                return $out !== '' ? $out : null;
            }
        } catch (\Throwable $e) {
            // ignore
        }
        return null;
    }
}
