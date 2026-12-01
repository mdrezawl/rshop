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
        $request->validate([
            'app_name' => 'required|string|max:50',
            'app_url' => 'required|url',
            'db_host' => 'required|string',
            'db_port' => 'required|string',
            'db_database' => 'required|string',
            'db_username' => 'required|string',
            // 'db_password' => 'nullable|string', // Password can be null and empty
        ]);

        // Test Connection
        try {
            // Check if password provided
            $password = $request->db_password ?? '';

            $connection = new \PDO(
                "mysql:host={$request->db_host};port={$request->db_port};dbname={$request->db_database}",
                $request->db_username,
                $password
            );
            $connection->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        } catch (\Exception $e) {
            // If connection fails, redirect back with error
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
            'DB_HOST' => $request->db_host,
            'DB_PORT' => $request->db_port,
            'DB_DATABASE' => $request->db_database,
            'DB_USERNAME' => $request->db_username,
            'DB_PASSWORD' => '"' . ($request->db_password ?? '') . '"',
            'APP_DEBUG' => 'false',
            'APP_ENV' => 'production',
        ];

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
            
            // On cPanel/Shared hosting, symlink might be disabled
            try {
                Artisan::call('storage:link');
            } catch (\Exception $e) {
                // Silently fail, we have a manual fix route /fix-storage if needed
            }
        } catch (\Exception $e) {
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
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        try {
            \App\Models\Admin::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'is_super_admin' => true,
                'role' => 'super_admin',
                'permissions' => [],
            ]);
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to create admin: ' . $e->getMessage());
        }

        return $this->finish();
    }

    public function finish()
    {
        // Mark as installed in .env
        $envPath = base_path('.env');
        if (File::exists($envPath)) {
            $envContent = File::get($envPath);

            // Set APP_INSTALLED=true
            if (!str_contains($envContent, 'APP_INSTALLED=true')) {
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
