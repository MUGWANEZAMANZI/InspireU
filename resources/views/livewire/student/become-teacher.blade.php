<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-3xl mx-auto px-4">
        @if($existingRequest)
            <div class="bg-white rounded-xl shadow-lg p-8 text-center">
                <div class="text-6xl mb-4">
                    @if($existingRequest->status === 'pending')
                        ⏳
                    @elseif($existingRequest->status === 'approved')
                        ✅
                    @endif
                </div>
                
                @if($existingRequest->status === 'pending')
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">Request Pending</h2>
                    <p class="text-gray-600 mb-4">Your teacher request is currently under review by our admin team.</p>
                    <div class="bg-blue-50 rounded-lg p-6 text-left mt-6">
                        <h3 class="font-semibold text-gray-800 mb-3">Your Submission:</h3>
                        <p class="text-sm text-gray-700 mb-2"><strong>Expertise:</strong> {{ $existingRequest->expertise }}</p>
                        <p class="text-sm text-gray-700"><strong>Bio:</strong> {{ $existingRequest->bio }}</p>
                    </div>
                @elseif($existingRequest->status === 'approved')
                    <h2 class="text-2xl font-bold text-green-600 mb-2">Approved!</h2>
                    <p class="text-gray-600 mb-4">Congratulations! You are now a teacher on InspireU.</p>
                    <a href="{{ route('teacher.dashboard') }}" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                        Go to Teacher Dashboard →
                    </a>
                @endif
                
                <a href="{{ route('student.dashboard') }}" class="block text-gray-600 hover:text-gray-800 mt-6">
                    ← Back to Dashboard
                </a>
            </div>
        @else
            <div class="bg-white rounded-xl shadow-lg p-8">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Become a Teacher</h1>
                <p class="text-gray-600 mb-6">Share your knowledge and help students learn. Fill out the form below to apply.</p>

                @if(session()->has('message'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                        {{ session('message') }}
                    </div>
                @endif

                <form wire:submit.prevent="submitRequest" class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            About You <span class="text-red-500">*</span>
                        </label>
                        <textarea 
                            wire:model="bio" 
                            rows="5" 
                            class="w-full border border-gray-300 rounded-lg px-4 py-2"
                            placeholder="Tell us about yourself, your background, and why you want to teach..."
                            required
                        ></textarea>
                        @error('bio') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        <p class="text-xs text-gray-500 mt-1">Minimum 50 characters</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Area of Expertise <span class="text-red-500">*</span>
                        </label>
                        <input 
                            wire:model="expertise" 
                            type="text" 
                            class="w-full border border-gray-300 rounded-lg px-4 py-2"
                            placeholder="e.g., Web Development, Data Science, Marketing..."
                            required
                        >
                        @error('expertise') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Teaching/Professional Experience
                        </label>
                        <textarea 
                            wire:model="experience" 
                            rows="4" 
                            class="w-full border border-gray-300 rounded-lg px-4 py-2"
                            placeholder="Describe your relevant teaching or professional experience..."
                        ></textarea>
                        @error('experience') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                LinkedIn Profile
                            </label>
                            <input 
                                wire:model="linkedin" 
                                type="url" 
                                class="w-full border border-gray-300 rounded-lg px-4 py-2"
                                placeholder="https://linkedin.com/in/..."
                            >
                            @error('linkedin') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Portfolio/Website
                            </label>
                            <input 
                                wire:model="portfolio" 
                                type="url" 
                                class="w-full border border-gray-300 rounded-lg px-4 py-2"
                                placeholder="https://..."
                            >
                            @error('portfolio') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                        <p class="text-sm text-yellow-800">
                            <strong>Note:</strong> Once approved as a teacher, you will no longer be able to enroll in courses as a student. 
                            You can create and manage courses instead.
                        </p>
                    </div>

                    <div class="flex gap-4 pt-4">
                        <a href="{{ route('student.dashboard') }}" class="flex-1 bg-gray-200 text-gray-700 text-center py-3 rounded-lg hover:bg-gray-300 transition">
                            Cancel
                        </a>
                        <button type="submit" class="flex-1 bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition">
                            Submit Request
                        </button>
                    </div>
                </form>
            </div>
        @endif
    </div>
</div>
