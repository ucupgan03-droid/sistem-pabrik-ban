<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-black relative overflow-hidden py-10">
        <!-- Efek Cahaya Latar Belakang -->
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden z-0">
            <div class="absolute -top-1/2 -right-1/2 w-full h-full bg-cyan-600 rounded-full blur-[150px] opacity-20"></div>
            <div class="absolute -bottom-1/2 -left-1/2 w-full h-full bg-blue-600 rounded-full blur-[150px] opacity-20"></div>
        </div>

        <!-- Kotak Form Neon -->
        <div class="relative z-10 w-full max-w-lg p-1">
            <!-- Garis Glowing -->
            <div class="absolute inset-0 bg-gradient-to-r from-cyan-400 via-blue-500 to-purple-600 rounded-2xl blur-md opacity-70 animate-pulse"></div>
            
            <!-- Isi Form -->
            <div class="relative bg-gray-900 border border-gray-700 rounded-2xl p-8 md:p-10 shadow-2xl">
                <div class="text-center mb-6">
                    <h2 class="text-3xl font-extrabold text-white tracking-wide">Create Account</h2>
                    <p class="text-cyan-400 mt-2 text-sm font-semibold tracking-widest uppercase">PT Ban Motor Jaya</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf
                    
                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-400 mb-1">Full Name</label>
                        <input id="name" type="text" name="name" :value="old('name')" required autofocus 
                            class="w-full px-4 py-3 bg-gray-800 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-cyan-500 transition-all" 
                            placeholder="Nama Lengkap Anda">
                        <x-input-error :messages="$errors->get('name')" class="mt-1 text-red-400 text-xs" />
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-400 mb-1">Email Address</label>
                        <input id="email" type="email" name="email" :value="old('email')" required 
                            class="w-full px-4 py-3 bg-gray-800 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-cyan-500 transition-all" 
                            placeholder="admin@email.com">
                        <x-input-error :messages="$errors->get('email')" class="mt-1 text-red-400 text-xs" />
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-400 mb-1">Password</label>
                        <input id="password" type="password" name="password" required 
                            class="w-full px-4 py-3 bg-gray-800 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-cyan-500 transition-all" 
                            placeholder="••••••••">
                        <x-input-error :messages="$errors->get('password')" class="mt-1 text-red-400 text-xs" />
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-400 mb-1">Confirm Password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required 
                            class="w-full px-4 py-3 bg-gray-800 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-cyan-500 transition-all" 
                            placeholder="••••••••">
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full bg-cyan-600 hover:bg-cyan-500 text-white font-bold py-3 px-4 rounded-lg shadow-[0_0_15px_rgba(8,145,178,0.5)] transition-all duration-300 transform hover:-translate-y-0.5">
                            Register Now
                        </button>
                    </div>
                </form>

                <p class="mt-6 text-center text-sm text-gray-500">
                    Sudah punya akun? 
                    <a href="{{ route('login') }}" class="text-cyan-400 hover:text-cyan-300 font-semibold transition">Masuk di sini</a>
                </p>
            </div>
        </div>
    </div>
</x-guest-layout>