@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center py-8">
    <div class="max-w-md w-full">
        <!-- Header -->
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center text-blue-600 hover:text-blue-700">
                <i class="fas fa-home text-2xl mr-2"></i>
                <span class="text-xl font-bold">Ký Túc Xá</span>
            </a>
            <h2 class="text-2xl font-bold mt-4 text-gray-800">@yield('auth-title')</h2>
            <p class="text-gray-600">@yield('auth-description')</p>
        </div>

        <!-- Messages -->
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <!-- Content -->
        <div class="bg-white rounded-lg shadow-md p-6">
            @yield('auth-content')
        </div>
    </div>
</div>
@endsection