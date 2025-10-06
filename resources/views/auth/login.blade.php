<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-eco-50 via-white to-sage-50 py-8 sm:py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md sm:max-w-lg w-full">
            <!-- Header Section with Enhanced Visual Appeal -->
            <div class="text-center mb-10">
                <div class="mx-auto mb-8 flex justify-center transform hover:scale-105 transition-transform duration-300">
                    <x-application-logo class="w-40 h-20 sm:w-48 sm:h-24 md:w-56 md:h-28 lg:w-64 lg:h-32 xl:w-72 xl:h-36 drop-shadow-lg" />
                </div>
                <div class="space-y-3">
                    <h1 class="text-3xl sm:text-4xl font-bold text-earth-800 tracking-tight">
                        Welcome Back
                    </h1>
                    <p class="text-base sm:text-lg text-eco-600 font-medium">
                        Log in to your bottle recycling account
                    </p>
                    <div class="w-16 h-1 bg-gradient-to-r from-eco-400 to-sage-400 mx-auto rounded-full"></div>
                </div>
            </div>

            <!-- Session Status with Enhanced Styling -->
            <x-auth-session-status class="mb-6" :status="session('status')" />

            <!-- Enhanced Login Form Card -->
            <div class="card-eco-gradient p-8 sm:p-10 shadow-lg border-0 backdrop-blur-sm">
                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <!-- Email Address with Enhanced Styling -->
                    <div class="space-y-2">
                        <label for="email" class="block text-sm font-semibold text-earth-700 mb-3">
                            Email Address
                        </label>
                        <div class="relative">
                            <input id="email" 
                                   name="email" 
                                   type="email" 
                                   autocomplete="email" 
                                   required 
                                   value="{{ old('email') }}"
                                   class="input-eco w-full px-4 py-4 pl-12 text-base border-2 focus:border-eco-400 focus:ring-4 focus:ring-eco-100 transition-all duration-200 @error('email') border-red-300 focus:ring-red-100 focus:border-red-400 @enderror" 
                                   placeholder="Enter your email address">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-eco-400"></i>
                            </div>
                        </div>
                        @error('email')
                            <div class="flex items-center mt-2 text-sm text-red-600">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Password with Enhanced Styling -->
                    <div class="space-y-2">
                        <label for="password" class="block text-sm font-semibold text-earth-700 mb-3">
                            Password
                        </label>
                        <div class="relative">
                            <input id="password" 
                                   name="password" 
                                   type="password" 
                                   autocomplete="current-password" 
                                   required
                                   class="input-eco w-full px-4 py-4 pl-12 text-base border-2 focus:border-eco-400 focus:ring-4 focus:ring-eco-100 transition-all duration-200 @error('password') border-red-300 focus:ring-red-100 focus:border-red-400 @enderror" 
                                   placeholder="Enter your password">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-eco-400"></i>
                            </div>
                        </div>
                        @error('password')
                            <div class="flex items-center mt-2 text-sm text-red-600">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Remember Me & Forgot Password with Enhanced Layout -->
                    <div class="flex items-center justify-between pt-2">
                        <div class="flex items-center">
                            <input id="remember_me" 
                                   name="remember" 
                                   type="checkbox" 
                                   class="h-5 w-5 text-eco-600 focus:ring-eco-500 border-eco-300 rounded transition-colors duration-200">
                            <label for="remember_me" class="ml-3 block text-sm font-medium text-earth-700 cursor-pointer">
                                Remember me
                            </label>
                        </div>
                    </div>

                    <!-- Enhanced Login Button -->
                    <div class="pt-4">
                        <button type="submit" 
                                class="btn-eco-primary w-full py-4 text-base font-semibold shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 focus:outline-none focus:ring-4 focus:ring-eco-200">
                            <i class="fas fa-sign-in-alt mr-2"></i>
                            LOGIN
                        </button>
                    </div>

                    <!-- Enhanced Register Link -->
                    <div class="text-center pt-4 border-t border-eco-100">
                        <p class="text-sm text-eco-600 mb-2">
                            New to our platform?
                        </p>
                        <a href="{{ route('register') }}" class="inline-flex items-center text-sm font-semibold text-eco-600 hover:text-eco-700 transition-all duration-200 hover:underline">
                            <i class="fas fa-user-plus mr-2"></i>
                            Create your account here
                        </a>
                    </div>
                </form>
            </div>

            <!-- Additional Info Section -->
            <div class="mt-8 text-center">
                <div class="bg-white/80 backdrop-blur-sm rounded-lg p-4 border border-eco-100">
                    <p class="text-xs text-eco-500">
                        <i class="fas fa-shield-alt mr-1"></i>
                        Your data is protected with enterprise-grade security
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
