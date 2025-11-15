@extends('guest.layouts.app')

@section('title', 'Daftar Akun')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

    body {
        font-family: 'Poppins', sans-serif;
    }

    .register-container {
        background-image: url('{{ asset('images/asa.jpg') }}');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    }

    .glass-effect {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border-radius: 20px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    }

    .form-input {
        transition: all 0.3s ease;
        border: 1px solid #e2e8f0;
    }

    .form-input:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
    }

    .btn-accent {
        background: linear-gradient(135deg, #4f46e5, #7c3aed);
        transition: all 0.3s ease;
    }

    .btn-accent:hover {
        background: linear-gradient(135deg, #4338ca, #6d28d9);
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(79, 70, 229, 0.2);
    }
</style>

<div class="min-h-screen flex items-center justify-center register-container py-12 px-4">
    <div class="w-full max-w-md glass-effect p-8 mx-4">
        <h2 class="text-3xl font-bold text-center text-gray-800 mb-6">Daftar Akun Baru</h2>
        <p class="text-center text-gray-600 mb-8">Silakan isi data Anda untuk membuat akun</p>

        {{-- Notifikasi Error --}}
        @if ($errors->any())
            <div class="mb-4 bg-red-50 text-red-700 p-4 rounded-lg border border-red-200">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Notifikasi Sukses --}}
        @if (session('success'))
            <div class="mb-4 bg-green-50 text-green-700 p-4 rounded-lg border border-green-200">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5.121 17.804A4 4 0 0112 15h0a4 4 0 016.879 2.804M12 12a5 5 0 100-10 5 5 0 000 10z" />
                        </svg>
                    </div>
                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                        class="pl-10 form-input block w-full rounded-lg py-3 px-4 focus:outline-none"
                        placeholder="Nama lengkap" required>
                </div>
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Alamat Email</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                        </svg>
                    </div>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                        class="pl-10 form-input block w-full rounded-lg py-3 px-4 focus:outline-none"
                        placeholder="nama@email.com" required>
                </div>
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Kata Sandi</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <input type="password" id="password" name="password"
                        class="pl-10 form-input block w-full rounded-lg py-3 px-4 focus:outline-none"
                        placeholder="Masukkan kata sandi" required>
                </div>
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Kata Sandi</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zM12 11a4 4 0 100-8 4 4 0 000 8z" />
                        </svg>
                    </div>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                        class="pl-10 form-input block w-full rounded-lg py-3 px-4 focus:outline-none"
                        placeholder="Ulangi kata sandi" required>
                </div>
            </div>

            <button type="submit"
                class="w-full btn-accent text-white font-semibold py-3.5 rounded-lg transition-all duration-300 flex justify-center items-center">
                <span>Daftar Sekarang</span>
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                </svg>
            </button>
        </form>

        <p class="mt-8 text-center text-sm text-gray-600">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-medium text-accent hover:text-accent-dark transition-colors">
                Masuk di sini
            </a>
        </p>
    </div>
</div>
@endsection
