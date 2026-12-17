<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use PDO;

class SystemResetController extends Controller
{
    private const PIN_VALIDITY_SECONDS = 600;

    private function pinIsValid(Request $request): bool
    {
        $verifiedAt = $request->session()->get(
            'system_reset_pin_verified'
        );

        return is_numeric($verifiedAt)
            && now()->timestamp >= (int) $verifiedAt
            && now()->timestamp - (int) $verifiedAt
                <= self::PIN_VALIDITY_SECONDS;
    }

    private function getValidBackup(Request $request): ?array
    {
        $backup = $request->session()->get('system_reset_backup');

        if (!is_array($backup)) {
            return null;
        }

        if (
            empty($backup['file']) ||
            empty($backup['sha256']) ||
            empty($backup['size']) ||
            empty($backup['created_at']) ||
            empty($backup['admin_id'])
        ) {
            return null;
        }

        $safeName = basename($backup['file']);

        if ($safeName !== $backup['file']) {
            return null;
        }

        $backupPath = storage_path(
            'app/backups/' . $safeName
        );

        if (
            !is_file($backupPath) ||
            !is_readable($backupPath) ||
            filesize($backupPath) === 0
        ) {
            return null;
        }

        if ((int) filesize($backupPath) !== (int) $backup['size']) {
            return null;
        }

        $currentHash = hash_file('sha256', $backupPath);

        if (
            !$currentHash ||
            !hash_equals($backup['sha256'], $currentHash)
        ) {
            return null;
        }

        return $backup;
    }

    private function writeBackupLine($file, string $content): void
    {
        if (fwrite($file, $content) === false) {
            throw new \RuntimeException(
                'Could not write to the database backup file.'
            );
        }
    }

    public function index(Request $request)
    {
        $backup = $this->getValidBackup($request);

        $backupCreated = false;

        if (
            $backup &&
            $this->pinIsValid($request) &&
            (int) $backup['admin_id'] === (int) $request->user()->id &&
            (int) $backup['created_at'] >=
                (int) $request->session()->get(
                    'system_reset_pin_verified'
                )
        ) {
            $backupCreated = true;
        }

        return view('system-reset.index', [
            'pinConfigured' => filled(
                Setting::first()?->reset_pin_hash
            ),

            'backupReady' => $this->pinIsValid($request),

            'backupCreated' => $backupCreated,
        ]);
    }

    public function verifyPin(Request $request)
    {
        $request->validate([
            'reset_pin' => ['required', 'digits:4'],
        ]);

        $key = 'system-reset-pin:' . $request->user()->id;

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors([
                'reset_pin' => 'Too many attempts. Please try again in 5 minutes.',
            ]);
        }

        $setting = Setting::first();

        if (
            !$setting ||
            !$setting->reset_pin_hash ||
            !Hash::check(
                $request->reset_pin,
                $setting->reset_pin_hash
            )
        ) {
            RateLimiter::hit($key, 300);

            return back()->withErrors([
                'reset_pin' => 'The four-digit reset PIN is incorrect.',
            ]);
        }

        RateLimiter::clear($key);

        // Start a fresh verification period.
        $request->session()->forget('system_reset_backup');

        $request->session()->put(
            'system_reset_pin_verified',
            now()->timestamp
        );

