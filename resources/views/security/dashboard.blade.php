<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Security Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium mb-4">{{ __('Welcome, Security Officer!') }}</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="text-md font-medium mb-2">{{ __("Your Information") }}</h4>
                            <p><strong>{{ __("Name") }}:</strong> {{ Auth::user()->name }}</p>
                            <p><strong>{{ __("Email") }}:</strong> {{ Auth::user()->email }}</p>
                            <p><strong>{{ __("Role") }}:</strong> {{ ucfirst(Auth::user()->role) }}</p>
                        </div>
                        
                        <div class="text-center">
                            <h4 class="text-md font-medium mb-2">{{ __("Your QR Login Code") }}</h4>
                            @if(Auth::user()->qr_token)
                                <div class="mb-4">
                                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ url('/qr-login/' . Auth::user()->qr_token) }}" alt="QR Code" class="mx-auto border border-gray-300 rounded">
                                </div>
                                <p class="text-sm text-gray-600 mb-4">{{ __("Scan this to login instantly") }}</p>
                                <form action="{{ route('qr.regenerate') }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">
                                        {{ __("Regenerate QR") }}
                                    </button>
                                </form>
                            @else
                                <p class="text-red-500">{{ __("QR Code not available") }}</p>
                            @endif
                        </div>
                    </div>
                    
                    <div class="mt-8">
                        <h4 class="text-md font-medium mb-4">{{ __("Security Operations") }}</h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="bg-red-50 p-4 rounded">
                                <h5 class="font-medium mb-2">{{ __("Entry/Exit Log") }}</h5>
                                <p class="text-sm text-gray-600">{{ __("Monitor campus entry/exit") }}</p>
                            </div>
                            <div class="bg-yellow-50 p-4 rounded">
                                <h5 class="font-medium mb-2">{{ __("Gatepass Verification") }}</h5>
                                <p class="text-sm text-gray-600">{{ __("Verify student gatepasses") }}</p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded">
                                <h5 class="font-medium mb-2">{{ __("Security Reports") }}</h5>
                                <p class="text-sm text-gray-600">{{ __("Generate security reports") }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
