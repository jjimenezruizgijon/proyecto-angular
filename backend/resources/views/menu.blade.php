<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('messages.menu_title') }} - La Trattoria Elegante</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { background-color: #fcfbf9; font-family: 'Georgia', serif; color: #4a4a4a; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="antialiased">
    <nav class="p-6 bg-white shadow-sm flex justify-between items-center flex-wrap gap-4">
        <div class="text-2xl font-bold text-emerald-800"><a href="{{ route('home') }}">La Trattoria Elegante</a></div>
        <div class="flex items-center gap-6">
            <a href="{{ route('reservas.create') }}" class="text-gray-600 hover:text-emerald-600">{{ __('messages.book_table') }}</a>
            <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-emerald-600">{{ __('messages.my_panel') }}</a>
            <div class="border-l border-gray-300 pl-4 flex space-x-2">
                <a href="{{ route('lang.switch', 'es') }}" class="text-sm {{ app()->getLocale() == 'es' ? 'font-bold text-emerald-700' : 'text-gray-500' }}">ES</a>
                <span class="text-gray-300">|</span>
                <a href="{{ route('lang.switch', 'en') }}" class="text-sm {{ app()->getLocale() == 'en' ? 'font-bold text-emerald-700' : 'text-gray-500' }}">EN</a>
            </div>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto px-4 py-12" x-data="{ activeCategory: {{ $categories->first()->id ?? 0 }} }">
        <h1 class="text-4xl font-bold text-center text-emerald-900 mb-12">{{ __('messages.our_menu') }}</h1>
        
        @if($categories->count() > 0)
            <!-- Tabs -->
            <div class="flex flex-wrap justify-center gap-2 mb-10 border-b border-gray-200 pb-4">
                @foreach($categories as $category)
                    <button 
                        @click="activeCategory = {{ $category->id }}"
                        :class="{'bg-emerald-700 text-white shadow-md': activeCategory === {{ $category->id }}, 'bg-white text-emerald-800 hover:bg-emerald-50': activeCategory !== {{ $category->id }}}"
                        class="px-6 py-2 rounded-full font-semibold transition duration-200 border border-emerald-100"
                    >
                        {{ $category->name }}
                    </button>
                @endforeach
            </div>

            <!-- Content -->
            <div>
                @foreach($categories as $category)
                <div x-show="activeCategory === {{ $category->id }}" x-cloak x-transition.opacity.duration.300ms>
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        @foreach($category->dishes as $dish)
                        <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-100 flex flex-col sm:flex-row hover:shadow-lg transition">
                            @if($dish->image)
                                <img src="{{ $dish->image }}" alt="{{ $dish->name }}" class="w-full h-48 sm:w-40 sm:h-auto object-cover flex-shrink-0">
                            @else
                                <div class="w-full h-48 sm:w-40 sm:h-auto bg-gray-100 flex items-center justify-center text-gray-400 flex-shrink-0">
                                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                            @endif
                            <div class="p-5 flex-1 flex flex-col justify-center">
                                <h3 class="text-xl font-bold text-gray-800 mb-1">{{ $dish->name }}</h3>
                                <p class="text-gray-500 text-sm flex-1 mb-3">{{ $dish->description }}</p>
                                <div class="flex gap-4 text-sm font-semibold text-emerald-700 bg-emerald-50 p-3 rounded">
                                    @if(in_array($category->name, ['Bebidas', 'Postres']))
                                        @if($dish->price_plato) <span>€{{ number_format($dish->price_plato, 2) }}</span> @endif
                                        @if($dish->price_media) <span>€{{ number_format($dish->price_media, 2) }}</span> @endif
                                        @if($dish->price_tapa) <span>€{{ number_format($dish->price_tapa, 2) }}</span> @endif
                                    @elseif($category->name == 'Pizza')
                                        @if($dish->price_media) <span>{{ __('messages.masa_fina') }}: €{{ number_format($dish->price_media, 2) }}</span> @endif
                                        @if($dish->price_plato) <span>{{ __('messages.napolitana') }}: €{{ number_format($dish->price_plato, 2) }}</span> @endif
                                    @else
                                        @if($dish->price_tapa) <span>{{ __('messages.tapa') }}: €{{ number_format($dish->price_tapa, 2) }}</span> @endif
                                        @if($dish->price_media) <span>{{ __('messages.media') }}: €{{ number_format($dish->price_media, 2) }}</span> @endif
                                        @if($dish->price_plato) <span>{{ __('messages.plato') }}: €{{ number_format($dish->price_plato, 2) }}</span> @endif
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @if($category->dishes->isEmpty())
                        <p class="text-center text-gray-500 py-10">{{ __('messages.no_dishes') }}</p>
                    @endif
                </div>
                @endforeach
            </div>
        @else
            <p class="text-center text-gray-500">{{ __('messages.no_dishes') }}</p>
        @endif
    </div>
</body>
</html>
