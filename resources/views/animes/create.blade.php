@extends('layouts.app')

@section('title', 'Add New Anime')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-purple-900 via-blue-900 to-indigo-900 py-12">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-white">Add New Anime</h1>
            <p class="text-white mt-2">Share your favorite anime with the community</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-xl shadow-lg p-8">
            <form method="POST" action="{{ route('animes.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- English Title -->
                <div>
                    <label for="english_title" class="block text-sm font-medium text-gray-700 mb-2">
                        English Title <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors @error('english_title') border-red-500 @enderror"
                           id="english_title"
                           name="english_title"
                           value="{{ old('english_title') }}"
                           placeholder="Enter the English title"
                           required>
                    @error('english_title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Japanese Title -->
                <div>
                    <label for="japanese_title" class="block text-sm font-medium text-gray-700 mb-2">
                        Japanese Title <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors @error('japanese_title') border-red-500 @enderror"
                           id="japanese_title"
                           name="japanese_title"
                           value="{{ old('japanese_title') }}"
                           placeholder="Enter the Japanese title"
                           required>
                    @error('japanese_title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Release Date -->
                <div>
                    <label for="release_date" class="block text-sm font-medium text-gray-700 mb-2">
                        Release Date <span class="text-red-500">*</span>
                    </label>
                    <input type="date"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors @error('release_date') border-red-500 @enderror"
                           id="release_date"
                           name="release_date"
                           value="{{ old('release_date') }}"
                           required>
                    @error('release_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Poster Upload -->
                <div>
                    <label for="poster" class="block text-sm font-medium text-gray-700 mb-2">
                        Poster Image <span class="text-red-500">*</span>
                    </label>
                    <label for="poster" class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-blue-400 transition-colors cursor-pointer">
                        <div class="space-y-1 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                            <div class="flex text-sm text-gray-600">
                                <span class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                    Upload a poster
                                </span>
                                <p class="pl-1">or drag and drop</p>
                            </div>
                            <p class="text-xs text-gray-500">PNG, JPG, GIF up to 10MB</p>
                        </div>
                        <input id="poster" name="poster" type="file" accept="image/*" class="sr-only" required>
                    </label>
                    @error('poster')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                        Description <span class="text-red-500">*</span>
                    </label>
                    <textarea class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors resize-vertical @error('description') border-red-500 @enderror"
                              id="description"
                              name="description"
                              rows="4"
                              placeholder="Tell us about this anime..."
                              required>{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Rating -->
                <div>
                    <label for="rating" class="block text-sm font-medium text-gray-700 mb-2">
                        Rating (1-10) <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="number"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors @error('rating') border-red-500 @enderror"
                               id="rating"
                               name="rating"
                               min="1"
                               max="10"
                               step="0.1"
                               value="{{ old('rating') }}"
                               placeholder="8.5"
                               required>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                            <span class="text-gray-400 text-sm">/10</span>
                        </div>
                    </div>
                    @error('rating')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Button -->
                <div class="flex gap-4">
                <button type="submit"
                            class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        <span class="flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Add Anime
                        </span>
                    </button>
                    <a href="{{ route('animes.index') }}"
                       class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200 font-medium">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
