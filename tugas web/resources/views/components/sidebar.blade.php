<div>
    <!-- Mobile Sidebar Drawer -->
    <div x-show="sidebarOpen" class="relative z-50 md:hidden" x-ref="dialog" role="dialog" aria-modal="true" style="display: none;">
        <!-- Backdrop -->
        <div x-show="sidebarOpen" 
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="sidebarOpen = false"
             class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm"></div>

        <!-- Drawer Content -->
        <div class="fixed inset-0 flex z-40">
            <div x-show="sidebarOpen"
                 x-transition:enter="transition ease-in-out duration-300 transform"
                 x-transition:enter-start="-translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transition ease-in-out duration-300 transform"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="-translate-x-full"
                 class="relative mr-16 flex w-full max-w-xs flex-1 flex-col bg-white pt-5 pb-4 shadow-xl border-r border-gray-200">
                
                <!-- Close Button -->
                <div class="absolute top-0 right-0 -mr-12 pt-2">
                    <button type="button" @click="sidebarOpen = false" class="ml-1 flex h-10 w-10 items-center justify-center rounded-full focus:outline-none focus:ring-2 focus:ring-inset focus:ring-[#2563EB]">
                        <span class="sr-only">Close sidebar</span>
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Brand/Logo -->
                <div class="flex flex-shrink-0 items-center px-4 gap-3">
                    <div class="w-8 h-8 bg-[#2563EB] rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <span class="font-bold text-xl text-gray-900">Manajemen Barang</span>
                </div>

                <!-- Navigation Links -->
                <div class="mt-8 h-0 flex-1 overflow-y-auto px-4">
                    @include('layouts.sidebar-links')
                </div>
            </div>
        </div>
    </div>

    <!-- Desktop Sidebar -->
    <div class="hidden md:flex md:w-64 md:flex-col md:fixed md:inset-y-0 bg-white border-r border-gray-200 shadow-sm">
        <div class="flex flex-col h-screen pt-6">
            <!-- Brand/Logo -->
            <div class="flex items-center flex-shrink-0 px-6 gap-3">
                <div class="w-9 h-9 bg-[#2563EB] rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
                <span class="font-bold text-xl text-gray-900">Manajemen Barang</span>
            </div>
            
            <!-- Navigation Links -->
            <div class="mt-8 flex-grow overflow-y-auto px-4">
                @include('layouts.sidebar-links')
            </div>

            <!-- User Profile Footer in Sidebar -->
            <div class="flex-shrink-0 flex border-t border-gray-200 p-4 bg-gray-50">
                <div class="flex items-center gap-3 w-full">
                    @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                        <img class="inline-block h-9 w-9 rounded-full object-cover ring-2 ring-[#2563EB]/30" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}">
                    @else
                        <div class="flex items-center justify-center h-9 w-9 rounded-full bg-[#2563EB] text-white font-bold text-sm">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    @endif
                    <div class="ml-1 min-w-0 flex-1">
                        <p class="text-sm font-semibold text-gray-900 truncate">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
