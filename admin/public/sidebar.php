<ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar" style="background-color: #e78200de;">

    <a class="sidebar-brand d-flex align-items-center justify-content-center bg-light text-primary" href="./index.php">
        <div class="sidebar-brand-text side_bar_heding_color mx-3">OME SAI MARINE</div>
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item active">
        <a class="nav-link" href="index.php">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>

    <hr class="sidebar-divider">

    <li class="nav-item">
        <a class="nav-link" href="manage_categories.php">
            <i class="fas fa-fw fa-tags"></i>
            <span>Media Categories</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseMedia" aria-expanded="true" aria-controls="collapseMedia">
            <i class="fas fa-fw fa-images"></i>
            <span>Gallery Media</span>
        </a>
        <div id="collapseMedia" class="collapse" aria-labelledby="headingMedia" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Media Actions:</h6>
                <a class="collapse-item" href="upload_media.php"> <i class="fas fa-fw fa-upload"></i> Upload Media</a>
                <a class="collapse-item" href="all_media.php"> <i class="fas fa-fw fa-th"></i> View/Edit Gallery</a>
            </div>
        </div>
    </li>

    <hr class="sidebar-divider">

    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTeam" aria-expanded="true" aria-controls="collapseTeam">
            <i class="fas fa-fw fa-users"></i>
            <span>Team Management</span>
        </a>
        <div id="collapseTeam" class="collapse" aria-labelledby="headingTeam" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Team Actions:</h6>
                <a class="collapse-item" href="add_team.php"> <i class="fas fa-fw fa-user-plus"></i> Add Team Member</a>
                <a class="collapse-item" href="manage_team.php"> <i class="fas fa-fw fa-user-friends"></i> View/Manage Team</a>
            </div>
        </div>
    </li>
    
    <hr class="sidebar-divider d-none d-md-block">

    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>