<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - Ijmaa Foundation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            background-color: #2B352F;
        }
    </style>
</head>
<body class="antialiased font-sans">
    <div class="min-h-screen flex flex-col items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        
        <!-- Sign In Card -->
        <div class="w-full max-w-[440px]">
            <div class="bg-white rounded-[2.5rem] shadow-2xl p-10 md:p-12">
                {{-- Foundation Branding (Logo) moved inside --}}
                <div class="mb-10 flex justify-center">
                    <a href="/">
                        <img src="/images/logo/Ijma-logo.png" alt="Ijmaa Foundation" class="h-24 w-auto transition-transform hover:scale-105" />
                    </a>
                </div>

                <!-- Card Header -->
                <div class="mb-8 text-center">
                    <h2 class="text-[32px] font-bold text-gray-900 leading-tight">Sign In</h2>
                    <p class="text-gray-500 mt-1 font-medium">Please enter your credentials to access the foundation portal.</p>
                </div>

                <!-- Session Status -->
                @if (session('status'))
                    <div class="mb-4 text-sm font-medium text-green-600">
                        {{ session('status') }}
                    </div>
                @endif

                <!-- Sign In Form -->
                <form class="space-y-6" method="POST" action="{{ route('login') }}">
                    @csrf
                    
                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block text-sm font-bold text-gray-700 mb-2">
                            Email Address <span class="text-red-500 text-xs">*</span>
                        </label>
                        <input 
                            id="email" 
                            name="email"
                            type="email" 
                            value="{{ old('email') }}"
                            required 
                            autofocus
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#28A375] focus:border-transparent text-gray-900 placeholder-gray-400 @error('email') border-red-500 @enderror" 
                            placeholder="you@example.com"
                        >
                        @error('email')
                            <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-bold text-gray-700 mb-2">
                            Password <span class="text-red-500 text-xs">*</span>
                        </label>
                        <div class="relative">
                            <input 
                                id="password" 
                                name="password"
                                type="password" 
                                required 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#28A375] focus:border-transparent text-gray-900 placeholder-gray-400 @error('password') border-red-500 @enderror" 
                                placeholder="Enter your password"
                            >
                            <button type="button" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-[#28A375]" onclick="togglePassword()">
                                <i data-lucide="eye" class="w-5 h-5 opacity-60" id="toggleIcon"></i>
                            </button>
                        </div>
                        @error('password')
                            <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input 
                                id="remember-me" 
                                name="remember"
                                type="checkbox" 
                                class="h-4 w-4 text-[#28A375] border-gray-300 rounded focus:ring-[#28A375]"
                            >
                            <label for="remember-me" class="ml-2 block text-sm text-gray-600">
                                Remember me for 30 days
                            </label>
                        </div>
                        @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-sm font-bold text-[#28A375] hover:text-[#229967]">
                            Forgot password?
                        </a>
                        @endif
                    </div>

                    <!-- Sign In Button -->
                    <button 
                        type="submit" 
                        class="w-full py-3 px-4 bg-[#28A375] text-white rounded-lg text-sm font-bold hover:bg-[#229967] focus:outline-none transition-colors"
                    >
                        Sign In
                    </button>
                </form>
            </div>
            
            <div class="mt-8 text-center">
                <p class="text-sm text-gray-500">© 2026 Ijmaa Foundation. All rights reserved.</p>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();

        // Toggle password visibility
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.setAttribute('data-lucide', 'eye-off');
            } else {
                passwordInput.type = 'password';
                toggleIcon.setAttribute('data-lucide', 'eye');
            }
            
            lucide.createIcons();
        }

        function copyToClipboard(text) {
            navigator.clipboard.writeText(text);
            // Optional: show a small toast or notification
        }
    </script>
</body>
</html>
