<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(): View
    {
        return view('admin.settings.index', ['settings' => Setting::allSettings()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $fields = [
            'site_name', 'site_tagline', 'site_description', 'site_keywords',
            'theme_color', 'maintenance_mode', 'comment_moderation',
            'smtp_host', 'smtp_port', 'smtp_user', 'smtp_pass', 'smtp_from',
            'social_facebook', 'social_twitter', 'social_instagram', 'social_youtube',
            'footer_text',
        ];
        foreach ($fields as $key) {
            if ($request->has($key)) {
                Setting::put($key, $request->input($key));
            }
        }
        if ($request->hasFile('site_logo')) {
            $path = $request->file('site_logo')->store('settings', 'public');
            Setting::put('site_logo', $path);
        }
        if ($request->hasFile('site_favicon')) {
            $path = $request->file('site_favicon')->store('settings', 'public');
            Setting::put('site_favicon', $path);
        }
        Cache::forget('app_settings');
        return back()->with('success', 'Pengaturan disimpan.');
    }

    public function backup(): \Symfony\Component\HttpFoundation\BinaryFileResponse|RedirectResponse
    {
        try {
            $filename = 'backup-' . date('Ymd-His') . '.sql';
            $path = storage_path('app/backups');
            if (!is_dir($path)) mkdir($path, 0755, true);
            $file = $path . '/' . $filename;

            $conn = config('database.default');
            $driver = config("database.connections.{$conn}.driver");

            $output = "-- Backup generated " . now() . "\n\n";

            foreach (DB::select($this->listTablesQuery($driver)) as $row) {
                $table = $driver === 'sqlite' ? $row->name : array_values((array) $row)[0];
                if (in_array($table, ['sqlite_sequence', 'sqlite_master'])) continue;
                $rows = DB::table($table)->get();
                $output .= "-- Table: {$table}\n";
                foreach ($rows as $r) {
                    $cols = [];
                    $vals = [];
                    foreach ((array) $r as $c => $v) {
                        $cols[] = $c;
                        $vals[] = is_null($v) ? 'NULL' : "'" . addslashes((string) $v) . "'";
                    }
                    if ($cols) {
                        $output .= "INSERT INTO `{$table}` (" . implode(',', $cols) . ") VALUES (" . implode(',', $vals) . ");\n";
                    }
                }
                $output .= "\n";
            }
            file_put_contents($file, $output);
            return response()->download($file)->deleteFileAfterSend(true);
        } catch (\Throwable $e) {
            return back()->with('warning', 'Backup gagal: ' . $e->getMessage());
        }
    }

    private function listTablesQuery(string $driver): string
    {
        return match ($driver) {
            'sqlite' => "SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'",
            'mysql', 'mariadb' => 'SHOW TABLES',
            'pgsql' => "SELECT tablename AS name FROM pg_tables WHERE schemaname='public'",
            default => 'SHOW TABLES',
        };
    }
}
