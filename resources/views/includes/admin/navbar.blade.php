<div class="relative group">

    {{-- Trigger --}}
    <div class="flex items-center gap-2 cursor-pointer select-none py-2">
        <span class="text-sm font-medium text-gray-700">
            {{ ucfirst(auth()->user()->name ?? 'User') }}
        </span>

        <div class="w-8 h-8 rounded-full overflow-hidden bg-gray-200">
            @if (auth()->user()->foto)
                <img src="{{ asset('storage/user/' . auth()->user()->foto) }}" alt="foto"
                    class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex items-center justify-center text-gray-500">
                    <i class="fa-regular fa-user"></i>
                </div>
            @endif
        </div>
    </div>

    {{-- Dropdown --}}
    <div
        class="absolute right-0 top-full w-40 bg-white rounded-lg
       opacity-0 invisible translate-y-2
       group-hover:opacity-100 group-hover:visible group-hover:translate-y-0
       transition-all duration-200 z-50">

        {{-- <a href="{{ route('profile') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
            Profile
        </a> --}}

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                Logout
            </button>
        </form>

    </div>
</div>
