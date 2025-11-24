<div class="sidebar {{ sidebarVariation()['selector'] }} {{ sidebarVariation()['sidebar'] }} {{ @sidebarVariation()['overlay1'] }} {{ @sidebarVariation()['opacity1'] }}"
     data-background="{{getImage('assets/admin/images/sidebar/3.jpg','400x800')}}">
    <button class="res-sidebar-close-btn"><i class="las la-times"></i></button>
    <div class="sidebar__inner">
        <div class="sidebar__logo">
            <a href="{{route('personal.dashboard')}}" class="sidebar__main-logo" ><img
                    src="{{getImage(imagePath()['logo']['compagnie']['path'].'/'. $compagnie->logo,imagePath()['logo']['compagnie']['size'])}}" style="width: 100px; height: 100px" alt="@lang('image')"></a>
            <a href="{{route('personal.dashboard')}}" class="sidebar__logo-shape"><img
                    src="{{getImage(imagePath()['logoIcon']['path'] .'/favicon.png')}}" alt="@lang('image')"></a>
            <button type="button" class="navbar__expand"></button>
        </div>

        <div class="sidebar__menu-wrapper" id="sidebar__menuWrapper">
            <ul class="sidebar__menu">
                <li class="sidebar-menu-item {{menuActive('personal.dashboard')}}">
                    <a href="{{route('personal.dashboard')}}" class="nav-link ">
                        <i class="menu-icon las la-home"></i>
                        <span class="menu-title">@lang('Dashboard')</span>
                    </a>
                </li>

                @if(auth()->guard('personal')->user()->role_as == 'cashier')

                    <li class="sidebar__menu-header">@lang('GESTION DE VOYAGE')</li>
                    <li class="sidebar-menu-item {{menuActive('personal.passenger.add')}}">
                        <a href="{{route('personal.passenger.add')}}" class="nav-link ">
                            <span class="menu-title pl-3">Ajout d'un passenger</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item {{menuActive('personal.passenger.today')}} ">
                        <a href="{{ route('personal.passenger.today') }}" class="nav-link">
                            <span class="menu-title pl-3">Voyages reservés pour aujourd'hui</span>

                        </a>
                    </li>

                    <li class="sidebar-menu-item {{menuActive('personal.passenger.all')}} ">
                        <a href="{{ route('personal.passenger.all') }}" class="nav-link">
                            <span class="menu-title pl-3">Voyages reservés à venir</span>

                        </a>
                    </li>

                    <li class="sidebar-menu-item {{menuActive('personal.passenger.history')}} ">
                        <a href="{{ route('personal.passenger.history') }}" class="nav-link">
                            <span class="menu-title pl-3">Historique des reservations</span>

                        </a>
                    </li>

                    <li class="sidebar__menu-header">@lang('GESTION DE PAIEMENT')</li>

                    <li class="sidebar-menu-item {{menuActive('personal.payment.pay')}}">
                        <a href="{{ route('personal.payment.pay') }}" class="nav-link ">
                            <span class="menu-title pl-3">@lang('pay')</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item {{menuActive('personal.payment.today')}}">
                        <a href="{{ route('personal.payment.today') }}" class="nav-link ">
                            <span class="menu-title pl-3">@lang('payment made today')</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item {{menuActive('personal.payment.list')}}">
                        <a href="{{ route('personal.payment.list') }}" class="nav-link ">
                            <span class="menu-title pl-3">@lang("List of payments")</span>
                        </a>
                    </li>

                    <li class="sidebar__menu-header">@lang('GESTION DE TRANSPORT')</li>

                    <li class="sidebar-menu-item  {{menuActive('personal.manage.counter')}}">
                        <a href="{{route('personal.manage.counter')}}" class="nav-link"
                           data-default-url="{{ route('personal.manage.counter') }}">
                            <span class="menu-title pl-3">@lang('Counter') </span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item {{menuActive('personal.fleet.seat.layouts')}} ">
                        <a href="{{route('personal.fleet.seat.layouts')}}" class="nav-link">
                            <span class="menu-title pl-3">@lang('Seat Layouts')</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item  {{menuActive(['personal.fleet.vehicles', 'personal.fleet.vehicles.search'])}}">
                        <a href="{{route('personal.fleet.vehicles')}}" class="nav-link">
                            <span class="menu-title pl-3">@lang('Vehicles')</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item {{menuActive('personal.trip.route')}} ">
                        <a href="{{route('personal.trip.route')}}" class="nav-link">
                            <span class="menu-title pl-3">@lang('Route')</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item {{menuActive('personal.trip.schedule')}} ">
                        <a href="{{route('personal.trip.schedule')}}" class="nav-link">
                            <span class="menu-title pl-3">@lang('Schedule')</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item {{menuActive('personal.trip.ticket.price')}} ">
                        <a href="{{route('personal.trip.ticket.price')}}" class="nav-link">
                            <span class="menu-title pl-3">@lang('Ticket Price')</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item  {{menuActive('personal.trip.list')}}">
                        <a href="{{route('personal.trip.list')}}" class="nav-link">
                            <span class="menu-title pl-3">@lang('Trip')</span>
                        </a>
                    </li>

                @endif

                @if(auth()->guard('personal')->user()->role_as == 'accounting')

                    <li class="sidebar__menu-header">@lang('GESTION DE PAIEMENT')</li>

                    <li class="sidebar-menu-item {{menuActive('personal.payment.pay')}}">
                        <a href="{{ route('personal.payment.pay') }}" class="nav-link ">
                            <span class="menu-title pl-3">@lang('pay')</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item {{menuActive('personal.payment.today')}}">
                        <a href="{{ route('personal.payment.today') }}" class="nav-link ">
                            <span class="menu-title pl-3">@lang('payment made today')</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item {{menuActive('personal.payment.list')}}">
                        <a href="{{ route('personal.payment.list') }}" class="nav-link ">
                            <span class="menu-title pl-3">@lang("List of payments")</span>
                        </a>
                    </li>


                    <li class="sidebar__menu-header">@lang('GESTION DE VOYAGE')</li>

                    <li class="sidebar-menu-item {{menuActive('personal.passenger.today')}} ">
                        <a href="{{ route('personal.passenger.today') }}" class="nav-link">
                            <span class="menu-title pl-3">Voyages reservés pour aujourd'hui</span>

                        </a>
                    </li>

                    <li class="sidebar-menu-item {{menuActive('personal.passenger.all')}} ">
                        <a href="{{ route('personal.passenger.all') }}" class="nav-link">
                            <span class="menu-title pl-3">Voyages reservés à venir</span>

                        </a>
                    </li>

                    <li class="sidebar-menu-item {{menuActive('personal.passenger.history')}} ">
                        <a href="{{ route('personal.passenger.history') }}" class="nav-link">
                            <span class="menu-title pl-3">Historique des reservations</span>
                        </a>
                    </li>


                    <li class="sidebar__menu-header">@lang('GESTION DE TRANSPORT')</li>

                    <li class="sidebar-menu-item  {{menuActive('personal.manage.counter')}}">
                        <a href="{{route('personal.manage.counter')}}" class="nav-link"
                           data-default-url="{{ route('personal.manage.counter') }}">
                            <span class="menu-title pl-3">@lang('Counter') </span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item {{menuActive('personal.fleet.seat.layouts')}} ">
                        <a href="{{route('personal.fleet.seat.layouts')}}" class="nav-link">
                            <span class="menu-title pl-3">@lang('Seat Layouts')</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item  {{menuActive(['personal.fleet.vehicles', 'personal.fleet.vehicles.search'])}}">
                        <a href="{{route('personal.fleet.vehicles')}}" class="nav-link">
                            <span class="menu-title pl-3">@lang('Vehicles')</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item {{menuActive('personal.trip.route')}} ">
                        <a href="{{route('personal.trip.route')}}" class="nav-link">
                            <span class="menu-title pl-3">@lang('Route')</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item {{menuActive('personal.trip.schedule')}} ">
                        <a href="{{route('personal.trip.schedule')}}" class="nav-link">
                            <span class="menu-title pl-3">@lang('Schedule')</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item {{menuActive('personal.trip.ticket.price')}} ">
                        <a href="{{route('personal.trip.ticket.price')}}" class="nav-link">
                            <span class="menu-title pl-3">@lang('Ticket Price')</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item  {{menuActive('personal.trip.list')}}">
                        <a href="{{route('personal.trip.list')}}" class="nav-link">
                            <span class="menu-title pl-3">@lang('Trip')</span>
                        </a>
                    </li>

                @endif

                @if(auth()->guard('personal')->user()->role_as == 'transport')

                    <li class="sidebar__menu-header">@lang('Transport Manager')</li>

                    <li class="sidebar-menu-item  {{menuActive('personal.manage.counter')}}">
                        <a href="{{route('personal.manage.counter')}}" class="nav-link"
                           data-default-url="{{ route('personal.manage.counter') }}">
                            <span class="menu-title pl-3">@lang('Counter') </span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item {{menuActive('personal.fleet.seat.layouts')}} ">
                        <a href="{{route('personal.fleet.seat.layouts')}}" class="nav-link">
                            <span class="menu-title pl-3">@lang('Seat Layouts')</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item  {{menuActive(['personal.fleet.vehicles', 'personal.fleet.vehicles.search'])}}">
                        <a href="{{route('personal.fleet.vehicles')}}" class="nav-link">
                            <span class="menu-title pl-3">@lang('Vehicles')</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item {{menuActive(['personal.trip.route', 'personal.trip.route.create', 'personal.trip.route.edit'])}} ">
                        <a href="{{route('personal.trip.route')}}" class="nav-link">
                            <span class="menu-title pl-3">@lang('Route')</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item {{menuActive('personal.trip.schedule')}} ">
                        <a href="{{route('personal.trip.schedule')}}" class="nav-link">
                            <span class="menu-title pl-3">@lang('Schedule')</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item {{menuActive(['personal.trip.ticket.price', 'personal.trip.ticket.price.create', 'personal.trip.ticket.price.edit'])}} ">
                        <a href="{{route('personal.trip.ticket.price')}}" class="nav-link">
                            <span class="menu-title pl-3">@lang('Ticket Price')</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item  {{menuActive('personal.trip.list')}}">
                        <a href="{{route('personal.trip.list')}}" class="nav-link">
                            <span class="menu-title pl-3">@lang('Trip')</span>
                        </a>
                    </li>



                    <li class="sidebar__menu-header">@lang('GESTION DE VOYAGE')</li>

                    <li class="sidebar-menu-item {{menuActive('personal.passenger.today')}} ">
                        <a href="{{ route('personal.passenger.today') }}" class="nav-link">
                            <span class="menu-title pl-3">Voyages reservés pour aujourd'hui</span>

                        </a>
                    </li>

                    <li class="sidebar-menu-item {{menuActive('personal.passenger.all')}} ">
                        <a href="{{ route('personal.passenger.all') }}" class="nav-link">
                            <span class="menu-title pl-3">Voyages reservés à venir</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item {{menuActive('personal.passenger.history')}} ">
                        <a href="{{ route('personal.passenger.history') }}" class="nav-link">
                            <span class="menu-title pl-3">Historique des reservations</span>
                        </a>
                    </li>

                @endif

            </ul>
        </div>
    </div>
</div>
<!-- sidebar end -->
