<div class="min-h-screen bg-gradient-to-br from-blue-50 to-purple-50 py-12">
    <div class="max-w-2xl mx-auto px-4">
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <!-- Course Info -->
            <div class="mb-8 pb-6 border-b border-gray-200">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Complete Payment</h1>
                <p class="text-gray-600">You're enrolling in:</p>
                <h2 class="text-xl font-semibold text-blue-600 mt-2">{{ $course->title }}</h2>
            </div>

            <!-- Payment Details -->
            <div class="bg-blue-50 rounded-xl p-6 mb-6">
                <div class="flex justify-between items-center mb-4">
                    <span class="text-gray-700 font-medium">Course Price:</span>
                    <div class="text-right">
                        <span class="text-2xl font-bold text-blue-600">${{ number_format($course->price, 2) }} USD</span>
                        <p class="text-sm text-gray-600">≈ {{ number_format($course->price * 1300) }} RWF</p>
                    </div>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-700 font-medium">Payment Method:</span>
                    <span class="text-gray-800 font-semibold">Mobile Money (MTN/Airtel)</span>
                </div>
            </div>

            @if(session()->has('message'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('message') }}
                </div>
            @endif

            @if(session()->has('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Payment Form -->
            <form wire:submit.prevent="processPayment" class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Mobile Money Phone Number *
                    </label>
                    <input 
                        wire:model="phone" 
                        type="tel" 
                        placeholder="078xxxxxxx"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 text-lg"
                        required
                        {{ $processing ? 'disabled' : '' }}
                    >
                    @error('phone') 
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span> 
                    @enderror
                    <p class="text-sm text-gray-500 mt-2">
                        Enter your MTN or Airtel Money number. You will receive a payment prompt on your phone.
                    </p>
                </div>

                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                    <p class="text-sm text-yellow-800">
                        <strong>Note:</strong> After clicking "Pay Now", you will receive a USSD prompt on your phone. 
                        Enter your Mobile Money PIN to complete the payment.
                    </p>
                </div>

                <button 
                    type="submit" 
                    class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-4 rounded-lg font-bold text-lg hover:from-blue-700 hover:to-purple-700 transition disabled:opacity-50 disabled:cursor-not-allowed"
                    {{ $processing ? 'disabled' : '' }}
                >
                    @if($processing)
                        <span class="flex items-center justify-center gap-2">
                            <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Processing...
                        </span>
                    @else
                        Pay {{ number_format($course->price * 1300) }} RWF Now
                    @endif
                </button>

                <a href="{{ route('course.details', $course->id) }}" class="block text-center text-gray-600 hover:text-gray-800 mt-4">
                    ← Cancel and go back
                </a>
            </form>
        </div>
    </div>
</div>
