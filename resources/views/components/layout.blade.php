<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Exercise' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-['Montserrat'] text-gray-900">

    <header class="bg-white py-6 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ route('homepage') }}">
                <img src="{{ asset('images/lsi-logo.svg') }}" alt="LSi" class="w-32 h-auto">
            </a>
        </div>
    </header>

    @isset($navitems)
        <nav class="bg-indigo-700 text-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex gap-8 overflow-x-auto py-4">
                    @foreach($navitems as $navitem)
                        <a href="{{ $navitem->id == 1 ? url('/') : route('page.show', $navitem) }}" 
                           class="font-medium hover:text-indigo-200 transition whitespace-nowrap">
                            {{ $navitem->title }}
                        </a>
                    @endforeach
                </div>
            </div>
        </nav>
    @endisset
    
    <main class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{ $slot }}
        </div>
    </main>

    <footer class="bg-indigo-700 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-8">
                
                
                <div class="text-sm">
                    &copy; {{ date('Y') }} <span class="text-white font-bold">LSi Ltd</span>.
                </div>
                
                <div class="flex gap-4 text-xs font-bold uppercase tracking-widest text-white">
                    <a href="#" class="hover:text-white transition">Privacy</a>
                    <a href="#" class="hover:text-white transition">Terms</a>
                    <a href="#" class="hover:text-white transition">Contact</a>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>