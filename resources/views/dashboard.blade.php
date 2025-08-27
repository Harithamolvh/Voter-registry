@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-bold">Welcome, {{ auth()->user()->name }}!</h1>
                    <a href="{{ route('voters.create') }}" 
                       class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Add New Voter
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-blue-100 p-6 rounded-lg">
                        <h3 class="text-lg font-semibold text-blue-800">Total Voters</h3>
                        <p class="text-3xl font-bold text-blue-600">{{ $totalVoters }}</p>
                    </div>
                    
                    <div class="bg-green-100 p-6 rounded-lg">
                        <h3 class="text-lg font-semibold text-green-800">Today's Registrations</h3>
                        <p class="text-3xl font-bold text-green-600">{{ $todayRegistered }}</p>
                    </div>
                    
                    <div class="bg-purple-100 p-6 rounded-lg">
                        <h3 class="text-lg font-semibold text-purple-800">Voters in Attendance</h3>
                        <p class="text-3xl font-medium text-purple-600">{{ $attendedCount }}</p>
                    </div>
                </div>

                <div class="mt-6">
                    <a href="{{ route('voters.index') }}" 
                       class="text-blue-600 hover:text-blue-800 font-medium">
                        View All Voters →
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
