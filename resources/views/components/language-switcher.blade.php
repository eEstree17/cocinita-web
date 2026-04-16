<div class="relative" x-data="{ open: false }">
    <button @click="open = !open" class="flex items-center gap-2 bg-gray-800/50 hover:bg-gray-700/50 px-4 py-2 rounded-xl transition border border-gray-700">
        @if(session('locale', 'es') == 'es')
            <span class="text-xl">🇪🇸</span>
            <span class="text-white">Español</span>
        @elseif(session('locale') == 'en')
            <span class="text-xl">🇬🇧</span>
            <span class="text-white">English</span>
        @else
            <span class="text-xl">🇫🇷</span>
            <span class="text-white">Français</span>
        @endif
        <i class="fas fa-chevron-down text-xs text-gray-400"></i>
    </button>
    
    <div x-show="open" @click.away="open = false"
         class="absolute right-0 mt-2 w-40 bg-gray-800 rounded-xl shadow-2xl border border-gray-700 overflow-hidden z-50"
         x-transition>
        
        <a href="?lang=es" class="flex items-center gap-3 px-4 py-3 hover:bg-gray-700 transition">
            <span class="text-xl">🇪🇸</span>
            <span class="text-white">Español</span>
        </a>
        
        <a href="?lang=en" class="flex items-center gap-3 px-4 py-3 hover:bg-gray-700 transition">
            <span class="text-xl">🇬🇧</span>
            <span class="text-white">English</span>
        </a>
        
        <a href="?lang=fr" class="flex items-center gap-3 px-4 py-3 hover:bg-gray-700 transition">
            <span class="text-xl">🇫🇷</span>
            <span class="text-white">Français</span>
        </a>
    </div>
</div>
