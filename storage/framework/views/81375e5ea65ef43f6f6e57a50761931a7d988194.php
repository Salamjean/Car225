<div class="sidebar <?php echo e(sidebarVariation()['selector']); ?> <?php echo e(sidebarVariation()['sidebar']); ?> <?php echo e(@sidebarVariation()['overlay1']); ?> <?php echo e(@sidebarVariation()['opacity1']); ?>"
     data-background="<?php echo e(getImage('assets/admin/images/sidebar/3.jpg','400x800')); ?>">
    <button class="res-sidebar-close-btn"><i class="las la-times"></i></button>
    <div class="sidebar__inner">
        <div class="sidebar__logo">
            <a href="<?php echo e(route('compagnie.dashboard')); ?>" class="sidebar__main-logo" ><img
                    src="<?php echo e(getImage(imagePath()['logoIcon']['path'] .'/logo_2.png')); ?>" style="width: 130px" alt="<?php echo app('translator')->get('image'); ?>"></a>
            <a href="<?php echo e(route('compagnie.dashboard')); ?>" class="sidebar__logo-shape"><img
                    src="<?php echo e(getImage(imagePath()['logoIcon']['path'] .'/favicon.png')); ?>" alt="<?php echo app('translator')->get('image'); ?>"></a>
            <button type="button" class="navbar__expand"></button>
        </div>

        <div class="sidebar__menu-wrapper" id="sidebar__menuWrapper">
            <ul class="sidebar__menu">
                <li class="sidebar-menu-item <?php echo e(menuActive('compagnie.dashboard')); ?>">
                    <a href="<?php echo e(route('compagnie.dashboard')); ?>" class="nav-link ">
                        <i class="menu-icon las la-home"></i>
                        <span class="menu-title"><?php echo app('translator')->get('Dashboard'); ?></span>
                    </a>
                </li>
                <li class="sidebar-menu-item <?php echo e(menuActive('compagnie.passenger.add')); ?>">
                    <a href="<?php echo e(route('compagnie.passenger.add')); ?>" class="nav-link ">
                        <i class="menu-icon las la-plus-circle"></i>
                        <span class="menu-title">Ajout d'un passenger</span>
                    </a>
                </li>

                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)" class="<?php echo e(menuActive('compagnie.passenger*',3)); ?>">
                        <i class="menu-icon las la-credit-card"></i>
                        <span class="menu-title"><?php echo app('translator')->get('Trip'); ?>s</span>

                    </a>
                    <div class="sidebar-submenu <?php echo e(menuActive('compagnie.passenger*',2)); ?> ">
                        <ul>
                            <li class="sidebar-menu-item <?php echo e(menuActive('compagnie.passenger.today')); ?> ">
                                <a href="<?php echo e(route('compagnie.passenger.today')); ?>" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">Voyages reservés pour aujourd'hui</span>

                                </a>
                            </li>
                            <li class="sidebar-menu-item <?php echo e(menuActive('compagnie.passenger.all')); ?> ">
                                <a href="<?php echo e(route('compagnie.passenger.all')); ?>" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">Voyages reservés à venir</span>

                                </a>
                            </li>
                            <li class="sidebar-menu-item <?php echo e(menuActive('compagnie.passenger.history')); ?> ">
                                <a href="<?php echo e(route('compagnie.passenger.history')); ?>" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">Historique des reservations</span>

                                </a>
                            </li>

                        </ul>
                    </div>
                </li>

                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)" class="<?php echo e(menuActive('compagnie.payment*',3)); ?>">
                        <i class="menu-icon las la-credit-card"></i>
                        <span class="menu-title"><?php echo app('translator')->get('Payment'); ?>s</span>

                    </a>
                    <div class="sidebar-submenu <?php echo e(menuActive('compagnie.payment*',2)); ?> ">
                        <ul>
                            <li class="sidebar-menu-item <?php echo e(menuActive('compagnie.payment.pay')); ?> ">
                                <a href="<?php echo e(route('compagnie.payment.pay')); ?>" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title text-capitalize"><?php echo app('translator')->get('pay'); ?></span>

                                </a>
                            </li>
                            <li class="sidebar-menu-item <?php echo e(menuActive('compagnie.payment.today')); ?> ">
                                <a href="<?php echo e(route('compagnie.payment.today')); ?>" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title text-capitalize"><?php echo app('translator')->get('payment made today'); ?></span>

                                </a>
                            </li>
                            <li class="sidebar-menu-item <?php echo e(menuActive('compagnie.payment.list')); ?> ">
                                <a href="<?php echo e(route('compagnie.payment.list')); ?>" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title text-capitalize"><?php echo app('translator')->get("List of payments"); ?></span>

                                </a>
                            </li>

                        </ul>
                    </div>
                </li>

                <li class="sidebar__menu-header">Gestionnaire du personnels</li>

                <li class="sidebar-menu-item  <?php echo e(menuActive('compagnie.personal.list')); ?>">
                    <a href="<?php echo e(route('compagnie.personal.list')); ?>" class="nav-link"
                       data-default-url="<?php echo e(route('compagnie.personal.list')); ?>">
                        <i class="menu-icon las la-person-booth"></i>
                        <span class="menu-title">Voir la liste</span>
                    </a>
                </li>

                <li class="sidebar-menu-item  <?php echo e(menuActive('compagnie.personal.connexion')); ?>">
                    <a href="<?php echo e(route('compagnie.personal.connexion')); ?>" class="nav-link"
                       data-default-url="<?php echo e(route('compagnie.personal.connexion')); ?>">
                        <i class="menu-icon las la-network-wired"></i>
                        <span class="menu-title">Historique des connexions</span>
                    </a>
                </li>

                <li class="sidebar__menu-header"><?php echo app('translator')->get('Transport Manager'); ?></li>

                <li class="sidebar-menu-item  <?php echo e(menuActive('compagnie.manage.counter')); ?>">
                    <a href="<?php echo e(route('compagnie.manage.counter')); ?>" class="nav-link"
                       data-default-url="<?php echo e(route('compagnie.manage.counter')); ?>">
                        <i class="menu-icon las la-warehouse"></i>
                        <span class="menu-title"><?php echo app('translator')->get('Counter'); ?> </span>
                    </a>
                </li>

                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)" class="<?php echo e(menuActive('compagnie.fleet*',3)); ?>">
                        <i class="menu-icon las la-bus"></i>
                        <span class="menu-title"><?php echo app('translator')->get('Manage Fleets'); ?></span>
                    </a>
                    <div class="sidebar-submenu <?php echo e(menuActive('compagnie.fleet*',2)); ?> ">
                        <ul>
                            <li class="sidebar-menu-item <?php echo e(menuActive('compagnie.fleet.seat.layouts')); ?> ">
                                <a href="<?php echo e(route('compagnie.fleet.seat.layouts')); ?>" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title"><?php echo app('translator')->get('Seat Layouts'); ?></span>
                                </a>
                            </li>

                            <li class="sidebar-menu-item  <?php echo e(menuActive(['compagnie.fleet.vehicles', 'compagnie.fleet.vehicles.search'])); ?>">
                                <a href="<?php echo e(route('compagnie.fleet.vehicles')); ?>" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title"><?php echo app('translator')->get('Vehicles'); ?></span>
                                </a>
                            </li>

                        </ul>
                    </div>
                </li>

                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)" class="<?php echo e(menuActive('compagnie.trip*',3)); ?>">
                        <i class="menu-icon las la-bus"></i>
                        <span class="menu-title"><?php echo app('translator')->get('Manage Trips'); ?></span>
                    </a>
                    <div class="sidebar-submenu <?php echo e(menuActive('compagnie.trip*',2)); ?>">
                        <ul>
                            <li class="sidebar-menu-item <?php echo e(menuActive(['compagnie.trip.route', 'compagnie.trip.route.create', 'compagnie.trip.route.edit'])); ?> ">
                                <a href="<?php echo e(route('compagnie.trip.route')); ?>" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title"><?php echo app('translator')->get('Route'); ?></span>
                                </a>
                            </li>

                            <li class="sidebar-menu-item <?php echo e(menuActive('compagnie.trip.schedule')); ?> ">
                                <a href="<?php echo e(route('compagnie.trip.schedule')); ?>" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title"><?php echo app('translator')->get('Schedule'); ?></span>
                                </a>
                            </li>

                            <li class="sidebar-menu-item <?php echo e(menuActive(['compagnie.trip.ticket.price', 'compagnie.trip.ticket.price.create', 'compagnie.trip.ticket.price.edit'])); ?> ">
                                <a href="<?php echo e(route('compagnie.trip.ticket.price')); ?>" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title"><?php echo app('translator')->get('Ticket Price'); ?></span>
                                </a>
                            </li>

                            <li class="sidebar-menu-item  <?php echo e(menuActive('compagnie.trip.list')); ?>">
                                <a href="<?php echo e(route('compagnie.trip.list')); ?>" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title"><?php echo app('translator')->get('Trip'); ?></span>
                                </a>
                            </li>

                        </ul>
                    </div>
                </li>

            </ul>
        </div>
    </div>
</div>
<!-- sidebar end -->
<?php /**PATH /home/clients/bbb0c12f3c2d6d3f98d2492f9bad231d/sites/car225.com/car/resources/views/compagnie/partials/sidenav.blade.php ENDPATH**/ ?>