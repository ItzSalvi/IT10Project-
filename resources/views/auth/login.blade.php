<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-eco-50 py-8 sm:py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-sm sm:max-w-md w-full">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="mx-auto mb-8 flex justify-center">
                    <x-application-logo class="w-32 h-16 sm:w-40 sm:h-20 md:w-48 md:h-24 lg:w-56 lg:h-28 xl:w-64 xl:h-32" />
                </div>
                <h2 class="text-2xl sm:text-3xl font-bold text-earth-800">Welcome Back</h2>
                <p class="mt-2 text-sm text-eco-600">Sign in to your bottle recycling account</p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <!-- Login Form -->
            <div class="card-eco p-6 sm:p-8">
                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-earth-700 mb-2">
                            Email Address
                        </label>
                        <input id="email" 
                               name="email" 
                               type="email" 
                               autocomplete="email" 
                               required 
                               value="{{ old('email') }}"
                               class="input-eco w-full px-3 py-3 @error('email') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror" 
                               placeholder="Enter your email">
                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-earth-700 mb-2">
                            Password
                        </label>
                        <input id="password" 
                               name="password" 
                               type="password" 
                               autocomplete="current-password" 
                               required
                               class="input-eco w-full px-3 py-3 @error('password') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror" 
                               placeholder="Enter your password">
                        @error('password')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input id="remember_me" 
                                   name="remember" 
                                   type="checkbox" 
                                   class="h-4 w-4 text-eco-600 focus:ring-eco-500 border-eco-300 rounded">
                            <label for="remember_me" class="ml-2 block text-sm text-earth-700">
                                Remember me
                            </label>
                        </div>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-sm text-eco-600 hover:text-eco-700 font-medium transition-colors duration-200">
                                Forgot password?
                            </a>
                        @endif
                    </div>

                    <!-- Login Button -->
                    <div>
                        <button type="submit" 
                                class="btn-eco-primary w-full py-3 text-sm sm:text-base">
                            Sign In
                        </button>
                    </div>

                    <!-- Register Link -->
                    <div class="text-center">
                        <p class="text-sm text-eco-600">
                            Don't have an account? 
                            <a href="{{ route('register') }}" class="font-medium text-eco-600 hover:text-eco-700 transition-colors duration-200">
                                Create one here
                            </a>
                        </p>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-guest-layout>
