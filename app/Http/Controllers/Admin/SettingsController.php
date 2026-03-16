<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Artisan;

class SettingsController extends Controller
{

    public function index()
    {
        $settings = [
            'app_name'            => Cache::get('settings.app_name', config('app.name')),
            'currency'            => Cache::get('settings.currency', 'FCFA'),
            'low_stock_threshold' => Cache::get('settings.low_stock_threshold', 10),
            'enable_email_alerts' => Cache::get('settings.enable_email_alerts', false),
            'enable_sms_alerts'   => Cache::get('settings.enable_sms_alerts', false),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'app_name'            => 'required|string|max:100',
            'currency'            => 'required|string|max:10',
            'low_stock_threshold' => 'required|integer|min:0',
            'enable_email_alerts' => 'nullable|boolean',
            'enable_sms_alerts'   => 'nullable|boolean',
        ]);

        // Normaliser les checkboxes (non cochées = absentes du request)
        $validated['enable_email_alerts'] = $request->boolean('enable_email_alerts');
        $validated['enable_sms_alerts']   = $request->boolean('enable_sms_alerts');

        foreach ($validated as $key => $value) {
            Cache::forever("settings.{$key}", $value);
        }

        return back()->with('success', 'Paramètres mis à jour avec succès.');
    }

    public function clearCache()
    {
        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        Artisan::call('view:clear');

        return back()->with('success', 'Cache vidé avec succès.');
    }

    public function backup()
    {
        // Vérifier que le package spatie/laravel-backup est installé
        if (!class_exists(\Spatie\Backup\Commands\BackupCommand::class)) {
            return back()->with('error', 'Le package de backup n\'est pas installé.');
        }

        Artisan::call('backup:run');

        return back()->with('success', 'Sauvegarde effectuée avec succès.');
    }
}
