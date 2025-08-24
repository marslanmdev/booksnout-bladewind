<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Dynamic Laravel Blade page with BladewindUI components">
    <title>@yield('title', 'BooksNout')</title>

    <link href="{{ asset('vendor/bladewind/css/animate.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('vendor/bladewind/css/bladewind-ui.min.css') }}" rel="stylesheet" />
    <script src="{{ asset('vendor/bladewind/js/helpers.js') }}"></script>
    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-gray-50 text-gray-800">

    <header class="shadow-md bg-white">
        <div class="max-w-7xl mx-auto px-4 flex items-center justify-between h-16">
            <a href="/" class="text-xl font-bold text-blue-600">📚 BooksNout</a>

            <nav class="hidden md:flex space-x-6">
                <a href="#" class="hover:text-blue-600">Home</a>
                <a href="#" class="hover:text-blue-600">About</a>
                <a href="#" class="hover:text-blue-600">Services</a>
                <a href="#" class="hover:text-blue-600">Contact</a>
            </nav>

            <button class="md:hidden" onclick="openDrawer()">☰</button>
        </div>

        <div id="mobileMenu" class="hidden md:hidden bg-gray-100 p-4 space-y-3">
            <a href="#" class="block hover:text-blue-600">Home</a>
            <a href="#" class="block hover:text-blue-600">About</a>
            <a href="#" class="block hover:text-blue-600">Services</a>
            <a href="#" class="block hover:text-blue-600">Contact</a>
        </div>
    </header>


    <div id="overlay" class="fixed inset-0 bg-black bg-opacity-40 hidden" onclick="closeDrawer()"></div>

    <div id="drawer"
        class="fixed top-0 right-0 w-80 h-full bg-white shadow-lg transform translate-x-full transition-transform duration-300 ease-in-out">

        <div class="flex items-center justify-between px-4 py-3 border-b">
            <h2 class="text-lg font-semibold">Drawer Title</h2>
            <button onclick="closeDrawer()" class="text-gray-500 hover:text-red-600">&times;</button>
        </div>

        <div class="p-4 space-y-3">
            <p class="text-gray-700">This is a custom Tailwind drawer. You can place any content here.</p>

            <a href="#" class="block px-4 py-2 rounded-lg hover:bg-gray-100 text-gray-700">Dashboard</a>
            <a href="#" class="block px-4 py-2 rounded-lg hover:bg-gray-100 text-gray-700">Users</a>
            <a href="#" class="block px-4 py-2 rounded-lg hover:bg-gray-100 text-gray-700">Settings</a>
        </div>
    </div>



    <main class="max-w-7xl mx-auto p-6">
        @yield('content')
    </main>

    <footer class="bg-blue-600 text-gray-200 py-8 mt-12">
        <div class="max-w-7xl mx-auto px-4 flex flex-col md:flex-row justify-between items-center">
            <p class="text-sm md:text-base">&copy; {{ date('Y') }} BooksNout. All rights reserved.</p>
            <div class="flex space-x-6 mt-4 md:mt-0">
                <a href="#" class="hover:text-white transition duration-300">
                    <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                        <path
                            d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.877v-6.987h-2.54v-2.89h2.54v-2.205c0-2.507 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562v1.878h2.773l-.443 2.89h-2.33v6.987C18.343 21.128 22 16.991 22 12z" />
                    </svg>
                </a>
                <a href="#" class="hover:text-white transition duration-300">
                    <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                        <path
                            d="M24 4.557a9.83 9.83 0 01-2.828.775 4.932 4.932 0 002.165-2.724 9.868 9.868 0 01-3.127 1.195 4.916 4.916 0 00-8.384 4.482A13.944 13.944 0 011.671 3.149 4.917 4.917 0 003.195 9.723 4.9 4.9 0 01.964 9.1v.062a4.918 4.918 0 003.946 4.827 4.902 4.902 0 01-2.212.084 4.919 4.919 0 004.59 3.417A9.867 9.867 0 010 19.54a13.94 13.94 0 007.548 2.212c9.056 0 14.01-7.506 14.01-14.01 0-.213-.005-.425-.014-.636A10.025 10.025 0 0024 4.557z" />
                    </svg>
                </a>
                <a href="#" class="hover:text-white transition duration-300">
                    <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                        <path
                            d="M12 2.163c3.204 0 3.584.012 4.85.07 1.366.062 2.633.34 3.608 1.314.975.974 1.252 2.241 1.314 3.608.058 1.266.07 1.646.07 4.85s-.012 3.584-.07 4.85c-.062 1.366-.34 2.633-1.314 3.608-.974.975-2.241 1.252-3.608 1.314-1.266.058-1.646.07-4.85.07s-3.584-.012-4.85-.07c-1.366-.062-2.633-.34-3.608-1.314-.975-.974-1.252-2.241-1.314-3.608C2.175 15.584 2.163 15.204 2.163 12s.012-3.584.07-4.85c.062-1.366.34-2.633 1.314-3.608C4.522 2.573 5.789 2.296 7.155 2.234 8.421 2.175 8.801 2.163 12 2.163zm0 1.838c-3.167 0-3.543.012-4.795.07-1.01.047-1.556.22-1.92.366a3.3 3.3 0 00-1.206.782 3.3 3.3 0 00-.782 1.206c-.146.364-.319.91-.366 1.92-.058 1.252-.07 1.628-.07 4.795s.012 3.543.07 4.795c.047 1.01.22 1.556.366 1.92.184.456.426.868.782 1.206.338.338.75.598 1.206.782.364.146.91.319 1.92.366 1.252.058 1.628.07 4.795.07s3.543-.012 4.795-.07c1.01-.047 1.556-.22 1.92-.366a3.3 3.3 0 001.206-.782 3.3 3.3 0 00.782-1.206c.146-.364.319-.91.366-1.92.058-1.252.07-1.628.07-4.795s-.012-3.543-.07-4.795c-.047-1.01-.22-1.556-.366-1.92a3.3 3.3 0 00-.782-1.206 3.3 3.3 0 00-1.206-.782c-.364-.146-.91-.319-1.92-.366-1.252-.058-1.628-.07-4.795-.07zm0 4.838a5 5 0 110 10 5 5 0 010-10zm0 1.838a3.162 3.162 0 100 6.324 3.162 3.162 0 000-6.324zm6.406-1.838a1.188 1.188 0 11-2.376 0 1.188 1.188 0 012.376 0z" />
                    </svg>
                </a>
            </div>
        </div>
    </footer>



    <script>
        function toggleMobileMenu() {
            document.getElementById('mobileMenu').classList.toggle('hidden');
        }

        function openDrawer() {
            document.getElementById('drawer').classList.remove('translate-x-full');
            document.getElementById('overlay').classList.remove('hidden');
        }

        function closeDrawer() {
            document.getElementById('drawer').classList.add('translate-x-full');
            document.getElementById('overlay').classList.add('hidden');
        }
    </script>
</body>

</html>
