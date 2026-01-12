<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand bg-light-alt">
        <a href="<?= base_url() . '/user' ?>" class="brand-link">
            <img
                src="<?= logo() ?>"
                alt="OJStat Logo"
                class="brand-image" />
        </a>
    </div>
    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul
                class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation" aria-label="Main navigation"
                data-accordion="false" id="navigation">
                <li class="nav-item">
                    <a href="<?= base_url() . '/user' ?>" class="nav-link" id="dashboardPgUrl">
                        <i class="nav-icon bi bi-grid"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url() . '/user/profile' ?>" class="nav-link" id="profilePgUrl">
                        <i class="nav-icon bi bi-person-add"></i>
                        <p>Profile</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url() . '/user/journals' ?>" class="nav-link" id="journalsPgUrl">
                        <i class="bi bi-journals"></i>
                        <p>Journals</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url() . '/user/ojstat_scripts' ?>" class="nav-link" id="ojstatScriptsPgUrl">
                        <i class="bi bi-code"></i>
                        <p>OJStat Scripts</p>
                    </a>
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
                            <a href="<?= base_url() . '/user/view_visitors' ?>" class="nav-link" id="visitorsPgUrl">
                                <i class="bi bi-person-gear"></i>
                                <p>Visitors</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= base_url() . '/user/view_countries' ?>" class="nav-link" id="countriesPgUrl">
                                <i class="nav-icon bi bi-globe-americas"></i>
                                <p>Countries</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= base_url() . '/user/view_pageviews' ?>" class="nav-link" id="pageviewsPgUrl">
                                <i class="bi bi-book"></i>
                                <p>Pageviews</p>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item" id="widgetLinks">
                    <a href="javascript:void(0)" class="nav-link">
                        <i class="bi bi-sliders"></i>
                        <p>
                            Widgets
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= base_url() . '/user/about_widget' ?>" class="nav-link" id="aboutWidgetPgUrl">
                                <i class="bi bi-info-circle"></i>
                                <p>About OJStat Widgets</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= base_url() . '/user/visitors_widget' ?>" class="nav-link" id="visitorsWidgetPgUrl">
                                <i class="bi bi-person-gear"></i>
                                <p>Visitors Widgets</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= base_url() . '/user/countries_widget' ?>" class="nav-link" id="countriesWidgetPgUrl">
                                <i class="bi bi-globe-asia-australia"></i>
                                <p>Countries Widgets</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= base_url() . '/user/online_visitors_widget' ?>" class="nav-link" id="onlineVisitorsWidgetPgUrl">
                                <i class="bi bi-eyeglasses"></i>
                                <p>Online Visitors Widgets</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= base_url() . '/user/indexing_widget' ?>" class="nav-link" id="indexingWidgetPgUrl">
                                <i class="bi bi-123"></i>
                                <p>Indexing Widgets</p>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
    </div>
</aside>
