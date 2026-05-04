<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>La Trattoria Elegante</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { background-color: #fcfbf9; font-family: 'Georgia', serif; color: #4a4a4a; }
        .hero { background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=1920&q=80') center/cover fixed; }
    </style>
</head>
<body class="antialiased">
    <nav class="absolute top-0 w-full p-6 z-50 flex justify-between items-center">
        <div class="text-3xl font-bold text-white drop-shadow-lg">La Trattoria Elegante</div>
        <div class="flex items-center gap-6">
            <a href="{{ route('carta') }}" class="text-gray-100 hover:text-white font-semibold drop-shadow">{{ __('messages.our_menu') }}</a>
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="text-gray-100 hover:text-white font-semibold drop-shadow">{{ __('messages.my_panel') }}</a>
                @else
                    <a href="{{ route('login') }}" class="text-gray-100 hover:text-white font-semibold drop-shadow">{{ __('messages.login') }}</a>
                    <a href="{{ route('register') }}" class="text-gray-100 hover:text-white font-semibold drop-shadow">{{ __('messages.register') }}</a>
                @endauth
            @endif
            <div class="border-l border-white/30 pl-4 flex space-x-2">
                <a href="{{ route('lang.switch', 'es') }}" class="text-sm font-semibold drop-shadow {{ app()->getLocale() == 'es' ? 'text-white' : 'text-gray-300 hover:text-white' }}">ES</a>
                <span class="text-white/50">|</span>
                <a href="{{ route('lang.switch', 'en') }}" class="text-sm font-semibold drop-shadow {{ app()->getLocale() == 'en' ? 'text-white' : 'text-gray-300 hover:text-white' }}">EN</a>
            </div>
        </div>
    </nav>

    <div class="hero min-h-screen flex items-center justify-center text-center">
        <div class="max-w-3xl px-6">
            <h1 class="text-6xl font-bold mb-6 text-white drop-shadow-md">{{ __('messages.hero_title') }}</h1>
            <p class="text-2xl mb-10 text-gray-200 drop-shadow">{{ __('messages.hero_subtitle') }}</p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('carta') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-4 px-8 rounded-full shadow-xl transition transform hover:scale-105">{{ __('messages.view_menu') }}</a>
                <a href="{{ route('reservas.create') }}" class="bg-white/90 hover:bg-white text-emerald-900 font-bold py-4 px-8 rounded-full shadow-xl transition transform hover:scale-105">{{ __('messages.book_table') }}</a>
            </div>
        </div>
    </div>

    <div class="py-16 bg-white">
        <div class="max-w-6xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl font-bold text-emerald-900 mb-6">{{ __('messages.about_title') }}</h2>
                <p class="text-gray-700 leading-relaxed mb-4">{{ __('messages.about_text_1') }}</p>
                <p class="text-gray-700 leading-relaxed">{{ __('messages.about_text_2') }}</p>
            </div>
            <div>
                <h2 class="text-3xl font-bold text-emerald-900 mb-6">{{ __('messages.location_title') }}</h2>
                <div class="bg-emerald-50 p-8 rounded-lg shadow-sm border border-emerald-100">
                    <p class="font-bold text-xl text-emerald-800 mb-3">La Trattoria Elegante</p>
                    <div class="flex items-start mb-2 text-gray-700">
                        <svg class="w-6 h-6 mr-2 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <span>Calle de la Tradición, 45<br>41001 Sevilla, España</span>
                    </div>
                    <div class="flex items-center mb-2 text-gray-700">
                        <svg class="w-6 h-6 mr-2 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        <span>+34 954 123 456</span>
                    </div>
                    <div class="flex items-start text-gray-700">
                        <svg class="w-6 h-6 mr-2 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>{!! __('messages.hours_text') !!}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
