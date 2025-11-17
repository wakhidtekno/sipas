  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="#" class="brand-link">
        <i class="fa fa-archive fa-2x brand-image elevation-3" aria-hidden="true"></i>
      <span class="brand-text font-weight-light">SIPAS</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-item">
            <a href="{{route('dashboard')}}" class="nav-link">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Dashboard
              </p>
            </a>
          </li>
            @if (Auth::user()->role !== 'user')
            <li class="nav-item">
            <a href="{{route('surat.create')}}" class="nav-link">
                <i class="nav-icon fas fa-plus"></i>
                <p>
                Tambah Surat
                </p>
            </a>
            </li>
            @endif
          <li class="nav-item">
            <a href="{{route('surat.masuk.index')}}" class="nav-link">
              <i class="nav-icon fas fa-envelope"></i>
              <p>
                Surat Masuk
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{route('surat.keluar.index')}}" class="nav-link">
              <i class="nav-icon fas fa-paper-plane"></i>
              <p>
                Surat Keluar
              </p>
            </a>
          </li>
        @if (Auth::user()->role === 'superadmin')
        <li class="nav-item">
        <a href="{{route('surat.trash')}}" class="nav-link">
            <i class="nav-icon fa fa-trash"></i>
            <p>
            Sampah Surat
            </p>
        </a>
        </li>
        @endif
          @if (Auth::user()->role !== 'user')
          <li class="nav-item has-treeview">
            <a href="#" class="nav-link">
              <i class="nav-icon fa fa-cog"></i>
              <p>
                Master
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{route('jenis.index')}}" class="nav-link">
                  <i class="fas fa-tag nav-icon"></i>
                  <p>Jenis Surat</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('status.index')}}" class="nav-link">
                  <i class="fas fa-hourglass-end nav-icon"></i>
                  <p>Status Surat</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('sifat.index')}}" class="nav-link">
                  <i class="fas fa-info nav-icon"></i>
                  <p>Sifat Surat</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{route('users.index')}}" class="nav-link">
                  <i class="fas fa-users nav-icon"></i>
                  <p>Users</p>
                </a>
              </li>
              @if (Auth::user()->role === 'superadmin')
              <li class="nav-item">
                <a href="{{route('instansi.index')}}" class="nav-link">
                  <i class="fas fa-building nav-icon"></i>
                  <p>Instansi</p>
                </a>
              </li>
              @endif
            </ul>
          </li>
          @endif
          @if (Auth::user()->role === 'superadmin')
          <li class="nav-item">
            <a href="{{route('activitylog.index')}}" class="nav-link">
              <i class="fas fa-history nav-icon"></i>
              <p>
                Log
              </p>
            </a>
          </li>
          @endif

          <li class="nav-item">
            <a href="#" data-toggle="modal" data-target="#logoutModal" class="nav-link">
              <i class="fas fa-sign-out-alt nav-icon"></i>
              <p>
                Keluar
              </p>
            </a>
          </li>

        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>
