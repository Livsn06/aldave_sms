<x-layouts.auth-layout title="Login">
    <div class="flex flex-col items-center justify-center min-h-screen px-6 py-8 bg-white">

        <a href="#" class="flex items-center mb-6 text-2xl font-semibold">
            <div
                class="w-12 h-12 rounded-full border-2 border-amber-500 flex items-center justify-center mr-2 shadow-lg">
                <span class="text-amber-600 font-serif italic text-2xl">S</span>
            </div>
            <span class="tracking-widest uppercase text-sm text-black font-bold">Management System</span>
        </a>

        <div class="w-full bg-white rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.1)] border border-zinc-100 sm:max-w-md">
            <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
                <h1 class="text-xl font-extrabold leading-tight tracking-tight text-black md:text-2xl">
                    Sign in to your account
                </h1>

                <form class="space-y-4 md:space-y-6" action="{{ route('auth.login') }}" method="POST">
                    @csrf

                    <div>
                        <label for="username" class="block mb-2 text-sm font-semibold text-zinc-700">Username</label>
                        <input type="text" name="username" id="username" value="{{ old('username') }}"
                            class="bg-zinc-50 border border-zinc-200 text-black sm:text-sm rounded-lg focus:ring-amber-500 focus:border-amber-500 block w-full p-2.5 placeholder-zinc-400 transition-all duration-200"
                            placeholder="JohnDoe@123" required>
                        @error('username')
                            <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block mb-2 text-sm font-semibold text-zinc-700">Password</label>
                        <input type="password" name="password" id="password" placeholder="••••••••"
                            class="bg-zinc-50 border border-zinc-200 text-black sm:text-sm rounded-lg focus:ring-amber-500 focus:border-amber-500 block w-full p-2.5 placeholder-zinc-400 transition-all duration-200"
                            required>
                        @error('password')
                            <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    @error('error')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                    @enderror
                    <button type="submit"
                        class="w-full text-black bg-amber-500 hover:bg-amber-400 focus:ring-4 focus:outline-none focus:ring-amber-500/50 font-bold rounded-lg text-sm px-5 py-2.5 text-center transition-all transform active:scale-[0.98] shadow-md">
                        Sign In
                    </button>

                    <p class="text-sm font-medium text-zinc-500 text-center">
                        Don’t have an account yet?
                        <a href="#" class="font-bold text-amber-600 hover:text-amber-700 hover:underline">Sign
                            up</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</x-layouts.auth-layout>
