@extends('layouts.app')

@section('title', 'Nouvelle Catégorie')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('admin.categories.index') }}" class="text-gray-400 hover:text-gray-600">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-folder-plus mr-3 text-blue-600"></i>Nouvelle Catégorie
        </h1>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST" action="{{ route('admin.categories.store') }}">
            @csrf

            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Nom de la catégorie *
                </label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Ex: Médicaments, Alimentation, Électronique..." class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2
                           focus:ring-blue-500 focus:border-transparent
                           @error('name') border-red-500 @enderror">
                @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Description <span class="text-gray-400 font-normal">(optionnel)</span>
                </label>
                <textarea name="description" rows="3" placeholder="Description de la catégorie..." class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2
                           focus:ring-blue-500 focus:border-transparent resize-none">{{ old('description') }}</textarea>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-lg transition">
                    <i class="fas fa-save mr-2"></i>Créer la catégorie
                </button>
                <a href="{{ route('admin.categories.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium px-6 py-2.5 rounded-lg transition">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