        return redirect()
            ->route('system-reset.index')
            ->with(
                'success',
                'PIN verified. You may now create a fresh database backup.'
            );
    }

    public function createBackup(Request $request)
    {
        if (!$this->pinIsValid($request)) {
            $request->session()->forget([
                'system_reset_pin_verified',
                'system_reset_backup',
            ]);

            return redirect()
                ->route('system-reset.index')
                ->withErrors([
                    'reset_pin' => 'Your PIN verification has expired. Verify it again.',
                ]);
        }

        $backupFolder = storage_path('app/backups');

        if (
            !is_dir($backupFolder) &&
            !mkdir($backupFolder, 0750, true) &&
            !is_dir($backupFolder)
        ) {
            return back()->withErrors([
                'backup' => 'Could not create the backup folder.',
            ]);
        }

        $fileName = 'b-rest-pos-backup-' .
            now()->format('Ymd-His') . '-' .
            Str::lower(Str::random(5)) . '.sql';

        $backupPath = $backupFolder .
            DIRECTORY_SEPARATOR .
            $fileName;

        $file = null;

        try {
            $pdo = DB::connection('mysql')->getPdo();

            $pdo->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            $file = fopen($backupPath, 'wb');

            if (!$file) {
                throw new \RuntimeException(
                    'Could not open backup file for writing.'
                );
            }

            $this->writeBackupLine(
                $file,
                "-- B-REST POS DATABASE BACKUP\n"
            );

            $this->writeBackupLine(
                $file,
                "-- Created: " . now()->toDateTimeString() . "\n"
            );

            $this->writeBackupLine(
                $file,
                "SET NAMES utf8mb4;\n"
            );

            $this->writeBackupLine(
                $file,
                "SET FOREIGN_KEY_CHECKS=0;\n\n"
            );

            $tables = $pdo->query(
                "SHOW FULL TABLES WHERE Table_type = 'BASE TABLE'"
            )->fetchAll(PDO::FETCH_NUM);

            if (empty($tables)) {
                throw new \RuntimeException(
                    'No database tables were found.'
                );
            }

            foreach ($tables as $tableInfo) {
                $table = $tableInfo[0];

                $quotedTable = '`' .
                    str_replace('`', '``', $table) .
                    '`';

                $this->writeBackupLine(
                    $file,
                    "\n-- Table: {$table}\n"
                );

                $this->writeBackupLine(
                    $file,
                    "DROP TABLE IF EXISTS {$quotedTable};\n"
                );

                $createResult = $pdo
                    ->query("SHOW CREATE TABLE {$quotedTable}")
                    ->fetch(PDO::FETCH_ASSOC);

                if (!$createResult) {
                    throw new \RuntimeException(
                        "Could not read structure of table {$table}."
                    );
                }

                $createSql = array_values($createResult)[1];

                $this->writeBackupLine(
                    $file,
                    $createSql . ";\n\n"
                );

                $rows = $pdo->query(
                    "SELECT * FROM {$quotedTable}"
                );

                $columns = null;

                while ($row = $rows->fetch(PDO::FETCH_ASSOC)) {
                    if ($columns === null) {
                        $columns = array_map(
                            fn ($column) => '`' .
                                str_replace('`', '``', $column) .
                                '`',
                            array_keys($row)
                        );
                    }

                    $values = [];

                    foreach (array_values($row) as $value) {
                        $values[] = $value === null
                            ? 'NULL'
                            : $pdo->quote((string) $value);
                    }

                    $insertSql =
                        "INSERT INTO {$quotedTable} (" .
                        implode(', ', $columns) .
                        ") VALUES (" .
                        implode(', ', $values) .
                        ");\n";

                    $this->writeBackupLine(
                        $file,
                        $insertSql
                    );
                }

                $this->writeBackupLine($file, "\n");
            }

            $this->writeBackupLine(
                $file,
                "SET FOREIGN_KEY_CHECKS=1;\n"
            );

            if (!fclose($file)) {
                $file = null;

                throw new \RuntimeException(
                    'Could not properly close the backup file.'
                );
            }

            $file = null;

            clearstatcache(true, $backupPath);

            if (
                !is_file($backupPath) ||
                filesize($backupPath) === 0
            ) {
                throw new \RuntimeException(
                    'Backup file is missing or empty.'
                );
            }

            $backupSize = filesize($backupPath);
            $backupHash = hash_file('sha256', $backupPath);

            if (!$backupHash) {
                throw new \RuntimeException(
                    'Could not verify the backup checksum.'
                );
            }

            $request->session()->put('system_reset_backup', [
                'file' => $fileName,
                'created_at' => now()->timestamp,
                'size' => $backupSize,
                'sha256' => $backupHash,
                'admin_id' => $request->user()->id,
            ]);

            return redirect()
                ->route('system-reset.index')
                ->with(
                    'success',
                    'Database backup created and checksum verified: ' .
                    $fileName
                );

        } catch (\Throwable $exception) {
            if (is_resource($file)) {
                fclose($file);
            }

            if (file_exists($backupPath)) {
                @unlink($backupPath);
            }

            Log::error(
                'System Reset PHP database backup failed',
                [
                    'message' => $exception->getMessage(),
                ]
            );

            return back()->withErrors([
                'backup' => 'Database backup failed. No reset has been performed. Check the Laravel log.',
            ]);
        }
    }

    public function performReset(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'confirmation' => [
                'required',
                'in:RESET B-REST POS',
            ],
        ]);

        $admin = $request->user();

        if (
            !$admin ||
            $admin->role !== 'admin' ||
            !$admin->is_active
        ) {
            abort(
                403,
                'Only an active administrator can perform this reset.'
            );
        }

        if (!Hash::check(
            $request->current_password,
            $admin->password
        )) {
            return back()->withErrors([
                'current_password' => 'Your administrator password is incorrect.',
            ]);
        }

        if (!$this->pinIsValid($request)) {
            $request->session()->forget([
                'system_reset_pin_verified',
                'system_reset_backup',
            ]);

            return back()->withErrors([
                'confirmation' => 'Your PIN verification has expired. Verify your PIN and create a fresh backup again.',
            ]);
        }

        $backup = $this->getValidBackup($request);

        if (
            !$backup ||
            (int) $backup['admin_id'] !== (int) $admin->id ||
            (int) $backup['created_at'] <
                (int) $request->session()->get(
                    'system_reset_pin_verified'
                )
        ) {
            return back()->withErrors([
                'confirmation' => 'The backup is missing, invalid, or not associated with your current PIN verification. Create a fresh backup.',
            ]);
        }

        $safeName = $backup['file'];

        try {
            DB::transaction(function () use ($admin) {

                // Delete sale items before sales.
                DB::table('sale_items')->delete();

                // Delete sales before customers and user references.
                DB::table('sales')->delete();

                // Delete stock movement history before products.
                DB::table('stock_movements')->delete();

                DB::table('customers')->delete();

                DB::table('products')->delete();

                // Preserve the currently logged-in administrator.
                DB::table('users')
                    ->where('id', '<>', $admin->id)
                    ->delete();
            });

            // Restart numbering where supported.
            // Failure here must not falsely report that the data deletion failed.
            foreach ([
                'sale_items',
                'sales',
                'stock_movements',
                'customers',
                'products',
            ] as $table) {
                try {
                    DB::statement(
                        "ALTER TABLE `{$table}` AUTO_INCREMENT = 1"
                    );
                } catch (\Throwable $counterException) {
                    Log::warning(
                        'Could not restart table numbering after business reset.',
                        [
                            'table' => $table,
                            'message' => $counterException->getMessage(),
                        ]
                    );
                }
            }

            $request->session()->forget([
                'system_reset_pin_verified',
                'system_reset_backup',
            ]);

            Log::warning(
                'B-REST POS business handover reset completed',
                [
                    'admin_id' => $admin->id,
                    'backup_file' => $safeName,
                    'completed_at' => now()->toDateTimeString(),
                ]
            );

            return redirect()
                ->route('dashboard')
                ->with(
                    'success',
                    'Business records have been cleared. Your Admin account, shop settings and reset PIN were preserved.'
                );

        } catch (\Throwable $exception) {
            Log::error(
                'B-REST POS final reset failed',
                [
                    'message' => $exception->getMessage(),
                    'admin_id' => $admin->id,
                    'backup_file' => $safeName,
                ]
            );

            return back()->withErrors([
                'confirmation' => 'The reset could not be completed. Check the Laravel log and verify your records before trying again.',
            ]);
        }
    }
}
