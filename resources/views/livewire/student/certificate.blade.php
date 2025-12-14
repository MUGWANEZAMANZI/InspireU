
<div>
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-purple-50 py-12">
        <div class="max-w-5xl mx-auto px-4">
            <div class="text-center mb-8">
                <button onclick="window.print()" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition print:hidden">
                    🖨️ Print Certificate
                </button>
                <a href="{{ route('student.course.viewer', $course->id) }}" class="ml-4 bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition print:hidden">
                    ← Back to Course
                </a>
            </div>

            <!-- Certificate -->
            <div class="bg-white rounded-2xl shadow-2xl p-12 border-8 border-double border-blue-600 relative overflow-hidden">
                <!-- Decorative corners -->
                <div class="absolute top-0 left-0 w-32 h-32 border-t-4 border-l-4 border-gold-400"></div>
                <div class="absolute top-0 right-0 w-32 h-32 border-t-4 border-r-4 border-gold-400"></div>
                <div class="absolute bottom-0 left-0 w-32 h-32 border-b-4 border-l-4 border-gold-400"></div>
                <div class="absolute bottom-0 right-0 w-32 h-32 border-b-4 border-r-4 border-gold-400"></div>

                <!-- Content -->
                <div class="text-center space-y-6">
                    <!-- Header -->
                    <div class="mb-8">
                        <h1 class="text-5xl font-bold text-blue-900 mb-2">Certificate of Completion</h1>
                        <div class="w-32 h-1 bg-gradient-to-r from-blue-600 to-purple-600 mx-auto"></div>
                    </div>

                    <p class="text-lg text-gray-600">This certifies that</p>

                    <!-- Student Name -->
                    <h2 class="text-4xl font-bold text-gray-900 border-b-2 border-gray-300 inline-block px-12 pb-2">
                        {{ Auth::user()->name }}
                    </h2>

                    <p class="text-lg text-gray-600">has successfully completed the course</p>

                    <!-- Course Title -->
                    <h3 class="text-3xl font-bold text-blue-800 px-8">
                        {{ $course->title }}
                    </h3>

                    <!-- Course Details -->
                    <div class="flex justify-center gap-12 text-gray-700 my-8">
                        <div>
                            <p class="font-semibold">Level</p>
                            <p class="text-blue-600 capitalize">{{ $course->level }}</p>
                        </div>
                        <div>
                            <p class="font-semibold">Duration</p>
                            <p class="text-blue-600">{{ $course->duration_hours ?? 'N/A' }} hours</p>
                        </div>
                        <div>
                            <p class="font-semibold">Completion Date</p>
                            <p class="text-blue-600">{{ $enrollment->completed_at->format('F d, Y') }}</p>
                        </div>
                    </div>

                    <!-- Instructor Signature Section -->
                    <div class="mt-12 flex justify-around items-end">
                        <div class="text-center">
                            <div class="border-t-2 border-gray-400 w-64 mx-auto mb-2"></div>
                            <p class="font-bold text-gray-800">{{ $course->instructor_name }}</p>
                            <p class="text-sm text-gray-600">{{ $course->instructor_title }}</p>
                            <p class="text-sm text-gray-500 mt-1">Course Instructor</p>
                        </div>

                        <div class="text-center">
                            <div class="border-t-2 border-gray-400 w-64 mx-auto mb-2"></div>
                            <p class="font-bold text-gray-800">InspireU Platform</p>
                            <p class="text-sm text-gray-600">Learning Management System</p>
                            <p class="text-sm text-gray-500 mt-1">Platform Administrator</p>
                        </div>
                    </div>

                    <!-- Certificate ID -->
                    <div class="mt-12 text-center">
                        <p class="text-xs text-gray-500">Certificate ID: INSP-{{ str_pad($enrollment->id, 6, '0', STR_PAD_LEFT) }}</p>
                        <p class="text-xs text-gray-500">Verify at: inspireu.edu/verify/{{ $enrollment->id }}</p>
                    </div>

                    <!-- Logo/Badge -->
                    <div class="mt-8">
                        <div class="w-24 h-24 mx-auto rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white text-4xl font-bold shadow-xl">
                            IU
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Info (print:hidden) -->
            <div class="mt-8 text-center text-gray-600 print:hidden">
                <p>🎉 Congratulations on completing the course!</p>
                <p class="text-sm mt-2">Share your achievement on social media and with your network.</p>
            </div>
        </div>
    </div>
    <style>
        @media print {
            body {
                margin: 0;
                padding: 0;
            }
            @page {
                size: landscape;
                margin: 0.5cm;
            }
        }

        .border-gold-400 {
            border-color: #fbbf24;
        }
    </style>
</div>
