@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100">
    <div class="container mx-auto px-4 py-16">
        <div class="text-center">
            <h1 class="text-5xl font-bold text-gray-900 mb-6">
                Welcome to Voter Registry
            </h1>
            <p class="text-xl text-gray-600 mb-8 max-w-2xl mx-auto">
                A secure platform to register and manage Voter information with email verification and age validation.
            </p>
            
            <div class="space-y-4 sm:space-y-0 sm:space-x-4 sm:flex sm:justify-center">
                @guest
                    <a href="{{ route('register') }}" 
                       class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg text-lg transition duration-200">
                        Get Started
                    </a>
                    <a href="{{ route('login') }}" 
                       class="inline-block bg-white hover:bg-gray-50 text-blue-600 font-bold py-3 px-8 rounded-lg text-lg border-2 border-blue-600 transition duration-200">
                        Sign In
                    </a>
                @else
                    @if(auth()->user()->hasVerifiedEmail())
                        <a href="{{ route('dashboard') }}" 
                           class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg text-lg transition duration-200">
                            Go to Dashboard
                        </a>
                    @else
                        <a href="{{ route('verification.notice') }}" 
                           class="inline-block bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-3 px-8 rounded-lg text-lg transition duration-200">
                            Verify Your Email
                        </a>
                    @endif
                @endguest
            </div>
        </div>
    </div>
</div>
@endsection