<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

use Illuminate\Support\Facades\Hash;

class InstallerController extends Controller
{
    public function requirements()
    {
        $requirements = [
            'php' => [
                'version' => '8.1.0',
                'current' => phpversion(),
                'status' => version_compare(phpversion(), '8.1.0', '>='),
            ],
            'extensions' => [
                'bcmath' => extension_loaded('bcmath'),
                'ctype' => extension_loaded('ctype'),
                'json' => extension_loaded('json'),
                'mbstring' => extension_loaded('mbstring'),
                'openssl' => extension_loaded('openssl'),
                'pdo' => extension_loaded('pdo'),
                'tokenizer' => extension_loaded('tokenizer'),
                'xml' => extension_loaded('xml'),
                'fileinfo' => extension_loaded('fileinfo'),
                'intl' => extension_loaded('intl'),
                'curl' => extension_loaded('curl'),
            ]
        ];

        // Folders that need to be writable
        $folders = [
            'storage/app' => storage_path('app'),
            'storage/framework' => storage_path('framework'),
            'storage/logs' => storage_path('logs'),
            'bootstrap/cache' => base_path('bootstrap/cache'),
        ];

        $permissions = [];
        foreach ($folders as $name => $path) {
            $permissions[$name] = is_writable($path);
        }

        $allRequirementsMet = $requirements['php']['status'] &&
            !in_array(false, $requirements['extensions']) &&
            !in_array(false, $permissions);

        return view('installer.requirements', compact('requirements', 'permissions', 'allRequirementsMet'));
    }

    public function environment()
    {
        return view('installer.environment');
    }

