<button id="mobileSidebarToggle" type="button" class="mobile-sidebar-toggle" aria-controls="appSidebar" aria-expanded="false" aria-label="Buka menu navigasi">
    <i class="fa-solid fa-bars" aria-hidden="true"></i>
</button>
<div id="appSidebarOverlay" class="app-sidebar-overlay" aria-hidden="true"></div>

<aside id="appSidebar" class="app-sidebar flex w-64 shrink-0 flex-col justify-between overflow-y-auto bg-slate-900 p-4 text-slate-300 shadow-xl">
    <div>
        <div class="mb-7 flex items-center justify-between">
            <a href="{{ auth()->user()?->isAdmin() ? route('dashboard') : route('register-f.history') }}" class="flex items-center gap-3 rounded-xl px-2 py-3">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-600 text-xl text-white shadow-lg">
                    <i class="fa-solid fa-shield-halved"></i>
                </span>
                <span>
                    <strong class="block text-2xl font-extrabold leading-none text-white">SIKAM</strong>
                    <small class="mt-1 block text-[8px] font-semibold uppercase leading-tight tracking-wide text-slate-400">Sistem Informasi Keamanan<br>dan Ketertiban</small>
                </span>
            </a>
            <button type="button" class="sidebar-close lg:hidden" aria-label="Tutup menu"><i class="fa-solid fa-xmark"></i></button>
        </div>

        <nav class="space-y-1" aria-label="Navigasi utama">
            @if(auth()->user()?->isAdmin())
                <a href="{{ route('dashboard') }}" class="flex items-center gap-4 rounded-lg px-4 py-3 text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-chart-pie w-5 text-center"></i><span>Dashboard</span>
                </a>
                <a href="{{ route('register-f.index') }}" class="flex items-center gap-4 rounded-lg px-4 py-3 text-sm font-medium transition {{ request()->routeIs('register-f.index', 'register-f.create', 'register-f.edit', 'register-f.show') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-file-shield w-5 text-center"></i><span>Register F</span>
                </a>
            @endif
            <a href="{{ route('register-f.history') }}" class="flex items-center gap-4 rounded-lg px-4 py-3 text-sm font-medium transition {{ request()->routeIs('register-f.history*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-clock-rotate-left w-5 text-center"></i><span>Histori Register F</span>
            </a>
            @if(auth()->user()?->isAdmin())
                <a href="{{ route('register-h.index') }}" class="flex items-center gap-4 rounded-lg px-4 py-3 text-sm font-medium transition {{ request()->routeIs('register-h.index', 'register-h.create', 'register-h.edit', 'register-h.show') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-file-circle-check w-5 text-center"></i><span>Register H</span>
                </a>
            @endif
            <a href="{{ route('register-h.history') }}" class="flex items-center gap-4 rounded-lg px-4 py-3 text-sm font-medium transition {{ request()->routeIs('register-h.history*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-clock-rotate-left w-5 text-center"></i><span>Histori Register H</span>
            </a>
            @if(auth()->user()?->isAdmin())
                <a href="{{ route('mapenalink.index') }}" class="flex items-center gap-4 rounded-lg px-4 py-3 text-sm font-medium transition {{ request()->routeIs('mapenalink.index', 'mapenalink.create', 'mapenalink.edit') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-user-group w-5 text-center"></i><span>Mapenalink</span>
                </a>
            @endif
            <a href="{{ route('mapenalink.history') }}" class="flex items-center gap-4 rounded-lg px-4 py-3 text-sm font-medium transition {{ request()->routeIs('mapenalink.history*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-box-archive w-5 text-center"></i><span>Histori Mapenalink</span>
            </a>

            <div class="my-3 border-t border-slate-700"></div>

            @if(auth()->user()?->isAdmin())
                <a href="{{ route('users.index') }}" class="flex items-center gap-4 rounded-lg px-4 py-3 text-sm font-medium transition {{ request()->routeIs('users.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-users w-5 text-center"></i><span>User</span>
                </a>
            @endif

            <a href="{{ route('settings.account') }}" class="flex items-center gap-4 rounded-lg px-4 py-3 text-sm font-medium transition {{ request()->routeIs('settings.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <i class="fa-solid fa-user-gear w-5 text-center"></i><span>Pengaturan Akun</span>
            </a>
        </nav>
    </div>

    <div class="mt-8 border-t border-slate-800 px-2 pt-4 text-xs text-slate-400">
        <div class="mb-3 flex items-center gap-3 rounded-lg bg-slate-800/50 px-3 py-2">
            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs text-white"><i class="fa-solid fa-user"></i></div>
            <div class="min-w-0"><strong class="block truncate text-xs text-white">{{ auth()->user()?->fullname }}</strong><span class="text-[10px] uppercase">{{ auth()->user()?->role }}</span></div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-xs font-semibold text-slate-300 transition hover:bg-red-500/10 hover:text-red-300"><i class="fa-solid fa-right-from-bracket w-5 text-center"></i>Keluar</button>
        </form>
        <div class="mt-3 flex items-center justify-between gap-2 border-t border-slate-800 pt-3">
            <span>SIKAM · Versi 2.0</span>
            <span class="rounded bg-emerald-500/10 px-2 py-1 text-[10px] font-semibold text-emerald-400">Online</span>
        </div>
    </div>
</aside>
