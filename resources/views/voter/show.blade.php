@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-bold">Voter Details</h1>
                    <div class="space-x-2">
                        <a href="{{ route('voters.edit', $voter) }}" 
                           class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Edit
                        </a>
                        <a href="{{ route('voters.index') }}" 
                           class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Back to List
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Personal Information</h3>
                        
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Full Name</label>
                                <p class="text-lg text-gray-900">{{ $voter->first_name }} {{ $voter->last_name }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Date of Birth</label>
                                <p class="text-gray-900">{{ $voter->date_of_birth->format('F j, Y') }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Age</label>
                                <p class="text-gray-900">{{ $voter->age }} years old</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-600">State</label>
                                <p class="text-gray-900">{{$voter->state }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Contact Information</h3>
                        
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Phone Number</label>
                                <p class="text-gray-900">{{ $voter->phone }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Address</label>
                                <p class="text-gray-900">{{ $voter->address }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-600">Registered On</label>
                                <p class="text-gray-900">{{ $voter->created_at->format('F j, Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex justify-end space-x-2">
                    <form action="{{ route('voters.destroy', $voter) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded"
                                onclick="return confirm('Are you sure you want to delete this voter?')">
                            Delete Voter
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection