@extends('layouts.app')

@section('title', 'Paramètres')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

    {{-- ── Header ───────────────────────────────────────────── --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-cog mr-3 text-blue-600"></i>Paramètres
        </h1>
        <p class="text-gray-500 mt-1">Configuration générale du système</p>
    </div>

    {{-- ── Paramètres généraux ──────────────────────────────── --}}
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="text-lg font-bold text-gray-800 mb-5">
            <i class="fas fa-sliders-h mr-2 text-blue-500"></i>Paramètres Généraux
        </h2>

        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">

                {{-- Nom de l'application --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Nom de l'application
                    </label>
                    <input type="text" name="app_name" value="{{ old('app_name', $settings['app_name']) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2
                               focus:ring-blue-500 @error('app_name') border-red-500 @enderror">
                    @error('app_name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Devise --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Devise
                    </label>
                    <input type="text" name="currency" value="{{ old('currency', $settings['currency']) }}" placeholder="FCFA" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2
                               focus:ring-blue-500 @error('currency') border-red-500 @enderror">
                    @error('currency')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Seuil stock bas --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Seuil d'alerte stock bas (par défaut)
                    </label>
                    <input type="number" name="low_stock_threshold" min="0" value="{{ old('low_stock_threshold', $settings['low_stock_threshold']) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2
                               focus:ring-blue-500 @error('low_stock_threshold') border-red-500 @enderror">
                    <p class="text-xs text-gray-400 mt-1">Quantité minimale avant alerte</p>
                    @error('low_stock_threshold')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Notifications --}}
            <div class="border-t pt-5 mb-6">
                <h3 class="text-sm font-semibold text-gray-700 mb-4">Notifications</h3>
                <div class="space-y-3">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="enable_email_alerts" value="1" {{ $settings['enable_email_alerts'] ? 'checked' : '' }} class="w-4 h-4 text-blue-600 rounded border-gray-300 focus:ring-blue-500">
                        <div>
                            <p class="text-sm font-medium text-gray-700">Alertes par email</p>
                            <p class="text-xs text-gray-400">Recevoir les alertes de stock par email</p>
                        </div>
                    </label>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="enable_sms_alerts" value="1" {{ $settings['enable_sms_alerts'] ? 'checked' : '' }} class="w-4 h-4 text-blue-600 rounded border-gray-300 focus:ring-blue-500">
                        <div>
                            <p class="text-sm font-medium text-gray-700">Alertes par SMS</p>
                            <p class="text-xs text-gray-400">Recevoir les alertes de stock par SMS</p>
                        </div>
                    </label>
                </div>
            </div>

            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-lg transition">
                <i class="fas fa-save mr-2"></i>Enregistrer les paramètres
            </button>
        </form>
    </div>

    {{-- ── Maintenance ──────────────────────────────────────── --}}
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="text-lg font-bold text-gray-800 mb-5">
            <i class="fas fa-tools mr-2 text-orange-500"></i>Maintenance
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            {{-- Vider le cache --}}
            <div class="border border-gray-200 rounded-lg p-4">
                <div class="flex items-start gap-3 mb-3">
                    <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-broom text-orange-600"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800">Vider le Cache</h3>
                        <p class="text-xs text-gray-500 mt-0.5">
                            Vide le cache de l'application, de la config et des vues compilées
                        </p>
                    </div>
                </div>
                <form method="POST" action="{{ route('admin.settings.cache.clear') }}">
                    @csrf
                    <button type="submit" class="w-full bg-orange-50 hover:bg-orange-100 text-orange-700 font-medium
                               py-2 px-4 rounded-lg text-sm transition border border-orange-200" onclick="return confirm('Vider tout le cache ?')">
                        <i class="fas fa-broom mr-1"></i>Vider le cache
                    </button>
                </form>
            </div>

            {{-- Sauvegarde --}}
            <div class="border border-gray-200 rounded-lg p-4">
                <div class="flex items-start gap-3 mb-3">
                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-database text-green-600"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800">Sauvegarde BDD</h3>
                        <p class="text-xs text-gray-500 mt-0.5">
                            Crée une sauvegarde complète de la base de données
                        </p>
                    </div>
                </div>
                <form method="POST" action="{{ route('admin.settings.backup') }}">
                    @csrf
                    <button type="submit" class="w-full bg-green-50 hover:bg-green-100 text-green-700 font-medium
                               py-2 px-4 rounded-lg text-sm transition border border-green-200" onclick="return confirm('Lancer la sauvegarde ?')">
                        <i class="fas fa-download mr-1"></i>Lancer la sauvegarde
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- ── Informations système ─────────────────────────────── --}}
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-bold text-gray-800 mb-4">
            <i class="fas fa-info-circle mr-2 text-gray-500"></i>Informations Système
        </h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-gray-50 rounded-lg p-3 text-center">
                <p class="text-xs text-gray-500 mb-1">Version PHP</p>
                <p class="font-bold text-gray-800">{{ phpversion() }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-3 text-center">
                <p class="text-xs text-gray-500 mb-1">Version Laravel</p>
                <p class="font-bold text-gray-800">{{ app()->version() }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-3 text-center">
                <p class="text-xs text-gray-500 mb-1">Environnement</p>
                <p class="font-bold text-gray-800">{{ app()->environment() }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-3 text-center">
                <p class="text-xs text-gray-500 mb-1">Base de données</p>
                <p class="font-bold text-gray-800">{{ config('database.default') }}</p>
            </div>
        </div>
    </div>

</div>
@endsection
