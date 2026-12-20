<aside class="w-full shrink-0 bg-gray-900 p-6 text-white md:w-64">
    <div class="mb-6 text-xl font-bold tracking-wide">
        Task Manager
    </div>
    <nav>
        @auth
        <a href="{{ route('tasks.index') }}" class="block rounded px-3 py-2 hover:bg-gray-800">
            Tasks
        </a>

        <a href="{{ route('tasks.create') }}" class="block rounded px-3 py-2 hover:bg-gray-800">
            Create Task
        </a>

        <div class="mt-6 border-t border-gray-700 pt-4 text-sm text-gray-300">
            Logged In As: {{ auth()->user()->name }}
        </div>

        <form action="{{ route('logout') }}" method="POST" class="mt-3">
            @csrf
            <x-button type="submit" class="w-full rounded bg-gray-700 px-3 py-2 text-left text-white hover:bg-gray-600">Log out</x-button>
        </form>
        @endauth

        @guest
        <a href="{{ route('login') }}" class="block rounded px-3 py-2 hover:bg-gray-800">Log in</a>
        <a href="{{ route('register') }}" class="block rounded px-3 py-2 hover:bg-gray-800">Register</a>
        @endguest
    </nav>

</aside>