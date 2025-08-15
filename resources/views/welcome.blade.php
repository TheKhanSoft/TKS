<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Kashif Ahmad Khan - Portfolio</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-50 dark:bg-black">
        <div class="bg-gray-50 text-black/50 dark:bg-black dark:text-white/50">
            <div class="relative min-h-screen flex flex-col items-center justify-center">
                <div class="relative w-full max-w-2xl px-6 lg:max-w-7xl">
                    <header class="py-10">
                        <div class="flex flex-col items-center">
                            <h1 class="text-4xl font-semibold text-black dark:text-white">Kashif Ahmad Khan</h1>
                            <p class="mt-2 text-lg text-gray-600 dark:text-gray-400">TheKhanSoft (TKS)</p>
                            <p class="mt-4 text-xl text-gray-800 dark:text-gray-200">Software Developer / Programmer</p>
                        </div>
                    </header>

                    <main class="mt-6">
                        <div class="p-6 bg-white dark:bg-zinc-900 rounded-lg shadow-[0px_14px_34px_0px_rgba(0,0,0,0.08)]">
                            <h2 class="text-2xl font-semibold text-black dark:text-white">About Me</h2>
                            <p class="mt-4 text-gray-700 dark:text-gray-300">
                                I am a passionate software developer with experience in creating web-based and desktop-based applications. I specialize in a variety of technologies and I am always eager to learn and grow.
                            </p>
                        </div>

                        <div class="mt-6 p-6 bg-white dark:bg-zinc-900 rounded-lg shadow-[0px_14px_34px_0px_rgba(0,0,0,0.08)]">
                            <h2 class="text-2xl font-semibold text-black dark:text-white">Skills</h2>
                            <ul class="mt-4 space-y-2 text-gray-700 dark:text-gray-300">
                                <li>C#, ASP.NET (Core/MVC)</li>
                                <li>Laravel, PHP</li>
                                <li>Blazor, Livewire</li>
                                <li>Windows Forms (WinForm)</li>
                            </ul>
                        </div>

                        <div class="mt-6 p-6 bg-white dark:bg-zinc-900 rounded-lg shadow-[0px_14px_34px_0px_rgba(0,0,0,0.08)]">
                            <h2 class="text-2xl font-semibold text-black dark:text-white">Experience</h2>
                            <div class="mt-4">
                                <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-200">Programmer</h3>
                                <p class="text-gray-600 dark:text-gray-400">Abdul Wali Khan University Mardan (AWKUM)</p>
                            </div>
                        </div>
                    </main>

                    <footer class="py-16 text-center text-sm text-black dark:text-white/70">
                        <p>&copy; {{ date('Y') }} Kashif Ahmad Khan (TheKhanSoft). All rights reserved.</p>
                    </footer>
                </div>
            </div>
        </div>
    </body>
</html>
