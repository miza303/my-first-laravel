<body class="bg-black text-gray-100">
    <div class="min-h-screen flex flex-col">
        {{-- Navbar --}}
        <nav class="bg-teal-700 p-4 shadow-lg">
            <div class="container mx-auto flex justify-between items-center">
                <a href="{{ url('/') }}" class="text-2xl font-bold text-white">Profil Mizz</a>
                <div class="space-x-6">
                    <a href="{{ url('/') }}" class="hover:text-teal-300">Home</a>
                    <a href="{{ url('/about') }}" class="hover:text-teal-300">About</a>
                    <a href="{{ url('/projects') }}" class="hover:text-teal-300">Projects</a>
                    <a href="{{ url('/contact') }}" class="hover:text-teal-300">Contact</a>
                </div>
            </div>
        </nav>

        <main class="flex-grow container mx-auto p-6">
            @yield('content')
        </main>

        <footer class="bg-teal-900 text-teal-300 py-4 text-center">
            &copy; {{ date('Y') }} Profil Mizz. All rights reserved.
        </footer>
    </div>
</body>
