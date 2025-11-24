<div class="sidebar {{ sidebarVariation()['selector'] }} {{ sidebarVariation()['sidebar'] }} {{ @sidebarVariation()['overlay1'] }} {{ @sidebarVariation()['opacity1'] }}"
     data-background="{{getImage('assets/admin/images/sidebar/3.jpg','400x800')}}">
    <button class="res-sidebar-close-btn"><i class="las la-times"></i></button>
    <div class="sidebar__inner">
        <div class="sidebar__logo">
            <a href="{{route('compagnie.dashboard')}}" class="sidebar__main-logo" ><img
                    src="{{getImage(imagePath()['logoIcon']['path'] .'/logo_2.png')}}" style="width: 130px" alt="@lang('image')"></a>
            <a href="{{route('compagnie.dashboard')}}" class="sidebar__logo-shape"><img
                    src="{{getImage(imagePath()['logoIcon']['path'] .'/favicon.png')}}" alt="@lang('image')"></a>
            <button type="button" class="navbar__expand"></button>
        </div>

        <div class="sidebar__menu-wrapper" id="sidebar__menuWrapper">
            <ul class="sidebar__menu">
                <li class="sidebar-menu-item {{menuActive('compagnie.dashboard')}}">
                    <a href="{{route('compagnie.dashboard')}}" class="nav-link ">
                        <i class="menu-icon las la-home"></i>
                        <span class="menu-title">@lang('Dashboard')</span>
                    </a>
                </li>
                <li class="sidebar-menu-item {{menuActive('compagnie.passenger.add')}}">
                    <a href="{{route('compagnie.passenger.add')}}" class="nav-link ">
                        <i class="menu-icon las la-plus-circle"></i>
                        <span class="menu-title">Ajout d'un passenger</span>
                    </a>
                </li>

                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)" class="{{menuActive('compagnie.passenger*',3)}}">
                        <i class="menu-icon las la-credit-card"></i>
                        <span class="menu-title">@lang('Trip')s</span>

                    </a>
                    <div class="sidebar-submenu {{menuActive('compagnie.passenger*',2)}} ">
                        <ul>
                            <li class="sidebar-menu-item {{menuActive('compagnie.passenger.today')}} ">
                                <a href="{{ route('compagnie.passenger.today') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">Voyages reservés pour aujourd'hui</span>

                                </a>
                            </li>
                            <li class="sidebar-menu-item {{menuActive('compagnie.passenger.all')}} ">
                                <a href="{{ route('compagnie.passenger.all') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">Voyages reservés à venir</span>

                                </a>
                            </li>
                            <li class="sidebar-menu-item {{menuActive('compagnie.passenger.history')}} ">
                                <a href="{{ route('compagnie.passenger.history') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">Historique des reservations</span>

                                </a>
                            </li>

                        </ul>
                    </div>
                </li>

                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)" class="{{menuActive('compagnie.payment*',3)}}">
                        <i class="menu-icon las la-credit-card"></i>
                        <span class="menu-title">@lang('Payment')s</span>

                    </a>
                    <div class="sidebar-submenu {{menuActive('compagnie.payment*',2)}} ">
                        <ul>
                            <li class="sidebar-menu-item {{menuActive('compagnie.payment.pay')}} ">
                                <a href="{{ route('compagnie.payment.pay') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title text-capitalize">@lang('pay')</span>

                                </a>
                            </li>
                            <li class="sidebar-menu-item {{menuActive('compagnie.payment.today')}} ">
                                <a href="{{ route('compagnie.payment.today') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title text-capitalize">@lang('payment made today')</span>

                                </a>
                            </li>
                            <li class="sidebar-menu-item {{menuActive('compagnie.payment.list')}} ">
                                <a href="{{ route('compagnie.payment.list') }}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title text-capitalize">@lang("List of payments")</span>

                                </a>
                            </li>

                        </ul>
                    </div>
                </li>

                <li class="sidebar__menu-header">Gestionnaire du personnels</li>

                <li class="sidebar-menu-item  {{menuActive('compagnie.personal.list')}}">
                    <a href="{{route('compagnie.personal.list')}}" class="nav-link"
                       data-default-url="{{ route('compagnie.personal.list') }}">
                        <i class="menu-icon las la-person-booth"></i>
                        <span class="menu-title">Voir la liste</span>
                    </a>
                </li>

                <li class="sidebar-menu-item  {{menuActive('compagnie.personal.connexion')}}">
                    <a href="{{route('compagnie.personal.connexion')}}" class="nav-link"
                       data-default-url="{{ route('compagnie.personal.connexion') }}">
                        <i class="menu-icon las la-network-wired"></i>
                        <span class="menu-title">Historique des connexions</span>
                    </a>
                </li>

                <li class="sidebar__menu-header">@lang('Transport Manager')</li>

                <li class="sidebar-menu-item  {{menuActive('compagnie.manage.counter')}}">
                    <a href="{{route('compagnie.manage.counter')}}" class="nav-link"
                       data-default-url="{{ route('compagnie.manage.counter') }}">
                        <i class="menu-icon las la-warehouse"></i>
                        <span class="menu-title">@lang('Counter') </span>
                    </a>
                </li>

                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)" class="{{menuActive('compagnie.fleet*',3)}}">
                        <i class="menu-icon las la-bus"></i>
                        <span class="menu-title">@lang('Manage Fleets')</span>
                    </a>
                    <div class="sidebar-submenu {{menuActive('compagnie.fleet*',2)}} ">
                        <ul>
                            <li class="sidebar-menu-item {{menuActive('compagnie.fleet.seat.layouts')}} ">
                                <a href="{{route('compagnie.fleet.seat.layouts')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Seat Layouts')</span>
                                </a>
                            </li>

                            <li class="sidebar-menu-item  {{menuActive(['compagnie.fleet.vehicles', 'compagnie.fleet.vehicles.search'])}}">
                                <a href="{{route('compagnie.fleet.vehicles')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Vehicles')</span>
                                </a>
                            </li>

                        </ul>
                    </div>
                </li>

                <li class="sidebar-menu-item sidebar-dropdown">
                    <a href="javascript:void(0)" class="{{menuActive('compagnie.trip*',3)}}">
                        <i class="menu-icon las la-bus"></i>
                        <span class="menu-title">@lang('Manage Trips')</span>
                    </a>
                    <div class="sidebar-submenu {{menuActive('compagnie.trip*',2)}}">
                        <ul>
                            <li class="sidebar-menu-item {{menuActive(['compagnie.trip.route', 'compagnie.trip.route.create', 'compagnie.trip.route.edit'])}} ">
                                <a href="{{route('compagnie.trip.route')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Route')</span>
                                </a>
                            </li>

                            <li class="sidebar-menu-item {{menuActive('compagnie.trip.schedule')}} ">
                                <a href="{{route('compagnie.trip.schedule')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Schedule')</span>
                                </a>
                            </li>

                            <li class="sidebar-menu-item {{menuActive(['compagnie.trip.ticket.price', 'compagnie.trip.ticket.price.create', 'compagnie.trip.ticket.price.edit'])}} ">
                                <a href="{{route('compagnie.trip.ticket.price')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Ticket Price')</span>
                                </a>
                            </li>

                            <li class="sidebar-menu-item  {{menuActive('compagnie.trip.list')}}">
                                <a href="{{route('compagnie.trip.list')}}" class="nav-link">
                                    <i class="menu-icon las la-dot-circle"></i>
                                    <span class="menu-title">@lang('Trip')</span>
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
