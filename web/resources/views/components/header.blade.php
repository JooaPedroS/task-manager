<header class="border-b border-slate-200 bg-white">
    <nav class="mx-auto flex max-w-4xl items-center justify-between px-4 py-4">
        <a href="{{ url('/') }}" class="text-lg font-bold text-indigo-700">
            {{ config('app.name', 'Tasks') }}
        </a>

        <a href="{{ url('/') }}"
           class="rounded-md px-3 py-2 text-sm font-medium hover:bg-indigo-50 hover:text-indigo-700">
            Main Page
        </a>

        <a href="{{ url('/login') }}"
           class="rounded-md px-3 py-2 text-sm font-medium hover:bg-indigo-50 hover:text-indigo-700">
            Login
        </a>

        <a href="{{ url('/register') }}"
           class="rounded-md px-3 py-2 text-sm font-medium hover:bg-indigo-50 hover:text-indigo-700">
            Register
        </a>
    </nav>
</header>