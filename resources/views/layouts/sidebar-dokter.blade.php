    <div class="sidebar">
        <div class="logo">
            <img src="{{ asset('image/Logo siganda.png') }}" onerror="this.style.display='none'">
            <h3>SIGANDA</h3>
            <span class="role-badge">⚙️ Dokter</span>
        </div>

        <div class="menu-label">Menu Utama</div>
        <div class="menu">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">🏠 Dashboard</a>
           <a href="{{ route('rekam.medis.index') }}"
            class="menu-item {{ request()->routeIs('rekam.medis.*') ? 'active' : '' }}">
                <span>📋</span>
                Rekam Medis
            </a>
            <a href="{{ route('triage') }}" class="{{ request()->routeIs('triage') ? 'active' : '' }}">📡 Triage</a
            <a href="{{ route('monitoring') }}" class="{{ request()->routeIs('monitoring') ? 'active' : '' }}">📡 Monitoring</a>
        </div>

        <div class="menu-label">Akun</div>
        <div class="menu">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" style="width:100%;background:none;border:none;cursor:pointer;">
                    <a href="#" onclick="event.preventDefault(); this.closest('form').submit()">🚪 Logout</a>
                </button>
            </form>
        </div>
    </div>
