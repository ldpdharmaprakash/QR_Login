@extends('layouts.auth')

@section('title', 'Profile')
@section('subtitle', 'Update your account information')

@section('content')
<div class="bg-white shadow rounded-lg">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-medium text-gray-900">Profile Settings</h3>
    </div>
    
    <div class="p-6">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="space-y-6">
                <!-- Personal Information -->
                <div>
                    <h4 class="text-md font-medium text-gray-900 mb-4">Personal Information</h4>
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
                            <input id="name" name="name" type="text" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                value="{{ Auth::user()->name }}">
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                            <input id="email" name="email" type="email" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                value="{{ Auth::user()->email }}">
                        </div>
                    </div>
                </div>

                <!-- Account Information -->
                <div>
                    <h4 class="text-md font-medium text-gray-900 mb-4">Account Information</h4>
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Account Type</label>
                            <input type="text" value="{{ ucfirst(Auth::user()->role) }}" disabled
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-50 sm:text-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Member Since</label>
                            <input type="text" value="{{ Auth::user()->created_at->format('M d, Y') }}" disabled
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-50 sm:text-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">QR Token Status</label>
                            <input type="text" value="{{ Auth::user()->qr_token ? 'Active' : 'Not Generated' }}" disabled
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-50 sm:text-sm">
                        </div>
                    </div>
                </div>

                <!-- QR Code Section -->
                <div>
                    <h4 class="text-md font-medium text-gray-900 mb-4">Your QR Code</h4>
                    @if(Auth::user()->qr_token)
                        <div class="flex items-center space-x-6">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data={{ url('/auth/qr/' . Auth::user()->qr_token) }}" 
                                 alt="Your QR Code" 
                                 class="border border-gray-300 rounded">
                            <div>
                                <p class="text-sm text-gray-600">Your personal QR code is active and ready for use.</p>
                                        <form action="{{ route('regenerate-qr') }}" method="POST" class="mt-2 inline">
                                            @csrf
                                            <button type="submit" class="bg-blue-500 text-white px-3 py-1 rounded text-sm hover:bg-blue-600">
                                                Regenerate QR
                                            </button>
                                        </form>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-4 text-gray-500">
                            <p>No QR code generated yet.</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <a href="{{ route('dashboard') }}" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 mr-3">
                    Cancel
                </a>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                    Update Profile
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('footer')
    <p class="mt-2 text-sm text-gray-600">
        <a href="{{ route('dashboard') }}" class="font-medium text-blue-600 hover:text-blue-500">
            ← Back to Dashboard
        </a>
    </p>
@endsection