    public function saveEnvironment(Request $request)
    {
        $driver = $request->input('db_connection', 'mysql');

        $rules = [
            'app_name' => 'required|string|max:50',
            'app_url' => 'required|url',
            'db_connection' => 'nullable|in:sqlite,mysql',
        ];
        if ($driver !== 'sqlite') {
            $rules['db_host'] = 'required|string';
            $rules['db_port'] = 'required|string';
            $rules['db_database'] = 'required|string';
            $rules['db_username'] = 'required|string';
        }
        $request->validate($rules);

        $sqlitePreseeded = false;

        // Test Connection
        try {
            if ($driver === 'sqlite') {
                $sqliteFile = database_path('database.sqlite');
                if (!File::exists($sqliteFile)) {
                    File::ensureDirectoryExists(database_path());
                    touch($sqliteFile);
                }
                $connection = new \PDO('sqlite:' . $sqliteFile);
                $connection->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
                $hasProducts = (bool) $connection->query("SELECT name FROM sqlite_master WHERE type='table' AND name='products'")->fetchColumn();
                $hasAdmins = (bool) $connection->query("SELECT name FROM sqlite_master WHERE type='table' AND name='admins'")->fetchColumn();
                $sqlitePreseeded = $hasProducts && $hasAdmins;
            } else {
                $password = $request->db_password ?? '';
                $connection = new \PDO(
                    "mysql:host={$request->db_host};port={$request->db_port};dbname={$request->db_database}",
                    $request->db_username,
                    $password
                );
                $connection->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Database connection failed: ' . $e->getMessage())->withInput();
        }

        // Determine which file to read
        // We prefer the existing .env to preserve keys (like APP_KEY), 
        // otherwise we fallback to .env.example
        $envFile = base_path('.env');
        $exampleFile = base_path('.env.example');

        if (File::exists($envFile)) {
            $envContent = File::get($envFile);
        } elseif (File::exists($exampleFile)) {
            $envContent = File::get($exampleFile);
        } else {
            $envContent = "";
        }

        // Values to replace or append
        $replacements = [
            'APP_NAME' => '"' . $request->app_name . '"',
            'APP_URL' => $request->app_url,
            'DB_CONNECTION' => $driver === 'sqlite' ? 'sqlite' : 'mysql',
            'DB_DATABASE' => $driver === 'sqlite' ? 'database/database.sqlite' : $request->db_database,
            'APP_DEBUG' => 'false',
            'APP_ENV' => 'production',
        ];
        if ($driver !== 'sqlite') {
            $replacements['DB_HOST'] = $request->db_host;
            $replacements['DB_PORT'] = $request->db_port;
            $replacements['DB_USERNAME'] = $request->db_username;
            $replacements['DB_PASSWORD'] = '"' . ($request->db_password ?? '') . '"';
        }

        foreach ($replacements as $key => $value) {
            if ($value === null)
                $value = '';

            // Check if key exists in content
            if (preg_match("/^{$key}=/m", $envContent)) {
                // Update existing key
                $envContent = preg_replace("/^{$key}=(.*)$/m", "{$key}={$value}", $envContent);
            } else {
                // Append new key
                $envContent .= "\n{$key}={$value}";
            }
        }

        File::put($envFile, $envContent);

        // Check if APP_KEY exists and is not empty
        $hasKey = preg_match("/^APP_KEY=(.{5,})$/m", $envContent);

        // If no key found, generate one. 
        // This is important for fresh installs from .env.example
        if (!$hasKey) {
            Artisan::call('key:generate', ['--force' => true]);
        }

        // Clear config cache to ensure new env vars are picked up by the framework
        Artisan::call('config:clear');

        if ($sqlitePreseeded) {
            $this->ensurePublicStorageReady();
            return $this->finish();
        }

        return redirect()->route('installer.database');
    }

    public function database()
    {
        return view('installer.database');
    }

    public function migrateDatabase()
    {
        try {
            Artisan::call('migrate:fresh', ['--force' => true]);
            Artisan::call('db:seed', ['--force' => true]);
            
            $this->ensurePublicStorageReady();
        } catch (\Throwable $e) {
            return back()->with('error', 'Migration failed: ' . $e->getMessage());
        }

        // Redirect to Admin Setup
        return redirect()->route('installer.admin');
    }

    public function adminSetup()
    {
        return view('installer.admin');
    }

    public function saveAdmin(Request $request)
    {
        $request->validate([
            'first_name' => 'nullable|string|max:120',
            'last_name' => 'nullable|string|max:120',
            'name' => 'nullable|string|max:255',
            'email' => 'required|email|max:255',
            'language' => 'nullable|string|max:10',
            'country' => 'nullable|string|max:100',
            'password' => 'required|string|min:6|confirmed',
        ]);

        try {
            $first = trim((string) $request->input('first_name', ''));
            $last = trim((string) $request->input('last_name', ''));
            $adminName = trim($first . ' ' . $last);
            if ($adminName === '') {
                $adminName = trim((string) $request->input('name', '')) ?: 'Super Admin';
            }

            $admin = \App\Models\Admin::updateOrCreate(
                ['email' => $request->email],
                [
                    'name' => $adminName,
                    'password' => Hash::make($request->password),
                    'is_super_admin' => true,
                    'role' => 'super_admin',
                    'permissions' => [],
                ]
            );

            auth('admin')->login($admin);

            $country = trim((string) $request->input('country', 'Bangladesh')) ?: 'Bangladesh';
            $language = trim((string) $request->input('language', 'en')) ?: 'en';

            // Update store settings email/country cleanly if settings table exists
            try {
                $settings = \App\Models\Setting::getInstance();
                if ($settings) {
                    $settings->email = $request->email;
                    if (empty($settings->address)) {
                        $settings->address = $country;
                    }
                    $settings->save();
                }
            } catch (\Throwable $se) {
                // ignore if settings table schema differs
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to create admin: ' . $e->getMessage())->withInput();
        }

        $countryTimezones = [
            'Bangladesh' => 'Asia/Dhaka',
            'United States' => 'America/New_York',
            'United Kingdom' => 'Europe/London',
            'Canada' => 'America/Toronto',
            'India' => 'Asia/Kolkata',
            'United Arab Emirates' => 'Asia/Dubai',
            'Saudi Arabia' => 'Asia/Riyadh',
            'Malaysia' => 'Asia/Kuala_Lumpur',
            'Singapore' => 'Asia/Singapore',
            'Australia' => 'Australia/Sydney',
            'Germany' => 'Europe/Berlin',
        ];
        $timezone = $countryTimezones[$country ?? 'Bangladesh'] ?? 'Asia/Dhaka';

        // Sync .env APP_URL, Locale, Country, Timezone & SQLite settings before marking installation complete
        $envPath = base_path('.env');
        if (!File::exists($envPath) && File::exists(base_path('.env.example'))) {
            File::copy(base_path('.env.example'), $envPath);
        }
        if (File::exists($envPath)) {
            $envContent = File::get($envPath);
            $envUpdates = [
                'APP_URL' => $request->getSchemeAndHttpHost(),
                'APP_LOCALE' => $language ?? 'en',
                'APP_COUNTRY' => '"' . ($country ?? 'Bangladesh') . '"',
                'APP_TIMEZONE' => $timezone,
                'DB_CONNECTION' => env('DB_CONNECTION', 'sqlite'),
                'DB_DATABASE' => env('DB_CONNECTION', 'sqlite') === 'sqlite' ? 'database/database.sqlite' : env('DB_DATABASE', 'rshop_db'),
            ];
            foreach ($envUpdates as $key => $val) {
                if (preg_match("/^{$key}=/m", $envContent)) {
                    $envContent = preg_replace("/^{$key}=(.*)$/m", "{$key}={$val}", $envContent);
                } else {
                    $envContent .= "\n{$key}={$val}";
                }
            }
            File::put($envPath, $envContent);
        }

        $this->ensurePublicStorageReady();

        return $this->finish();
    }

    /**
     * Safely link or mirror storage/app/public into public/storage (handles hosts with symlink() disabled).
     */
    protected function ensurePublicStorageReady(): void
    {
        $publicStorage = public_path('storage');
        $targetStorage = storage_path('app/public');

        if (function_exists('symlink')) {
            try {
                if (!file_exists($publicStorage)) {
                    Artisan::call('storage:link');
                }
                return;
            } catch (\Throwable $e) {
                // Fall back to directory copy below
            }
        }

        try {
            if (File::isDirectory($targetStorage) && !file_exists($publicStorage)) {
                File::copyDirectory($targetStorage, $publicStorage);
            }
        } catch (\Throwable $e) {
            // Ignore non-fatal storage mirror errors
        }
    }

    public function finish()
    {
        // Mark as installed in .env
        $envPath = base_path('.env');
        if (File::exists($envPath)) {
            $envContent = File::get($envPath);

            // Set APP_INSTALLED=true
            if (preg_match('/^APP_INSTALLED=(.*)$/m', $envContent)) {
                $envContent = preg_replace('/^APP_INSTALLED=(.*)$/m', 'APP_INSTALLED=true', $envContent);
            } else {
                $envContent .= "\nAPP_INSTALLED=true";
            }

            // Set APP_ENV=production
            if (preg_match('/^APP_ENV=(.*)$/m', $envContent)) {
                $envContent = preg_replace('/^APP_ENV=(.*)$/m', 'APP_ENV=production', $envContent);
            } else {
                $envContent .= "\nAPP_ENV=production";
            }

            // Set APP_DEBUG=false
            if (preg_match('/^APP_DEBUG=(.*)$/m', $envContent)) {
                $envContent = preg_replace('/^APP_DEBUG=(.*)$/m', 'APP_DEBUG=false', $envContent);
            } else {
                $envContent .= "\nAPP_DEBUG=false";
            }

            File::put($envPath, $envContent);
        }

        // Create lock files in multiple locations to be safe
        try {
            if (!File::isDirectory(storage_path('app'))) {
                File::makeDirectory(storage_path('app'), 0755, true);
            }
            File::put(storage_path('app/installed'), 'Date: ' . date('Y-m-d H:i:s'));
            File::put(storage_path('installed'), 'Date: ' . date('Y-m-d H:i:s'));
        } catch (\Exception $e) {
            // Ignore permission errors, we rely on checked locations
        }

        Artisan::call('optimize:clear');
        Artisan::call('config:clear');
        Artisan::call('route:clear');
        Artisan::call('view:clear');

        // Redirect to live site
        return redirect('/')->with('success', 'Installation completed successfully!');
    }
}
