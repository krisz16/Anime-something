@extends('layouts.app')

@section('title', 'Home - Demon Slayer')

@section('content')
<div class="relative overflow-hidden">
    <!-- Hero Section -->
    <div class="bg-gradient-to-br from-purple-900 via-blue-900 to-indigo-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Poster Image -->
                <div class="relative">
                    <div class="relative z-10 transform hover:scale-105 transition-transform duration-500">
                        <img src="{{ asset('imgs/poster.webp') }}" alt="Demon Slayer Poster" class="w-full max-w-md mx-auto rounded-2xl">
                        <div class="absolute -inset-4 bg-gradient-to-r from-purple-500 to-blue-500 rounded-2xl blur-lg opacity-30 -z-10"></div>
                    </div>
                    <!-- Floating elements for visual interest -->
                    <div class="absolute top-10 right-10 w-20 h-20 bg-purple-500 rounded-full opacity-20 animate-pulse"></div>
                    <div class="absolute bottom-10 left-10 w-16 h-16 bg-blue-500 rounded-full opacity-20 animate-pulse delay-1000"></div>
                </div>

                <!-- Text Content -->
                <div class="space-y-8">
                    <div>
                        <h1 class="text-5xl lg:text-6xl font-bold mb-6 leading-tight">
                            Demon Slayer:
                            <span class="block text-purple-300">Kimetsu no Yaiba</span>
                        </h1>
                        <p class="text-xl text-gray-300 leading-relaxed mb-8">
                            Join Tanjiro Kamado in his epic journey as a demon slayer, fighting to protect humanity from the darkness that threatens to consume it.
                        </p>
                    </div>

                    <div class="space-y-4">
                        <p class="text-lg text-gray-300">
                            Experience stunning animation, compelling characters, and intense action sequences in one of the most beloved anime series of our time.
                        </p>
                        <div class="flex flex-wrap gap-4">
                            <span class="bg-purple-600 px-4 py-2 rounded-full text-sm font-medium">Action</span>
                            <span class="bg-blue-600 px-4 py-2 rounded-full text-sm font-medium">Adventure</span>
                            <span class="bg-indigo-600 px-4 py-2 rounded-full text-sm font-medium">Supernatural</span>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('animes.index') }}" class="bg-purple-600 hover:bg-purple-700 text-white px-8 py-4 rounded-lg font-semibold text-lg transition-all duration-300 transform hover:scale-105 shadow-lg">
                            Explore More Animes
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Section -->
    <div class="bg-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <div class="space-y-2">
                    <div class="text-4xl font-bold text-purple-600">44</div>
                    <div class="text-purple-600">Episodes</div>
                </div>
                <div class="space-y-2">
                    <div class="text-4xl font-bold text-purple-600">2019</div>
                    <div class="text-purple-600">Release Year</div>
                </div>
                <div class="space-y-2">
                    <div class="text-4xl font-bold text-purple-600">9.1/10</div>
                    <div class="text-purple-600">Rating</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Story Preview -->
    <div class="bg-white py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-purple-600 mb-8">The Epic Tale</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 text-left">
                <div class="bg-purple-600 p-6 rounded-xl shadow-lg">
                    <h3 class="text-xl font-semibold text-white mb-4">The Beginning</h3>
                    <p class="text-white">
                        Tanjiro Kamado returns home to find his family slaughtered by demons. His sister Nezuko, the only survivor, has been turned into a demon. Determined to save her, Tanjiro embarks on a perilous journey.
                    </p>
                </div>
                <div class="bg-purple-600 p-6 rounded-xl shadow-lg">
                    <h3 class="text-xl font-semibold text-white mb-4">The Journey</h3>
                    <p class="text-white">
                        Joining the Demon Slayer Corps, Tanjiro trains rigorously and forms unbreakable bonds with fellow demon slayers. Together, they face unimaginable horrors and uncover ancient secrets.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
