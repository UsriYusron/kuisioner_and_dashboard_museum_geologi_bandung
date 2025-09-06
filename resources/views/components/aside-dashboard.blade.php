<aside class="hidden md:flex md:w-64 flex-col bg-white border-r border-gray-200 p-4 gap-4 nice-scrollbar">
    <div class="flex items-center gap-2 px-2">
        <div class="flex justify-center items-center gap-6 p-4 border-b">
            <img src="{{ asset('img/logo-mg.png') }}" alt="Logo Museum Geologi" class="h-20">
            <img src="{{ asset('img/logo-esdm.png') }}" alt="Logo Museum Geologi" class="h-20">
        </div>
    </div>
    <nav class="space-y-1 text-sm">
        {{-- Tautan Dashboard --}}
        <a href="{{ route('dashboard') }}"
           @class([
               'block px-3 py-2 rounded-xl',
               'bg-indigo-50 text-indigo-700 font-medium' => request()->routeIs('dashboard'),
               'hover:bg-gray-100' => !request()->routeIs('dashboard'),
           ])>
            <span>Dashboard</span>
        </a>

        {{-- Tautan Data --}}
        <a href="{{ route('data') }}"
           @class([
               'block px-3 py-2 rounded-xl',
               'bg-indigo-50 text-indigo-700 font-medium' => request()->routeIs('data'),
               'hover:bg-gray-100' => !request()->routeIs('data'),
           ])>
            Data
        </a>

        {{-- Tautan Saran --}}
        <a href="{{ route('saran') }}"
           @class([
               'block px-3 py-2 rounded-xl',
               'bg-indigo-50 text-indigo-700 font-medium' => request()->routeIs('saran'),
               'hover:bg-gray-100' => !request()->routeIs('saran'),
           ])>
            Saran
        </a>

        {{-- Tautan Pertanyaan --}}
        <a href="{{ route('pertanyaan') }}"
           @class([
               'block px-3 py-2 rounded-xl',
               'bg-indigo-50 text-indigo-700 font-medium' => request()->routeIs('pertanyaan'),
               'hover:bg-gray-100' => !request()->routeIs('pertanyaan'),
           ])>
            pertanyaan
        </a>

        {{-- Tautan layanan --}}
        <a href="{{ route('layanan') }}"
           @class([
               'block px-3 py-2 rounded-xl',
               'bg-indigo-50 text-indigo-700 font-medium' => request()->routeIs('layanan'),
               'hover:bg-gray-100' => !request()->routeIs('layanan'),
           ])>
            Layanan
        </a>
        
        {{-- Form Logout --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full text-left block px-3 py-2 rounded-xl hover:bg-gray-100 text-red-500">
                Keluar
            </button>
        </form>
    </nav>
</aside>