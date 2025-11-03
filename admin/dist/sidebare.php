<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
      <!--begin::Sidebar Brand-->
      <div class="sidebar-brand">
        <!--begin::Brand Link-->
        <a href="./dashboard.php" class="brand-link">
          <!--begin::Brand Image-->
          <img
            src="../title_logo.png"
            alt="JobSeek Logo"
            class="brand-image" />
          <!--end::Brand Image-->
          <!--begin::Brand Text-->

          <span class="brand-text text-primary fw-bold">JobSeek</span>
          <span class="brand-text text-warning">Admin</span>
          <!--end::Brand Text-->
        </a>
        <!--end::Brand Link-->
      </div>
      <!--end::Sidebar Brand-->
      <!--begin::Sidebar Wrapper-->
      <div class="sidebar-wrapper">
        <nav class="mt-2">
          <!--begin::Sidebar Menu-->
          <ul
            class="nav sidebar-menu flex-column"
            data-lte-toggle="treeview"
            role="navigation"
            aria-label="Main navigation"
            data-accordion="false"
            id="navigation">

            <li class="nav-item">
              <a href="./dashboard.php" class="nav-link">
                <i class="nav-icon bi bi-speedometer2"></i>
                <p>Dashboard</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="./hiring.php" class="nav-link">
                <i class="nav-icon bi bi-briefcase-fill"></i>
                <p>Hiring Post</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="./apply.php" class="nav-link">
                <i class="nav-icon bi bi-send-check"></i>
                <p>Apply Request</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="./company_account.php" class="nav-link">
                <i class="nav-icon bi bi-building"></i>
                <p>Company Account</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="./jobseek_account.php" class="nav-link">
                <i class="nav-icon bi bi-person-badge"></i>
                <p>Jobseeker Account</p>
              </a>
            </li>

            <li class="nav-header">Create New Admin</li>
            <li class="nav-item">
              <a href="#" class="nav-link">
                <i class="nav-icon bi bi-box-arrow-in-right"></i>
                <p>
                  Create New
                  <i class="nav-arrow bi bi-chevron-right"></i>
                </p>
              </a>

              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="./register_admin.php" class="nav-link">
                    <i class="nav-icon bi bi-circle"></i>
                    <p>Register Admin</p>
                  </a>
                </li>
              </ul>
            </li>
          </ul>
          </li>

          <!--end::Sidebar Menu-->
        </nav>
      </div>
      <!--end::Sidebar Wrapper-->
    </aside>