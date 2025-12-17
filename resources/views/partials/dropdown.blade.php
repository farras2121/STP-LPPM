{{-- Contoh di partials/dropdown.blade.php --}}
@if ($title === 'Tentang')
    <div x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" class="relative">
        <button class="text-gray-600 hover:text-red-700 px-3 py-2 rounded-md text-sm font-medium flex items-center">
            {{ $title }}
            <svg class="ml-1 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
            </svg>
        </button>

        {{-- Dropdown Panel --}}
        <div x-show="open" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-1"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 translate-y-1"
             class="absolute z-10 -ml-4 mt-2 transform px-2 w-screen max-w-xs sm:px-0 lg:ml-0 lg:left-1/2 lg:-translate-x-1/2" 
             style="display: none;">
            
            <div class="rounded-lg shadow-lg ring-1 ring-black ring-opacity-5 overflow-hidden">
                <div class="relative grid gap-6 bg-white px-5 py-6 sm:gap-8 sm:p-8">
                    @if ($title === 'Tentang')
                        <a href="{{ route('sejarah') }}" class="-m-3 p-3 flex items-start rounded-lg hover:bg-gray-50">
                            <div class="ml-4"><p class="text-base font-medium text-gray-900">Sejarah LPPM</p></div>
                        </a>
                        <a href="{{ route('visi-misi') }}" class="-m-3 p-3 flex items-start rounded-lg hover:bg-gray-50">
                            <div class="ml-4"><p class="text-base font-medium text-gray-900">Visi dan Misi</p></div>
                        </a>
                        <a href="#" class="-m-3 p-3 flex items-start rounded-lg hover:bg-gray-50">
                            <div class="ml-4"><p class="text-base font-medium text-gray-900">Program Kerja</p></div>
                        </a>
                        <a href="{{ route('roadmap') }}" class="-m-3 p-3 flex items-start rounded-lg hover:bg-gray-50">
                            <div class="ml-4"><p class="text-base font-medium text-gray-900">Roadmap</p></div>
                        </a>
                        <a href="#" class="-m-3 p-3 flex items-start rounded-lg hover:bg-gray-50">
                            <div class="ml-4"><p class="text-base font-medium text-gray-900">Kebijakan LPPM</p></div>
                        </a>
                    @else
                        {{-- Logika untuk dropdown lain --}}
                        @foreach ($links as $link)
                            <a href="{{ $link[1] }}" class="-m-3 p-3 flex items-start rounded-lg hover:bg-gray-50">
                                <div class="ml-4">
                                    <p class="text-base font-medium text-gray-900">{{ $link[0] }}</p>
                                </div>
                            </a>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
@else
    {{-- Logika untuk dropdown lain jika Anda menggunakan partials/dropdown.blade.php untuk semua --}}
@endif