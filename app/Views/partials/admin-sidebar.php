<!--begin::Sidebar-->
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <!--begin::Sidebar Brand-->
    <div class="sidebar-brand bg-light-alt">
        <!--begin::Brand Link-->
        <a href="<?= base_url() . '/admin' ?>" class="brand-link">
            <!--begin::Brand Image-->
            <img
                src="<?= logo() ?>"
                alt="OJStat Logo"
                class="brand-image" />
            <!--end::Brand Image-->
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
                    <a href="<?= base_url() . '/admin' ?>" class="nav-link" id="dashboardPgUrl">
                        <i class="nav-icon bi bi-grid"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url() . '/admin/profile' ?>" class="nav-link" id="profilePgUrl">
                        <i class="nav-icon bi bi-person-add"></i>
                        <p>Profile</p>
                    </a>
                </li>
                <li class="nav-item" id="userLinks">
                    <a href="javascript:void(0)" class="nav-link">
                        <i class="nav-icon bi bi-people"></i>
                        <p>
                            Users
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= base_url() . '/admin/list_users' ?>" class="nav-link" id="listUsersPgUrl">
                                <i class="nav-icon bi bi-person"></i>
                                <p>List Users</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= base_url() . '/admin/add_user' ?>" class="nav-link" id="addUserPgUrl">
                                <i class="nav-icon bi bi-person-add"></i>
                                <p>Add User</p>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item" id="journalLinks">
                    <a href="javascript:void(0)" class="nav-link">
                        <i class="nav-icon bi bi-journals"></i>
                        <p>
                            Journals
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= base_url() . '/admin/list_journals' ?>" class="nav-link" id="listJournalsPgUrl">
                                <i class="nav-icon bi bi-journal-check"></i>
                                <p>List Journals</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= base_url() . '/admin/add_journal' ?>" class="nav-link" id="addJournalPgUrl">
                                <i class="nav-icon bi bi-journal-plus"></i>
                                <p>Add Journal</p>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item" id="statsLinks">
                    <a href="javascript:void(0)" class="nav-link">
                        <i class="nav-icon bi bi-bar-chart"></i>
                        <p>
                            Statistics
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= base_url() . '/admin/view_visitors' ?>" class="nav-link" id="visitorsPgUrl">
                                <i class="nav-icon bi bi-eyeglasses"></i>
                                <p>Visitors</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= base_url() . '/admin/view_countries' ?>" class="nav-link" id="countriesPgUrl">
                                <i class="nav-icon bi bi-globe-americas"></i>
                                <p>Countries</p>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
            <!--end::Sidebar Menu-->
        </nav>
    </div>
    <!--end::Sidebar Wrapper-->
</aside>
<!--end::Sidebar-->