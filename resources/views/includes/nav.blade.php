<nav class="navbar navbar-expand-lg px-4">
    
    {{-- Sidebar Toggler (tetap di kiri) --}}
    <a href="#" class="sidebar-toggler"><i data-feather="menu"></i></a>

    {{-- Container Flex untuk Logo dan Logout --}}
    <div class="d-flex align-items-center justify-content-between flex-grow-1">
        
        {{-- Logo Ganda (Kiri) --}}
        <a class="navbar-brand me-auto" href="#">
            <img src="{{ asset('assets/images/logo.png') }}" alt="Logo 1" class="img-fluid" style="height:50px; margin-right: 10px;">
        </a>
        
        {{-- Tombol Logout (Kanan) --}}
        <ul class="navbar-nav flex-row">
            <li class="nav-item">
                <a 
                    href="{{ route('logout') }}"
                    class="btn btn-danger text-white px-3 py-2" 
                    role="button"
                    style="display: flex; align-items: center; gap: 5px; border-radius: 8px; font-weight: 600;"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                >
                    <span>Logout</span>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </li>
        </ul>
        
    </div>
</nav>