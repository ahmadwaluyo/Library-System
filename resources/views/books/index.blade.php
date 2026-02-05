<x-app-layout>
    <x-slot name="title">Books - Library System</x-slot>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">


        <!-- Compact Search & Filter Section -->
        <div class="bg-white rounded-lg shadow-sm p-3 sm:p-4 mb-6">
            <form action="{{ route('books.index') }}" method="GET" x-data="{ search: '{{ request('search') }}' }">
                <!-- Search Bar with Inline Button -->
                <div class="relative mb-3">
                    <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 sm:w-5 sm:h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" 
                           name="search" 
                           x-model="search"
                           @input="if(search === '') $el.form.submit()"
                           placeholder="Search by title or author..." 
                           class="w-full pl-9 sm:pl-10 pr-20 sm:pr-24 py-2 sm:py-2.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <button type="submit" class="absolute right-1.5 top-1/2 transform -translate-y-1/2 bg-blue-600 text-white px-3 sm:px-4 py-1 sm:py-1.5 rounded-md hover:bg-blue-700 transition text-xs sm:text-sm font-medium">
                        Search
                    </button>
                </div>
                
                <!-- Compact Filter Chips -->
                <div class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-hide">
                    <span class="text-xs font-medium text-gray-600 whitespace-nowrap flex-shrink-0">Filter:</span>
                    <button type="submit" name="status" value="" 
                            class="px-3 py-1.5 rounded-full text-xs font-medium whitespace-nowrap transition flex-shrink-0 {{ request('status') === null ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700' }}">
                        All
                    </button>
                    <button type="submit" name="status" value="available" 
                            class="px-3 py-1.5 rounded-full text-xs font-medium whitespace-nowrap transition flex-shrink-0 {{ request('status') === 'available' ? 'bg-green-600 text-white' : 'bg-gray-100 text-gray-700' }}">
                        Available
                    </button>
                    <button type="submit" name="status" value="borrowed" 
                            class="px-3 py-1.5 rounded-full text-xs font-medium whitespace-nowrap transition flex-shrink-0 {{ request('status') === 'borrowed' ? 'bg-red-600 text-white' : 'bg-gray-100 text-gray-700' }}">
                        Borrowed
                    </button>
                </div>
            </form>
        </div>

        <!-- Book List Heading -->
        <div class="mb-4">
            <h2 class="text-xl sm:text-2xl font-bold text-gray-900">Book List</h2>
            <p class="text-xs sm:text-sm text-gray-600 mt-1">Browse and reserve books from our collection</p>
        </div>

        <!-- View Toggle and Books Container -->
        <div x-data="{ view: 'grid' }">
            <!-- View Toggle -->
            <div class="flex justify-end mb-6">
                <div class="inline-flex rounded-lg border border-gray-300 bg-white p-1">
                    <button @click="view = 'grid'" 
                            :class="view === 'grid' ? 'bg-blue-600 text-white' : 'text-gray-700 hover:text-blue-600'"
                            class="inline-flex items-center px-4 py-2 rounded-md transition">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                        </svg>
                        Grid
                    </button>
                    <button @click="view = 'list'" 
                            :class="view === 'list' ? 'bg-blue-600 text-white' : 'text-gray-700 hover:text-blue-600'"
                            class="inline-flex items-center px-4 py-2 rounded-md transition">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                        </svg>
                        List
                    </button>
                </div>
            </div>

            <!-- Books Container -->
            <div :class="view === 'grid' ? 'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6' : 'space-y-4'">
            @forelse($books as $book)
                <!-- Grid View Card -->
                <div x-show="view === 'grid'" class="bg-white rounded-xl shadow-md hover:shadow-xl transition-shadow duration-300 overflow-hidden">
                    <!-- Book Cover Placeholder -->
                    <div class="h-48 bg-gradient-to-br from-blue-400 to-indigo-600 flex items-center justify-center">
                        <svg class="w-20 h-20 text-white opacity-50" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"/>
                        </svg>
                    </div>
                    
                    <!-- Book Info -->
                    <div class="p-5">
                        <h3 class="text-lg font-bold text-gray-900 mb-1 line-clamp-1">{{ $book->title }}</h3>
                        <p class="text-sm text-gray-600 mb-3">by {{ $book->author }}</p>
                        <p class="text-sm text-gray-500 mb-4 line-clamp-2">{{ $book->description }}</p>
                        
                        <!-- Status -->
                        @php
                            $isBorrowed = $book->reserved_count > 0;
                        @endphp
                        <div class="mb-4">
                            @if($isBorrowed)
                                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                    <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                    </svg>
                                    Borrowed
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                    <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    Available
                                </span>
                            @endif
                        </div>
                        
                        <!-- Action Button -->
                        @auth
                            @if(isset($book->user_reservation_status))
                                @if($book->user_reservation_status === 'reserved')
                                    <div class="flex items-center justify-center py-2 px-4 bg-gray-100 rounded-lg text-gray-600 text-sm font-medium">
                                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        Already Reserved
                                    </div>
                                @elseif($book->user_reservation_status === 'queued')
                                    <div class="text-center">
                                        <div class="flex items-center justify-center py-2 px-4 bg-yellow-100 rounded-lg text-yellow-800 text-sm font-medium">
                                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"/>
                                            </svg>
                                            In Queue
                                        </div>
                                        @if($book->queue_count > 1)
                                            <p class="text-xs text-gray-500 mt-1">{{ $book->queue_count }} people waiting</p>
                                        @endif
                                    </div>
                                @endif
                            @else
                                <form action="{{ route('reservations.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="book_id" value="{{ $book->id }}">
                                    @php
                                        $isBorrowed = $book->reserved_count > 0;
                                    @endphp
                                    @if($isBorrowed)
                                        <button type="submit" class="w-full bg-yellow-600 text-white py-2 px-4 rounded-lg hover:bg-yellow-700 transition font-medium shadow-sm flex items-center justify-center">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                            </svg>
                                            Join Queue
                                        </button>
                                    @else
                                        <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition font-medium shadow-sm">
                                            Reserve Book
                                        </button>
                                    @endif
                                </form>
                                @if($book->queue_count > 0)
                                    <p class="text-xs text-gray-500 text-center mt-2">{{ $book->queue_count }} in queue</p>
                                @endif
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="block w-full text-center bg-gray-600 text-white py-2 px-4 rounded-lg hover:bg-gray-700 transition font-medium shadow-sm">
                                Login to Reserve
                            </a>
                        @endauth
                    </div>
                </div>

                <!-- List View Card (Mobile Optimized) -->
                <div x-show="view === 'list'" class="bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow duration-300 overflow-hidden">
                    <div class="flex">
                        <!-- Book Cover (Full height mobile, fixed desktop) -->
                        <div class="w-24 sm:w-32 sm:h-32 bg-gradient-to-br from-blue-400 to-indigo-600 flex items-center justify-center flex-shrink-0">
                            <svg class="w-10 h-10 sm:w-12 sm:h-12 text-white opacity-50" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"/>
                            </svg>
                        </div>
                        
                        <!-- Book Info -->
                        <div class="flex-1 p-3 sm:p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between min-w-0">
                            <div class="flex-1 min-w-0 sm:mr-4">
                                <h3 class="text-sm sm:text-base font-bold text-gray-900 truncate mb-1">{{ $book->title }}</h3>
                                <p class="text-xs sm:text-sm text-gray-600 mb-2 truncate">by {{ $book->author }}</p>
                                @php
                                    $isBorrowed = $book->reserved_count > 0;
                                @endphp
                                <div>
                                    @if($isBorrowed)
                                        <span class="inline-flex items-center px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            Borrowed
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Available
                                        </span>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- Action Button -->
                            <div class="mt-2 sm:mt-0 sm:flex-shrink-0">
                                @auth
                                    @if(isset($book->user_reservation_status))
                                        @if($book->user_reservation_status === 'reserved')
                                            <span class="inline-flex items-center px-3 py-1.5 sm:py-2 bg-gray-100 rounded-md sm:rounded-lg text-gray-600 text-xs sm:text-sm font-medium">
                                                Reserved
                                            </span>
                                        @elseif($book->user_reservation_status === 'queued')
                                            <span class="inline-flex items-center px-3 py-1.5 sm:py-2 bg-yellow-100 rounded-md sm:rounded-lg text-yellow-800 text-xs sm:text-sm font-medium">
                                                In Queue
                                            </span>
                                        @endif
                                    @else
                                        <form action="{{ route('reservations.store') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="book_id" value="{{ $book->id }}">
                                            @php
                                                $isBookBorrowed = $book->reserved_count > 0;
                                            @endphp
                                            @if($isBookBorrowed)
                                                <button type="submit" class="bg-yellow-600 text-white px-4 sm:px-6 py-1.5 sm:py-2 rounded-md sm:rounded-lg hover:bg-yellow-700 transition text-xs sm:text-sm font-medium whitespace-nowrap">
                                                    Join Queue
                                                </button>
                                            @else
                                                <button type="submit" class="bg-blue-600 text-white px-4 sm:px-6 py-1.5 sm:py-2 rounded-md sm:rounded-lg hover:bg-blue-700 transition text-xs sm:text-sm font-medium whitespace-nowrap">
                                                    Reserve
                                                </button>
                                            @endif
                                        </form>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="inline-block bg-gray-600 text-white px-4 sm:px-6 py-1.5 sm:py-2 rounded-md sm:rounded-lg hover:bg-gray-700 transition text-xs sm:text-sm font-medium whitespace-nowrap">
                                        Login
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No books found</h3>
                    <p class="mt-1 text-sm text-gray-500">Try adjusting your search criteria.</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $books->links() }}
        </div>
    </main>
</x-app-layout>
