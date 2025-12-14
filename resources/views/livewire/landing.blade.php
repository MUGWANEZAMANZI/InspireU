<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-purple-50">
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="text-center">
                <h1 class="text-5xl md:text-6xl font-bold mb-6">
                    Welcome to InspireU 🎓
                </h1>
                <p class="text-xl md:text-2xl mb-8 text-blue-100">
                    Transform Your Future with World-Class Online Learning
                </p>
                <div class="flex justify-center gap-4">
                    @auth
                        <a href="{{ route(auth()->user()->role . '.dashboard') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-blue-50 transition">
                            Go to Dashboard
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-blue-50 transition">
                            Get Started Free
                        </a>
                        <a href="{{ route('login') }}" class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-blue-600 transition">
                            Sign In
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex flex-col md:flex-row gap-4 items-center justify-between">
                <h2 class="text-2xl font-bold text-gray-800">Explore Courses</h2>
                
                <div class="flex flex-wrap gap-3 items-center w-full md:w-auto">
                    <select wire:model.live="filterCategory" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }} ({{ $cat->courses_count }})</option>
                        @endforeach
                    </select>

                    <select wire:model.live="levelFilter" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">All Levels</option>
                        <option value="beginner">Beginner</option>
                        <option value="intermediate">Intermediate</option>
                        <option value="advanced">Advanced</option>
                    </select>

                    <select wire:model.live="priceFilter" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">All Prices</option>
                        <option value="free">Free</option>
                        <option value="paid">Paid</option>
                    </select>

                    <input
                        wire:model.live.debounce.300ms="searchTerm"
                        type="text"
                        placeholder="🔍 Search courses..."
                        class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent w-full md:w-64"
                    >
                </div>
            </div>
        </div>
    </div>

    <!-- Courses Grid -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
        @if($courses->count())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($courses as $course)
                    <div wire:key="{{ $course->id }}" class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                        <div class="h-48 bg-gradient-to-br from-blue-400 to-purple-500 relative">
                            <div class="absolute top-4 right-4">
                                @if($course->is_free)
                                    <span class="bg-green-500 text-white px-3 py-1 rounded-full text-sm font-semibold">FREE</span>
                                @else
                                    <span class="bg-yellow-500 text-white px-3 py-1 rounded-full text-sm font-semibold">${{ number_format($course->price, 2) }}</span>
                                @endif
                            </div>
                            <div class="absolute bottom-4 left-4">
                                <span class="bg-white/90 text-gray-800 px-3 py-1 rounded-full text-xs font-medium">
                                    {{ ucfirst($course->level) }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="p-6">
                            <div class="flex items-center gap-2 mb-3">
                                <span class="text-sm text-blue-600 font-semibold">{{ $course->category->name }}</span>
                            </div>
                            
                            <h3 class="font-bold text-xl text-gray-800 mb-2 line-clamp-2">{{ $course->title }}</h3>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $course->description }}</p>
                            
                            <div class="flex items-center gap-2 mb-4">
                                <div class="w-8 h-8 bg-gradient-to-br from-blue-400 to-purple-500 rounded-full flex items-center justify-center text-white font-bold">
                                    {{ substr($course->teacher->name, 0, 1) }}
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-800">{{ $course->teacher->name }}</p>
                                </div>
                            </div>

                            <div class="flex items-center justify-between text-sm text-gray-600 mb-4">
                                <div class="flex items-center gap-1">
                                    <span>⭐</span>
                                    <span class="font-semibold">{{ number_format($course->average_rating, 1) }}</span>
                                    <span>({{ $course->reviews->count() }})</span>
                                </div>
                                <div>
                                    👥 {{ $course->total_students }} students
                                </div>
                            </div>

                            <a href="{{ route('course.details', $course->id) }}" class="block w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white text-center py-3 rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 transition">
                                View Course
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-12">
                {{ $courses->links() }}
            </div>
        @else
            <div class="text-center py-20">
                <div class="text-6xl mb-4">📚</div>
                <p class="text-xl text-gray-600 mb-2">No courses found</p>
                <p class="text-gray-500">Try adjusting your filters or search terms</p>
            </div>
        @endif
    </div>
</div>

