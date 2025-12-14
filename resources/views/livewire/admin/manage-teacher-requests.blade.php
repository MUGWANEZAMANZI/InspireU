<div class="min-h-screen bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Teacher Requests</h1>

        <!-- Filters -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <select wire:model.live="statusFilter" class="border border-gray-300 rounded-lg px-4 py-2">
                <option value="">All Requests</option>
                <option value="pending">Pending</option>
                <option value="approved">Approved</option>
                <option value="rejected">Rejected</option>
            </select>
        </div>

        @if(session()->has('message'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('message') }}
            </div>
        @endif

        <!-- Requests Table -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Expertise</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($requests as $request)
                        <tr>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-purple-500 rounded-full flex items-center justify-center text-white font-bold">
                                        {{ substr($request->user->name, 0, 1) }}
                                    </div>
                                    <div class="ml-3">
                                        <p class="font-semibold text-gray-800">{{ $request->user->name }}</p>
                                        <p class="text-sm text-gray-500">{{ $request->user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm text-gray-800">{{ $request->expertise }}</p>
                            </td>
                            <td class="px-6 py-4">
                                @if($request->status === 'pending')
                                    <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold">Pending</span>
                                @elseif($request->status === 'approved')
                                    <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">Approved</span>
                                @else
                                    <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">Rejected</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                {{ $request->created_at->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4">
                                <button wire:click="viewRequest({{ $request->id }})" class="text-blue-600 hover:text-blue-800 font-semibold">
                                    View Details
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                No teacher requests found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $requests->links() }}
        </div>
    </div>

    <!-- Request Details Modal -->
    @if($showModal && $selectedRequest)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-3xl max-h-[90vh] overflow-y-auto m-4">
                <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 flex justify-between items-center">
                    <h2 class="text-2xl font-bold text-gray-800">Teacher Request Details</h2>
                    <button wire:click="closeModal" class="text-gray-500 hover:text-gray-700">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <div class="p-6 space-y-6">
                    <!-- User Info -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h3 class="font-semibold text-gray-800 mb-2">Applicant Information</h3>
                        <p><strong>Name:</strong> {{ $selectedRequest->user->name }}</p>
                        <p><strong>Email:</strong> {{ $selectedRequest->user->email }}</p>
                        <p><strong>Current Role:</strong> <span class="capitalize">{{ $selectedRequest->user->role }}</span></p>
                    </div>

                    <!-- Bio -->
                    <div>
                        <h3 class="font-semibold text-gray-800 mb-2">About</h3>
                        <p class="text-gray-700 whitespace-pre-line">{{ $selectedRequest->bio }}</p>
                    </div>

                    <!-- Expertise -->
                    <div>
                        <h3 class="font-semibold text-gray-800 mb-2">Area of Expertise</h3>
                        <p class="text-gray-700">{{ $selectedRequest->expertise }}</p>
                    </div>

                    <!-- Experience -->
                    @if($selectedRequest->experience)
                        <div>
                            <h3 class="font-semibold text-gray-800 mb-2">Experience</h3>
                            <p class="text-gray-700 whitespace-pre-line">{{ $selectedRequest->experience }}</p>
                        </div>
                    @endif

                    <!-- Links -->
                    <div class="grid grid-cols-2 gap-4">
                        @if($selectedRequest->linkedin)
                            <div>
                                <h3 class="font-semibold text-gray-800 mb-2">LinkedIn</h3>
                                <a href="{{ $selectedRequest->linkedin }}" target="_blank" class="text-blue-600 hover:underline">
                                    View Profile →
                                </a>
                            </div>
                        @endif

                        @if($selectedRequest->portfolio)
                            <div>
                                <h3 class="font-semibold text-gray-800 mb-2">Portfolio</h3>
                                <a href="{{ $selectedRequest->portfolio }}" target="_blank" class="text-blue-600 hover:underline">
                                    View Portfolio →
                                </a>
                            </div>
                        @endif
                    </div>

                    <!-- Admin Notes -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Admin Notes (Optional)</label>
                        <textarea 
                            wire:model="adminNotes" 
                            rows="3" 
                            class="w-full border border-gray-300 rounded-lg px-4 py-2"
                            placeholder="Add notes about this decision..."
                        ></textarea>
                    </div>

                    <!-- Status & Actions -->
                    @if($selectedRequest->status === 'pending')
                        <div class="flex gap-4 pt-4 border-t border-gray-200">
                            <button wire:click="rejectRequest" class="flex-1 bg-red-600 text-white py-3 rounded-lg hover:bg-red-700 transition">
                                Reject Request
                            </button>
                            <button wire:click="approveRequest" class="flex-1 bg-green-600 text-white py-3 rounded-lg hover:bg-green-700 transition">
                                Approve as Teacher
                            </button>
                        </div>
                    @else
                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-sm text-gray-700">
                                <strong>Status:</strong> 
                                <span class="capitalize {{ $selectedRequest->status === 'approved' ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $selectedRequest->status }}
                                </span>
                            </p>
                            @if($selectedRequest->reviewed_at)
                                <p class="text-sm text-gray-700">
                                    <strong>Reviewed:</strong> {{ $selectedRequest->reviewed_at->format('M d, Y H:i') }}
                                </p>
                            @endif
                            @if($selectedRequest->admin_notes)
                                <p class="text-sm text-gray-700 mt-2">
                                    <strong>Notes:</strong> {{ $selectedRequest->admin_notes }}
                                </p>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
