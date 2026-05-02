<nav class="mt-2">
  <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
    
    <li class="nav-item">
      <a href="/dashboard" class="nav-link">
        <i class="nav-icon fas fa-home"></i>
        <p>Dashboard</p>
      </a>
    </li>

    <li class="nav-item">
      <a href="#" class="nav-link">
        <i class="nav-icon fas fa-table"></i>
        <p>
          Menu Utama
          <i class="fas fa-angle-left right"></i>
        </p>
      </a>
      <ul class="nav nav-treeview">
        <li class="nav-item">
          <a href="/obat" class="nav-link">
            <i class="far fa-circle nav-icon"></i>
            <p>Kelola Stok Obat</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="/data_obat" class="nav-link">
            <i class="far fa-circle nav-icon"></i>
            <p>Kelola Data Obat</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="/jenis_obat" class="nav-link">
            <i class="far fa-circle nav-icon"></i>
            <p>Jenis Obat</p>
          </a>
        </li>
      </ul>
    </li>

    <li class="nav-item">
      <a href="#" class="nav-link">
        <i class="nav-icon fas fa-cog"></i>
        <p>
          Setting
          <i class="fas fa-angle-left right"></i>
        </p>
      </a>
      <ul class="nav nav-treeview">
        <li class="nav-item">
          <a href="/profile" class="nav-link">
            <i class="far fa-circle nav-icon"></i>
            <p>Profil</p>
          </a>
        </li>
        
        <li class="nav-item">
          <form id="logout-form" action="/logout" method="POST" style="display: none;">
            @csrf
          </form>
          <a href="#" class="nav-link" onclick="event.preventDefault(); confirm('Apakah anda yakin ingin logout?') ? document.getElementById('logout-form').submit() : false;">
            <i class="far fa-circle nav-icon text-danger"></i>
            <p class="text-danger">Logout</p>
          </a>
        </li>
      </ul>
    </li>

  </ul>
</nav>