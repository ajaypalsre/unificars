<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none">

<head>
    <meta charset="utf-8" />
    <title>Unificars CRM</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Unificars CRM" name="description" />
    <meta content="Unificars CRM" name="author" />
    <link rel="icon" type="image/x-icon" href="https://crm.unificars.com/admin/images/Taca-logo.png">

    <link rel="shortcut icon" href="https://crm.unificars.com/admin/images/Taca-logo.png">
    <link rel="shortcut icon" href="https://crm.unificars.com/admin/images/Taca-logo.png">
    <link href="{{asset('admin/libs/jsvectormap/css/jsvectormap.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('admin/libs/swiper/swiper-bundle.min.css')}}" rel="stylesheet" type="text/css" />
    <script src="{{asset('admin/js/layout.js')}}"></script>
    <link href="{{asset('admin/css/bootstrap.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('admin/css/icons.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('admin/css/app.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('admin/css/custom.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('admin/css/style.css')}}" rel="stylesheet" type="text/css" />
    <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.1.1.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.1/css/toastr.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">
    <script src="https://js.pusher.com/7.2/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.js"></script>




    <!-- masking js -->
    <script src="{{asset('admin/js/masking.js')}}"></script>
    @stack('live-auction')
    @stack('styles')
    @stack('owl')
    @stack('product-detail')

    <style>
        #html_btn {
            display: none;
        }

        .choices[data-type*=select-multiple] .choices__list--dropdown,
        .choices[data-type*=text] .choices__list--dropdown {
            padding: 20px;
        }

        .simplebar-content-wrapper {
            overflow: auto !important;
        }
    </style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
</head>

<body>
    <!-- Begin page -->
    <div id="layout-wrapper">
        <header id="page-topbar">
            <div class="layout-width">
                <div class="navbar-header">
                    <div class="d-flex">
                        <!-- LOGO -->
                        <div class="navbar-brand-box horizontal-logo">
                            <a href="{{url('admin/dashboard')}}" class="logo logo-dark">
                                <span class="logo-sm">
                                    <img src="#" alt="" height="22">
                                </span>
                                <span class="logo-lg">
                                    <img src="#" alt="" height="17">
                                </span>
                            </a>
                            <a href="{{url('admin/dashboard')}}" class="logo logo-light">
                                <span class="logo-sm">
                                    <img src="#" alt="" height="22">
                                </span>
                                <span class="logo-lg">
                                    <img src="#" alt="" height="17">
                                </span>
                            </a>
                        </div>
                        <button type="button" class="btn btn-sm px-3 fs-16 header-item vertical-menu-btn topnav-hamburger" id="topnav-hamburger-icon">
                            <span class="hamburger-icon">
                                <span></span>
                                <span></span>
                                <span></span>
                            </span>
                        </button>
                    </div>
                    <ul class="nav navbar-nav navbar-right" data-dropdown-in="fadeIn" data-dropdown-out="fadeOut">
                        <li>
                            <div id="google_translate_element"></div>
                        </li>
                    </ul>


                    @php
                    $notifications = DB::table('bidnotifications')
                    ->join('bid_amounts', 'bid_amounts.id', '=', 'bidnotifications.bid_id')

                    ->whereRaw('bidnotifications.created_at >= DATE_SUB(NOW(), INTERVAL 15 MINUTE)')
                    ->select('bid_amounts.auction_id','bid_amounts.auction_amount','bidnotifications.created_at','bidnotifications.raamount')
                    ->get();
                    @endphp






                    <div class="d-flex align-items-center">
                        <div class="dropdown topbar-head-dropdown ms-1 header-item">
                            <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle" id="page-header-notifications-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class='bx bx-bell fs-22'></i>
                                <span class="position-absolute topbar-badge fs-10 translate-middle badge rounded-pill bg-danger">{{count($notifications)}}<span class="visually-hidden">unread messages</span></span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0" aria-labelledby="page-header-notifications-dropdown">
                                <div class="dropdown-head bg-primary bg-pattern rounded-top">
                                    <div class="p-3">
                                        <div class="row align-items-center">
                                            <div class="col">
                                                <h6 class="m-0 fs-16 fw-semibold text-white"> Notifications </h6>
                                            </div>
                                            <div class="col-auto dropdown-tabs">
                                                <span class="badge badge-soft-light fs-13">{{count($notifications)}} New</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <ul class="nav navbar-nav navbar-right" data-dropdown-in="fadeIn" data-dropdown-out="fadeOut">

                                    <li>
                                        <div id="google_translate_element"></div>
                                    </li>

                                    <li>
                                    </li>



                                </ul>
                                @if( getlogindetail('role')=='Drm' || getlogindetail('role')=='admin' || getlogindetail('role')=='Subadmin'||getlogindetail('role')=='Retail Associates' || getlogindetail('role')=='Drm Manager' ||getlogindetail('role')=='Manager' )

                                <div class="tab-content" id="notificationItemsTabContent">
                                    <div class="tab-pane fade show active py-2 ps-2" id="all-noti-tab" role="tabpanel">
                                        <div data-simplebar style="max-height: 300px;" class="pe-2">
                                            <div class="text-reset notification-item d-block  position-relative">
                                                <div class="">
                                                    <div class="flex-1">
                                                        @if(count($notifications ) > 0 )
                                                        @foreach($notifications as $decoded)


                                                        @php
                                                        $leadinfo22 = DB::table('auctions')->join('leads','leads.id','auctions.lead_id')->where('auctions.id',$decoded->auction_id)->select('leads.*','auctions.auction_id')->first()
                                                        @endphp


                                                        <b> <a href="{{url('admin/live-auction/' .Str::slug($leadinfo22->auction_id))}}" class="">

                                                            </a>
                                                            <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">

                                                                Their is new bid on {{$leadinfo22->brand ?? ''}} {{$leadinfo22->nodel ?? ''}}

                                                                </br>
                                                                @if(getlogindetail('role') =='Drm' || getlogindetail('role')=='admin' || getlogindetail('role')=='Subadmin' )

                                                                Bid Amount is {{$decoded->auction_amount ?? ''}}


                                                                @else
                                                                Bid Amount is {{$decoded->raamount ?? ''}}


                                                                @endif
                                                                </br>



                                                                <span><i class="mdi mdi-clock-outline"></i> <span class="text text-dark"> {{date('h:i:s A', strtotime($decoded->created_at))}} </span> </span>
                                                                <a href="{{url('admin/live-auction/' .Str::slug($leadinfo22->auction_id))}}" class="text-info">View</a>
                                                            </p>
                                                        </b>
                                                        <hr>
                                                        @endforeach()
                                                        @else()
                                                        <b> <a href="#!" class="">
                                                                <h6 class="mt-0 mb-2 "> No Messages
                                                                </h6>
                                                            </a>
                                                        </b>
                                                        @endif()
                                                    </div>
                                                    <div class="px-2 fs-15">
                                                        <div class="form-check notification-check">
                                                            <!-- <a href="">Mark as read</a> -->
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- <div class="my-3 text-center">
                                                <button type="button" class="btn btn-soft-success waves-effect waves-light">View
                                                    All Notifications <i class="ri-arrow-right-line align-middle"></i></button>
                                            </div> -->
                                        </div>
                                    </div>
                                    <div class="tab-pane fade py-2 ps-2" id="messages-tab" role="tabpanel" aria-labelledby="messages-tab">
                                        <div data-simplebar style="max-height: 300px;" class="pe-2">
                                            <div class="text-reset notification-item d-block dropdown-item">
                                                <div class="d-flex">
                                                    <img src="" class="me-3 rounded-circle avatar-xs" alt="user-pic">
                                                    <div class="flex-1">
                                                        <a href="#!" class="stretched-link">
                                                            <h6 class="mt-0 mb-1 fs-13 fw-semibold">James Lemire</h6>
                                                        </a>
                                                        <div class="fs-13 text-muted">
                                                            <p class="mb-1">We talked about a project on linkedin.</p>
                                                        </div>
                                                        <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">
                                                            <span><i class="mdi mdi-clock-outline"></i> 30 min ago</span>
                                                        </p>
                                                    </div>
                                                    <div class="px-2 fs-15">
                                                        <div class="form-check notification-check">
                                                            <input class="form-check-input" type="checkbox" value="" id="messages-notification-check01">
                                                            <label class="form-check-label" for="messages-notification-check01"></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>



                                        </div>
                                    </div>
                                    <div class="tab-pane fade p-4" id="alerts-tab" role="tabpanel" aria-labelledby="alerts-tab">
                                        <div class="w-25 w-sm-50 pt-3 mx-auto">
                                            <img src="assets/images/svg/bell.svg" class="img-fluid" alt="user-pic">
                                        </div>
                                        <div class="text-center pb-5 mt-2">
                                            <h6 class="fs-18 fw-semibold lh-base">Hey! You have no any notifications </h6>
                                        </div>
                                    </div>
                                </div>
                                @endif()

                            </div>
                        </div>
                        <div class="dropdown ms-sm-3 header-item topbar-user">
                            <button type="button" class="btn" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="d-flex align-items-center">
                                    <img class="rounded-circle header-profile-user" src="{{asset('admin/images/users/avatar-1.jpg')}}" alt="Header Avatar">
                                    <span class="text-start ms-xl-2">
                                        <span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text">
                                            {{getlogindetail('name')}}</span>
                                        <span class="d-none d-xl-block ms-1 fs-12 text-muted user-name-sub-text">{{ ucfirst(getlogindetail('role')) }}</span>
                                    </span>
                                </span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end">
                                <!-- item-->
                                <h6 class="dropdown-header">Welcome Admin!</h6>
                                <a class="dropdown-item" href="{{url('/admin/change_password')}}"><i class="mdi mdi-key text-muted fs-16 align-middle me-1"></i> <span class="align-middle" data-key="t-logout">Change Password</span></a>
                                <a class="dropdown-item" href="{{url('/admins/logout')}}"><i class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i> <span class="align-middle" data-key="t-logout">Logout</span></a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </header>
        <!-- ========== App Menu ========== -->
        <div class="app-menu navbar-menu">
            <!-- LOGO -->
            <div class="navbar-brand-box">
                <!-- Dark Logo-->
                <a href="{{url('admin/dashboard')}}" class="logo logo-dark">
                    <span class="logo-sm">
                        <img src="{{asset('admin/images/Taca-logo.png')}}" alt="" height="22">
                    </span>
                    <span class="logo-lg">
                        <img src="{{asset('admin/images/Taca-logo.png')}}" alt="" height="17" style="vertical-align: middle;width: 185px;height: 114px;">
                    </span>
                </a>
                <!-- Light Logo-->
                <a href="{{url('admin/dashboard')}}" class="logo logo-light">
                    <span class="logo-sm">
                        <img src="{{asset('admin/images/Taca-logo.png')}}" alt="" height="22">
                    </span>
                    <span class="logo-lg">
                        <img src="{{asset('admin/images/Taca-logo.png')}}" alt="" height="17" style="vertical-align: middle;width: 185px;height: 114px;">
                    </span>
                </a>
                <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
                    <i class="ri-record-circle-line"></i>
                </button>
            </div>
            <div id="scrollbar">
                <div class="container-fluid">
                    <div id="two-column-menu"> </div>
                    <ul class="navbar-nav" id="navbar-nav">
                        <li class="menu-title"><span data-key="t-menu">Menu</span></li>
                        <li class="nav-item">
                            <a class="nav-link menu-link @yield('dashboard')" href="{{ url('admin/dashboard');}}">
                                <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Dashboard</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="{{ route('admin.analysis.dashboard') }}">
                                <i class="ri-line-chart-line"></i> <span data-key="t-analysis">Surepass Analysis</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link menu-link @yield('dashboard')" href="{{ url('admin/missedcalls') }}">
                                <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Missed Calls</span>
                                @if(getmissedcalls() > 0)
                                <span class="badge badge-pill bg-danger">{{ getmissedcalls() }}</span>
                                @endif
                            </a>
                        </li>
                        @switch(getlogindetail('role'))
                        @case('admin')
                        @case('Senior Manager')
                        @case('subadmin')

                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#users" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands" @yield('dashboard')>
                                <i class="ri-layout-3-line"></i> <span data-key="t-layouts">MIS</span>
                            </a>
                            <div class="collapse menu-dropdown" id="users">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item ">
                                        <a href="{{ url('admin/mis');}}" class="nav-link @yield('roles')" data-key="t-horizontal">Employee Reporting Structure</a>
                                    </li>
                                </ul>

                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item ">
                                        <a href="{{ url('admin/mis');}}" class="nav-link @yield('roles')" data-key="t-horizontal">Employee Reporting Structure</a>
                                    </li>
                                </ul>
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item ">
                                        <a href="{{ url('admin/mis/dealer_reporting');}}" class="nav-link @yield('teams')" data-key="t-horizontal">Dealer Live Bidding</a>
                                    </li>
                                </ul>
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item ">
                                        <a class="nav-link menu-link" href="#misusers" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                            <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Price Release</span>
                                        </a>
                                        <div class="collapse menu-dropdown" id="misusers">
                                            <ul class="nav nav-sm flex-column">
                                                <li class="nav-item ">
                                                    <a href="{{ url('admin/pricerelease/all');}}" class="nav-link " data-key="t-horizontal">All</a>
                                                </li>
                                                <li class="nav-item ">
                                                    <a href="{{ url('admin/pricerelease/today');}}" class="nav-link " data-key="t-horizontal">Today</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>
                                </ul>

                            </div>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#tracing" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands" @yield('dashboard')>
                                <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Trace Call Records</span>
                            </a>
                            <div class="collapse menu-dropdown" id="tracing">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item ">
                                        <a href="{{ url('admin/tracecall/ca-ce-ra');}}" class="nav-link @yield('roles')" data-key="t-horizontal">CA & CE & RA</a>
                                    </li>
                                </ul>

                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item ">
                                        <a href="{{ url('admin/tracecall/drm');}}" class="nav-link @yield('roles')" data-key="t-horizontal">DRM</a>
                                    </li>
                                </ul>



                            </div>
                        </li>

                        @if(getlogindetail('branch_id') == 1)

                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#assignuserroles" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class=" ri-file-user-fill"></i> <span data-key="t-layouts">Departments & Users</span>
                            </a>
                            <div class="collapse menu-dropdown" id="assignuserroles">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item ">
                                        <a href="{{ url('admin/roles');}}" class="nav-link @yield('roles')" data-key="t-horizontal">Designations</a>
                                    </li>
                                </ul>
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item ">
                                        <a href="{{ url('admin/teams');}}" class="nav-link @yield('teams')" data-key="t-horizontal">Departments</a>
                                    </li>
                                </ul>
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ url('admin/users');}}" class="nav-link @yield('users')" data-key="t-horizontal">All Users</a>
                                    </li>
                                </ul>
                                {{-- get the roles and then  show layout --}}
                                @php
                                $usersss = DB::table('teams')->get(['id','name']);
                                @endphp
                                @foreach( $usersss as $usersrole)
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item ">
                                        <a class="nav-link menu-link @yield('{{Str::headline($usersrole->name)}}')" href="{{ url('admin/users/department/'.$usersrole->id)}}">
                                            {{ ucfirst($usersrole->name) }} </span>
                                        </a>
                                    </li>
                                </ul>
                                @endforeach
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ url('admin/loginhistory');}}" class="nav-link @yield('users')" data-key="t-horizontal">Login History</a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <li class="menu-title"><span data-key="t-menu">User Section</span></li>

                       <!-- Check if user is Admin before showing this section -->
@if(auth()->check() && strtolower(auth()->user()->role) === 'admin')

    <li class="nav-item">
        <a class="nav-link menu-link" href="{{ route('admin.subadmins.index') }}">
            <i class="ri-shield-user-line"></i> <span data-key="t-subadmins">Manage Subadmins</span>
        </a>
    </li>

@endif



                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#managerusersnew" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class=" ri-file-user-fill"></i> <span data-key="t-layouts">Manage Users</span>
                            </a>
                            <div class="collapse menu-dropdown" id="managerusersnew">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item ">
                                        <a href="{{ url('admin/app/users');}}" class="nav-link @yield('roles')" data-key="t-horizontal">All App Users</a>
                                    </li>
                                </ul>

                            </div>
                        </li>
                        @endif()


                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#dealers" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-compasses-2-line"></i> <span data-key="t-layouts">Onboaded Dealers</span>
                            </a>
                            <div class="collapse menu-dropdown" id="dealers">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item ">
                                        <a href="{{url('admin/dealers/create')}}" class="nav-link  {{request()->is('admin/dealers/create') ? 'active' : '' }}" data-key="t-horizontal">Create Account</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/dealers')}}" class="nav-link {{request()->route()->getName() == 'dealers.index' ? 'active' : '' }}" data-key="t-horizontal">All Accounts</a>
                                    </li>
                                    <li class="nav-item ">
                                        <a href="{{url('admin/dealers/admin/assign-by-admin')}}" class="nav-link  {{request()->is('admin/dealers/assign') ? 'active' : '' }}" data-key="t-horizontal">Assign Delear </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/dealers-view/paid')}}" class="nav-link {{ (request()->is('admin/dealers-view/paid')) ? 'active' : '' }}" data-key="t-horizontal">Paid Accounts </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/dealers-view/refund')}}" class="nav-link {{ (request()->is('admin/dealers-view/refund')) ? 'active' : '' }}" data-key="t-horizontal">Refund Accounts </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/dealers-view/pending')}}" class="nav-link {{ (request()->is('admin/dealers-view/pending')) ? 'active' : '' }}" data-key="t-horizontal">Pending / Demo Accounts</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/dealers-view/expired')}}" class="nav-link {{ (request()->is('admin/dealers-view/expired')) ? 'active' : '' }}" data-key="t-horizontal">Expired Accounts</a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link menu-link )" href="#leadsection" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class=" ri-car-washing-line"></i> <span data-key="t-layouts">Leads</span>
                            </a>
                            <div class="collapse menu-dropdown  {{ request()->is('admin/leads*') ? 'show' : '' }}" id="leadsection">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{url('admin/leads')}}" class="nav-link {{ request()->is('admin/leads') ? 'active' : '' }}" data-key="t-horizontal">All Leads </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/pdi')}}" class="nav-link {{ request()->is('admin/leads') ? 'active' : '' }}" data-key="t-horizontal">PDI </a>
                                    </li>

                                    <li class="nav-item">
                                        <!-- <a href="{{url('admin/leads/status/buy')}}" class="nav-link {{ request()->is('admin/leads/status/buy') ? 'active' : '' }}" data-key="t-horizontal"> Buy Leads</a> -->


                                        <a href="#buyleadssidebar" class="nav-link {{ request()->is('admin/leads/status/buy/*') ? 'active' : '' }}" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="buyleadssidebar" data-key="t-apexcharts">
                                            Buy Leads
                                        </a>
                                        <div class="collapse menu-dropdown" id="buyleadssidebar">
                                            <ul class="nav nav-sm flex-column">
                                                <li class="nav-item">
                                                    <a href="{{url('admin/leads/status/buy')}}" class="nav-link" data-key="t-line"> All
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a href="{{url('admin/leads/status/buy/web-enquiry')}}" class="nav-link  {{ request()->is('admin/leads/status/buy/web-enquiry') ? 'active' : '' }}" class="nav-link" data-key="t-area"> Web Enquiry
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a href="{{url('admin/leads/status/buy/just-dial')}}" class="nav-link  {{ request()->is('admin/leads/status/buy/just-dial') ? 'active' : '' }}" data-key="t-horizontal">Just Dial</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a href="{{url('admin/leads/status/buy/facebook')}}" class="nav-link  {{ request()->is('admin/leads/status/buy/facebook') ? 'active' : '' }}" data-key="t-horizontal">Facebook</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a href="{{url('admin/leads/status/buy/other')}}" class="nav-link  {{ request()->is('admin/leads/status/buy/other') ? 'active' : '' }}" data-key="t-horizontal">Other</a>
                                                </li>



                                            </ul>
                                        </div>

                                    </li>

                                    <li class="nav-item">
                                        <!-- <a href="{{url('admin/leads/status/buy')}}" class="nav-link {{ request()->is('admin/leads/status/buy') ? 'active' : '' }}" data-key="t-horizontal"> Buy Leads</a> -->


                                        <a href="#sellleadssidebar" class="nav-link {{ request()->is('admin/leads/status/sell/*') ? 'active' : '' }}" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sellleadssidebar" data-key="t-apexcharts">
                                            Sell Leads
                                        </a>
                                        <div class="collapse menu-dropdown" id="sellleadssidebar">
                                            <ul class="nav nav-sm flex-column">
                                                <li class="nav-item">
                                                    <a href="{{url('admin/leads/status/sell')}}" class="nav-link" data-key="t-line"> All
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a href="{{url('admin/leads/status/sell/web-enquiry')}}" class="nav-link  {{ request()->is('admin/leads/status/sell/web-enquiry') ? 'active' : '' }}" class="nav-link" data-key="t-area"> Web Enquiry
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a href="{{url('admin/leads/status/sell/just-dial')}}" class="nav-link  {{ request()->is('admin/leads/status/sell/just-dial') ? 'active' : '' }}" data-key="t-horizontal">Just Dial</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a href="{{url('admin/leads/status/sell/facebook')}}" class="nav-link  {{ request()->is('admin/leads/status/sell/facebook') ? 'active' : '' }}" data-key="t-horizontal">Facebook</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a href="{{url('admin/leads/status/sell/other')}}" class="nav-link  {{ request()->is('admin/leads/status/sell/other') ? 'active' : '' }}" data-key="t-horizontal">Other</a>
                                                </li>



                                            </ul>
                                        </div>

                                    </li>
                                    <!-- <li class="nav-item">
                                        <a href="{{url('admin/leads/status/sell')}}" class="nav-link  {{ request()->is('admin/leads/status/sell') ? 'active' : '' }}" data-key="t-horizontal">Sell Leads</a>
                                    </li> -->


                                </ul>
                            </div>
                        </li>



                        <li class="nav-item">
                            <a class="nav-link menu-link )" href="#challansection" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class=" ri-car-washing-line"></i> <span data-key="t-layouts">Challans</span>
                            </a>
                            <div class="collapse menu-dropdown  {{ request()->is('admin/challan*') ? 'show' : '' }}" id="challansection">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{url('admin/challans')}}" class="nav-link {{ request()->is('admin/challans/all') ? 'active' : '' }}" data-key="t-horizontal">All Challans </a>
                                    </li>



                                </ul>
                            </div>
                        </li>


                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#inspection" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class=" ri-taxi-wifi-fill"></i> <span data-key="t-layouts">Inspection</span>
                            </a>
                            <div class="collapse menu-dropdown {{ request()->is('admin/lead-status/*') ? 'show' : '' }}" id="inspection">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{url('admin/lead-status/inspected')}}" class="nav-link {{ request()->is('admin/lead-status/inspected') ? 'active' : '' }}" data-key="t-horizontal">Completed Inspection </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/lead-status/inspection')}}" class="nav-link {{ request()->is('admin/lead-status/inspection') ? 'active' : '' }}" data-key="t-horizontal">Pending Inspection</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/lead-status/cancel')}}" class="nav-link {{ request()->is('admin/lead-status/cancel') ? 'active' : '' }}" data-key="t-horizontal">Cancelled Inspection</a>
                                    </li>
                                </ul>
                            </div>
                        </li>


                        @if(getlogindetail('branch_id') == 1)

                        <!-- <li class="nav-item">
                            <a class="nav-link menu-link" href="{{url('admin/lead-status/auction')}}">
                                <i class="ri-pencil-ruler-2-line"></i> <span data-key="t-dashboards">Auction Leads</span>
                            </a>
                        </li> -->

                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#live-auctions" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-compasses-2-line"></i> <span data-key="t-layouts">Auction Details</span>
                            </a>
                            <div class="collapse menu-dropdown {{ request()->is('admin/liveauction/*') ? 'show' : '' }}" id="live-auctions">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item ">
                                        <a href="{{url('admin/live-auctions')}}" class="nav-link {{ request()->is('admin/live-auctions') ? 'active' : '' }}" data-key="t-horizontal">Live Auction</a>
                                    </li>
                                    <li class="nav-item ">
                                        <a href="{{url('admin/liveauction/ocb')}}" class="nav-link {{ request()->is('admin/liveauction/ocb') ? 'active' : '' }}" data-key="t-horizontal">Quick Buy</a>
                                    </li>
                                    <li class="nav-item ">
                                        <a href="{{url('admin/liveauction/ocbpannelstaging')}}" class="nav-link" data-key="t-horizontal">Quick Buy Staging</a>
                                    </li>
                                    <li class="nav-item ">
                                        <a href="{{url('admin/liveauction/status/1')}}" class="nav-link {{ request()->is('admin/liveauction/status/1') ? 'active' : '' }}" data-key="t-horizontal">In Negotiation</a>
                                    </li>
                                    <li class="nav-item ">
                                        <a href="{{url('admin/liveauction/status/2')}}" class="nav-link  {{ request()->is('admin/liveauction/status/2') ? 'active' : '' }}" data-key="t-horizontal">In Procured</a>
                                    </li>
                                    <li class="nav-item ">
                                        <a href="{{url('admin/liveauction/status/3')}}" class="nav-link {{ request()->is('admin/liveauction/status/3') ? 'active' : '' }}" data-key="t-horizontal">RC Transfer</a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#inventory" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Unificars Inventory</span>
                            </a>
                            <div class="collapse menu-dropdown" id="inventory">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{url('admin/lead-status/inventory')}}" class="nav-link" data-key="t-horizontal">Inventory</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/lead-status/sold-cars')}}" class="nav-link" data-key="t-horizontal">Sold Cars</a>
                                    </li>

                                </ul>
                            </div>
                        </li>


                        @endif()
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#listedcars" data-bs-toggle="collapse"
                                role="button" aria-expanded="false" aria-controls="listedcars">
                                <i class="ri-earth-line"></i>
                                <span data-key="t-layouts">Website Cars</span>
                            </a>

                            <div class="collapse menu-dropdown" id="listedcars">
                                <ul class="nav nav-sm flex-column">

                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('admin.lead_analytics') }}">
                                            <span data-key="t-lead-analytics">Lead Analytics</span>
                                        </a>
                                    </li>


                                    <!-- Cars -->
                                    <li class="nav-item">
                                        <a href="{{ route('admin.car_stats') }}" class="nav-link">
                                            Stats
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/listings') }}" class="nav-link">
                                            Listings
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ url('admin/webcars/assured-cars') }}" class="nav-link">
                                            Assured Cars
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ url('admin/webcars/direct-from-sellers') }}" class="nav-link">
                                            Direct From Seller
                                        </a>
                                    </li>

                                    <!-- Users -->
                                    <li class="nav-item">
                                        <a href="{{ url('admin/website-users/all') }}" class="nav-link users-all">
                                            All Users
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ url('admin/website-users/listing') }}" class="nav-link users-car-listing">
                                            Car Listing Users
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ url('admin/website-users/inquiry') }}" class="nav-link users-inquiry">
                                            Inquiry Users
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a class="nav-link menu-link" href="{{ url('admin/inspection-requests') }}">
                                            <span data-key="t-layouts">Inspection Requests</span>
                                        </a>
                                    </li>

                                </ul>
                            </div>
                        </li>



                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#requests" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class=" ri-git-pull-request-line"></i> <span data-key="t-layouts">Request</span>
                            </a>
                            <div class="collapse menu-dropdown" id="requests">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item ">

                                        <a class="nav-link menu-link @yield('dashboard')" href="{{ url('admin/reframprice-request');}}">
                                            <span data-key="t-dashboards">Reframe Price Request</span>
                                        </a>



                                    </li>
                                    <li class="nav-item ">

                                        <a class="nav-link menu-link" href="{{ url('admin/pr-requests');}}">
                                            <span data-key="t-dashboards">Pr Request</span>
                                        </a>



                                    </li>
                                </ul>


                            </div>
                        </li>

                        <!-- <li class="nav-item">
                            <a class="nav-link menu-link" href="{{ url('admin/inspection-requests') }}">
                                <i class="ri-file-text-line"></i> <span data-key="t-layouts">Inspection Requests</span>
                            </a>
                        </li> -->

                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#dealslist" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-wallet-2-fill"></i> <span data-key="t-layouts">Current DRM Deals</span>
                            </a>
                            <div class="collapse menu-dropdown" id="dealslist">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ url('admin/currentdrmdeals/all') }}" class="nav-link" data-key="t-horizontal">All Deals
                                            @if(countDeals3('all') > 0)
                                            <span class="badge badge-pill bg-danger">{{ countDeals3('all') }}</span>
                                            @endif
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/currentdrmdeals/confirmed') }}" class="nav-link" data-key="t-horizontal">Confirmed Token
                                            @if(countDeals3('confirmeddeals') > 0)
                                            <span class="badge badge-pill bg-danger">{{ countDeals3('confirmeddeals') }}</span>
                                            @endif
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/currentdrmdeals/pending') }}" class="nav-link" data-key="t-horizontal">Pending Token Confirmation
                                            @if(countDeals3('pendingdeals') > 0)
                                            <span class="badge badge-pill bg-danger">{{ countDeals3('pendingdeals') }}</span>
                                            @endif
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/currentdrmdeals/declinedtoken') }}" class="nav-link" data-key="t-horizontal">Declined Token
                                            @if(countDeals3('declinedtokendeals') > 0)
                                            <span class="badge badge-pill bg-danger">{{ countDeals3('declinedtokendeals') }}</span>
                                            @endif
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/currentdrmdeals/notified') }}" class="nav-link" data-key="t-horizontal">Notified Drm
                                            @if(countDeals3('notifieddeals') > 0)
                                            <span class="badge badge-pill bg-danger">{{ countDeals3('notifieddeals') }}</span>
                                            @endif
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/currentdrmdeals/remaining-amount') }}" class="nav-link" data-key="t-horizontal">Pending Remaining Amount Confirmation
                                            @if(countDeals3('remainingamountdeals') > 0)
                                            <span class="badge badge-pill bg-danger">{{ countDeals3('remainingamountdeals') }}</span>
                                            @endif
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/currentdrmdeals/declinedremaining-amount') }}" class="nav-link" data-key="t-horizontal">Declined Remaining Amount Confirmation
                                            @if(countDeals3('declinedremainingamountdeals') > 0)
                                            <span class="badge badge-pill bg-danger">{{ countDeals3('declinedremainingamountdeals') }}</span>
                                            @endif
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/currentdrmdeals/confirmedremaining-amount') }}" class="nav-link" data-key="t-horizontal">Confirmed Remaining Amount Confirmation
                                            @if(countDeals3('confirmedremainingamountdeals') > 0)
                                            <span class="badge badge-pill bg-danger">{{ countDeals3('confirmedremainingamountdeals') }}</span>
                                            @endif
                                        </a>
                                    </li>
                                </ul>
                            </div>

                        </li>

                        @if(getlogindetail('branch_id') == 1)

                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#advertisement" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class=" ri-cup-fill"></i> <span data-key="t-layouts">Enquireis</span>
                            </a>
                            <div class="collapse menu-dropdown" id="advertisement">
                                <ul class="nav nav-sm flex-column">

                                    <li class="nav-item">
                                        <a href="{{url('admin/leads/buy/web-enquiry')}}" class="nav-link {{ request()->is('admin/leads/buy/web-enquiry') ? 'active' : '' }}" data-key="t-horizontal">Buy Enquiry</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link menu-link {{ request()->is('admin/dealerenquiries') ? 'active' : '' }}" href="{{ url('admin/dealerenquiries');}}">
                                            <span data-key="t-dashboards">Dealer Enquiry</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/webenquiries');}}" class="nav-link {{ request()->is('admin/webenquiries') ? 'active' : '' }}" data-key="t-horizontal">Web enquiries</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/advertisement/blogenquiries')}}" class="nav-link {{ request()->is('admin/blogenquiries') ? 'active' : '' }}" data-key="t-horizontal">Blogs Enquiry</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/advertisement/contact-us')}}" class="nav-link {{ request()->is('admin/contact-us') ? 'active' : '' }}" data-key="t-horizontal">Contact Us Enquiry</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/advertisement/reportdownload')}}" class="nav-link {{ request()->is('admin/reportdownload') ? 'active' : '' }}" data-key="t-horizontal">Report Download By</a>
                                    </li>
                                </ul>
                            </div>
                        </li>


                        @endif()






                        @if(getlogindetail('branch_id') == 1)

                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#brands" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-layout-3-line"></i> <span data-key="t-layouts">CMS</span>
                            </a>
                            <div class="collapse menu-dropdown" id="brands">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ url('admin/branch');}}" class="nav-link {{ request()->is('admin/branch') ? 'active' : '' }}" data-key="t-horizontal">Branch</a>
                                    </li>
                                    <!-- <li class="nav-item">
                                                <a href="{{ url('admin/brands');}}" class="nav-link" data-key="t-horizontal">Brands</a>
                                            </li> -->
                                    <li class="nav-item">
                                        <a href="{{ url('admin/sources');}}" class="nav-link {{ request()->is('admin/sources') ? 'active' : '' }}" data-key="t-horizontal">Sources</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/status');}}" class="nav-link {{ request()->is('admin/status') ? 'active' : '' }}" data-key="t-horizontal">Status</a>
                                    </li>
                                    <li class="nav-item">

                                        <a class="nav-link menu-link  {{ request()->is('admin/blogs') ? 'active' : '' }}" href="{{ url('admin/blogs');}}">
                                            <span data-key="t-dashboards">Blogs</span>
                                        </a>

                                    </li>
                                    <li class="nav-item">

                                        <a class="nav-link menu-link{{ request()->is('admin/subcribes') ? 'active' : '' }}" href="{{ url('admin/subcribes');}}">
                                            <span data-key="t-dashboards">Subscribe us </span>
                                        </a>

                                    </li>
                                </ul>
                            </div>
                        </li>

                        @endif()


                        <!-- <li class="nav-item">
                            <a class="nav-link menu-link" href="#inspection21" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Customers Visit</span>
                            </a>
                            <div class="collapse menu-dropdown" id="inspection21">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{url('admin/customer-visits')}}" class="nav-link" data-key="t-horizontal">All Visits </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/customer-visits/add')}}" class="nav-link" data-key="t-horizontal">Add New Visit</a>
                                    </li>
                                </ul>
                            </div>
                        </li> -->


                        <!-- <li class="nav-item">
                            <a class="nav-link menu-link" href="#inventory" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Unificars Inventory</span>
                            </a>
                            <div class="collapse menu-dropdown" id="inventory">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="#" class="nav-link" data-key="t-horizontal">Unificars Dealer</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="#" class="nav-link" data-key="t-horizontal">Customer Cars</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="#" class="nav-link" data-key="t-horizontal">Sold Cars </a>
                                    </li>
                                </ul>
                            </div>
                        </li> -->





                        @break

                        @case('Legal Check')

                        <li class="nav-item">
                            <a class="nav-link menu-link" href="{{ url('admin/dashboard');}}">
                                <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Dashboard</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#advertisement" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Legal Check</span>
                            </a>
                            <div class="menu-dropdown" id="advertisement">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{url('admin/legal-request/today')}}" class="nav-link" data-key="t-horizontal">Today Request </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/legal-request/all')}}" class="nav-link" data-key="t-horizontal">All Request</a>
                                    </li>

                                </ul>
                            </div>
                        </li>

                        @break


                        @case('Drm Manager')

                        <li class="nav-item">
                            <a class="nav-link menu-link" href="{{ url('admin/dashboard');}}">
                                <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Dashboard</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#auctionlist" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-compasses-2-line"></i> <span data-key="t-layouts">Auction Details</span>
                            </a>
                            <div class="collapse menu-dropdown" id="auctionlist">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item ">
                                        <a href="{{url('admin/live-auctions')}}" class="nav-link" data-key="t-horizontal">Live Auction</a>
                                    </li>
                                    <li class="nav-item ">
                                        <a href="{{url('admin/liveauction/ocb')}}" class="nav-link" data-key="t-horizontal">OCB</a>
                                    </li>
                                    <li class="nav-item ">
                                        <a href="{{url('admin/liveauction/status/1')}}" class="nav-link" data-key="t-horizontal">In Negotiation</a>
                                    </li>
                                    <li class="nav-item ">
                                        <a href="{{url('admin/liveauction/status/2')}}" class="nav-link" data-key="t-horizontal">In Procured</a>
                                    </li>
                                    <li class="nav-item ">
                                        <a href="{{url('admin/liveauction/status/3')}}" class="nav-link" data-key="t-horizontal">RC Transfer</a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#dealers" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-compasses-2-line"></i> <span data-key="t-layouts">Dealers Registrations</span>
                            </a>
                            <div class="collapse menu-dropdown" id="dealers">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item ">
                                        <a href="{{url('admin/dealers/create')}}" class="nav-link  {{request()->is('admin/dealers/create') ? 'active' : '' }}" data-key="t-horizontal">Create Account</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/dealers')}}" class="nav-link {{request()->route()->getName() == 'dealers.index' ? 'active' : '' }}" data-key="t-horizontal">All Accounts</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/dealers-view/paid')}}" class="nav-link {{ (request()->is('admin/dealers-view/paid')) ? 'active' : '' }}" data-key="t-horizontal">Paid Accounts </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/dealers-view/refund')}}" class="nav-link {{ (request()->is('admin/dealers-view/refund')) ? 'active' : '' }}" data-key="t-horizontal">Refund Accounts </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/dealers-view/pending')}}" class="nav-link {{ (request()->is('admin/dealers-view/pending')) ? 'active' : '' }}" data-key="t-horizontal">Pending Accounts</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/dealers-view/active')}}" class="nav-link {{ (request()->is('admin/dealers-view/paid')) ? 'active' : '' }}" data-key="t-horizontal">Active Accounts</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/dealers-view/non-active')}}" class="nav-link {{ (request()->is('admin/dealers-view/paid')) ? 'active' : '' }}" data-key="t-horizontal">Non Active Accounts </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="nav-item">


                            <a href="{{ url('admin/mis/dealer_reporting');}}" class="nav-link @yield('teams')" data-key="t-horizontal"> <i class="ri-dashboard-2-line"></i> Dealer Live Bidding</a>
                        </li>



                        @break

                        @case('Accounts')

                        <li class="nav-item">
                            <a class="nav-link menu-link @yield('dashboard')" href="{{ url('admin/dashboard');}}">
                                <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Dashboard</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#dealslist" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-wallet-2-fill"></i> <span data-key="t-layouts">DRM Deals</span>
                            </a>
                            <div class="menu-dropdown" id="dealslist">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ url('admin/deals/all') }}" class="nav-link" data-key="t-horizontal">All Deals
                                            @if(accountsdrmaccess()['alldeals'] > 0)
                                            <span class="badge badge-pill bg-danger">{{ accountsdrmaccess()['alldeals'] }}</span>
                                            @endif
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/deals/confirmed') }}" class="nav-link" data-key="t-horizontal">Confirmed Token
                                            @if(accountsdrmaccess()['confirmeddeals'] > 0)
                                            <span class="badge badge-pill bg-danger">{{ accountsdrmaccess()['confirmeddeals'] }}</span>
                                            @endif
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/deals/pending') }}" class="nav-link" data-key="t-horizontal">Pending Token Confirmation
                                            @if(accountsdrmaccess()['pendingdeals'] > 0)
                                            <span class="badge badge-pill bg-danger">{{ accountsdrmaccess()['pendingdeals'] }}</span>
                                            @endif
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/deals/declinedtoken') }}" class="nav-link" data-key="t-horizontal">Declined Token
                                            @if(accountsdrmaccess()['declinedtokendeals'] > 0)
                                            <span class="badge badge-pill bg-danger">{{ accountsdrmaccess()['declinedtokendeals'] }}</span>
                                            @endif
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/deals/notified') }}" class="nav-link" data-key="t-horizontal">Notified Drm
                                            @if(accountsdrmaccess()['notifieddeals'] > 0)
                                            <span class="badge badge-pill bg-danger">{{ accountsdrmaccess()['notifieddeals'] }}</span>
                                            @endif
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/deals/remaining-amount') }}" class="nav-link" data-key="t-horizontal">Pending Remaining Amount Confirmation
                                            @if(accountsdrmaccess()['remainingamountdeals'] > 0)
                                            <span class="badge badge-pill bg-danger">{{ accountsdrmaccess()['remainingamountdeals'] }}</span>
                                            @endif
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/deals/declinedremaining-amount') }}" class="nav-link" data-key="t-horizontal">Declined Remaining Amount Confirmation
                                            @if(accountsdrmaccess()['declinedremainingamountdeals'] > 0)
                                            <span class="badge badge-pill bg-danger">{{ accountsdrmaccess()['declinedremainingamountdeals'] }}</span>
                                            @endif
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/deals/confirmedremaining-amount') }}" class="nav-link" data-key="t-horizontal">Confirmed Remaining Amount Confirmation
                                            @if(accountsdrmaccess()['confirmedremainingamountdeals'] > 0)
                                            <span class="badge badge-pill bg-danger">{{ accountsdrmaccess()['confirmedremainingamountdeals'] }}</span>
                                            @endif
                                        </a>
                                    </li>
                                </ul>
                            </div>

                        </li>

                        <!-- <li class="nav-item">
                        <a class="nav-link menu-link active" href="#dealerleads" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                            <i class=" ri-wallet-2-fill"></i> <span data-key="t-layouts">Dealer Deals</span>
                        </a>
                        <div class=" menu-dropdown" id="dealerleads">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="{{ url('admin/deals/all');}}" class="nav-link" data-key="t-horizontal">All Deals</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ url('admin/deals/confirmed');}}" class="nav-link" data-key="t-horizontal">Confirmed Token</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ url('admin/deals/pending');}}" class="nav-link" data-key="t-horizontal">Pending Token Confirmation </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ url('admin/deals/declinedtoken');}}" class="nav-link" data-key="t-horizontal">Declined Token </a>
                                </li>

                                <li class="nav-item">
                                    <a href="{{ url('admin/deals/notified');}}" class="nav-link" data-key="t-horizontal">Notified Drm </a>
                                </li>

                                <li class="nav-item">
                                    <a href="{{ url('admin/deals/remaining-amount');}}" class="nav-link" data-key="t-horizontal">Pending Remaning Amount Confirmation</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ url('admin/deals/declinedremaining-amount');}}" class="nav-link" data-key="t-horizontal">Declined Remaning Amount Confirmation</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ url('admin/deals/confirmedremaining-amount');}}" class="nav-link" data-key="t-horizontal">Confirmed Remaning Amount Confirmation</a>
                                </li>


                            </ul>
                        </div>
                    </li> -->

                        <li class="nav-item">
                            <a class="nav-link menu-link active" href="#leads" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class=" ri-wallet-2-fill"></i> <span data-key="t-layouts">Customer Deals</span>
                            </a>
                            <div class=" menu-dropdown" id="leads">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ url('admin/customer/deals/all');}}" class="nav-link" data-key="t-horizontal">All Deals
                                            @if(countDeals4('all') > 0)
                                            <span class="badge badge-pill bg-danger">{{ countDeals4('all') }}</span>
                                            @endif
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/customer/deals/clienttoken');}}" class="nav-link" data-key="t-horizontal">Client Token Release Request
                                            @if(countDeals4('clienttoken') > 0)
                                            <span class="badge badge-pill bg-danger">{{ countDeals4('clienttoken') }}</span>
                                            @endif
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/customer/deals/released');}}" class="nav-link" data-key="t-horizontal">Released Client Token
                                            @if(countDeals4('released') > 0)
                                            <span class="badge badge-pill bg-danger">{{ countDeals4('released') }}</span>
                                            @endif
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/customer/deals/pendingreleased');}}" class="nav-link" data-key="t-horizontal">Client Remaining Amount release Request
                                            @if(countDeals4('pendingreleased') > 0)
                                            <span class="badge badge-pill bg-danger">{{ countDeals4('pendingreleased') }}</span>
                                            @endif
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/customer/deals/remainingrelased');}}" class="nav-link" data-key="t-horizontal">Remaining Client Payment Paid
                                            @if(countDeals4('remainingrelased') > 0)
                                            <span class="badge badge-pill bg-danger">{{ countDeals4('remainingrelased') }}</span>
                                            @endif
                                        </a>
                                    </li>

                                </ul>
                            </div>
                        </li>
                        @break


                        @case('Manager')
                        @case('Bdm')
                        @php $teaminfos = DB::table('users')->where('id',getlogindetail('id'))->first() @endphp
                        @if($teaminfos->team_id == 1)
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="{{ url('admin/dashboard');}}">
                                <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Dashboard</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#team" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-layout-3-line"></i> <span data-key="t-layouts">My Team</span>
                            </a>
                            <div class="collapse menu-dropdown" id="team">
                                <ul class="nav nav-sm flex-column">
                                    <!-- <li class="nav-item">
                                                    <a href="{{ url('admin/brands');}}" class="nav-link" data-key="t-horizontal">Brands</a>
                                                </li> -->
                                    <li class="nav-item">
                                        <a href="{{ url('admin/staff');}}" class="nav-link" data-key="t-horizontal">Members</a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#leads" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-layout-3-line"></i> <span data-key="t-layouts">leads</span>
                            </a>
                            <div class="collapse menu-dropdown" id="leads">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ url('admin/show/assigned-leads');}}" class="nav-link" data-key="t-horizontal">All Leads</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/show/buy');}}" class="nav-link" data-key="t-horizontal">Buy Leads</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/show/sell');}}" class="nav-link" data-key="t-horizontal">Sell Leads</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/show/scrap');}}" class="nav-link" data-key="t-horizontal">Scrap Leads</a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ url('admin/lead-status/today-contacted');}}" class="nav-link" data-key="t-horizontal">Today Contacted Leads</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/lead-status/pending');}}" class="nav-link" data-key="t-horizontal">Pending Leads </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/lead-status/materialised');}}" class="nav-link" data-key="t-horizontal">Materialized Leads </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/lead-status/declined');}}" class="nav-link" data-key="t-horizontal">Declined Leads </a>
                                    </li>
                                    <!-- <li class="nav-item">
                                            <a href="{{ url('admin/leads/');}}" class="nav-link" data-key="t-horizontal">Pending Leads</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="{{ url('admin/leads');}}" class="nav-link" data-key="t-horizontal">Assigned Leads</a>
                                        </li> -->
                                </ul>
                            </div>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#inspection" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Inspection</span>
                            </a>
                            <div class="collapse menu-dropdown" id="inspection">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{url('admin/lead-status/inspected')}}" class="nav-link" data-key="t-horizontal">Completed Inspection </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/lead-status/inspection')}}" class="nav-link" data-key="t-horizontal">Pending Inspection</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/lead-status/cancel')}}" class="nav-link" data-key="t-horizontal">Cancelled Inspection</a>
                                    </li>
                                </ul>
                            </div>
                        </li>



                        <li class="nav-item">
                            <a class="nav-link menu-link" href="{{url('admin/lead-status/auction')}}">
                                <i class="ri-pencil-ruler-2-line"></i> <span data-key="t-dashboards">Auction Leads</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#inventory" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Unificars Inventory</span>
                            </a>
                            <div class="collapse menu-dropdown" id="inventory">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="#" class="nav-link" data-key="t-horizontal">Unificars Dealer</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="#" class="nav-link" data-key="t-horizontal">Customer Cars</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="#" class="nav-link" data-key="t-horizontal">Sold Cars </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#dealers" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-compasses-2-line"></i> <span data-key="t-layouts">Dealers Registrations</span>
                            </a>
                            <div class="collapse menu-dropdown" id="dealers">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item ">
                                        <a href="{{url('admin/dealers/create')}}" class="nav-link  {{request()->is('admin/dealers/create') ? 'active' : '' }}" data-key="t-horizontal">Create Account</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/dealers')}}" class="nav-link {{request()->route()->getName() == 'dealers.index' ? 'active' : '' }}" data-key="t-horizontal">All Accounts</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/dealers-view/paid')}}" class="nav-link {{ (request()->is('admin/dealers-view/paid')) ? 'active' : '' }}" data-key="t-horizontal">Paid Accounts </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/dealers-view/refund')}}" class="nav-link {{ (request()->is('admin/dealers-view/refund')) ? 'active' : '' }}" data-key="t-horizontal">Refund Accounts </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/dealers-view/pending')}}" class="nav-link {{ (request()->is('admin/dealers-view/pending')) ? 'active' : '' }}" data-key="t-horizontal">Pending Accounts</a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#dealers" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-compasses-2-line"></i> <span data-key="t-layouts">Auction Details</span>
                            </a>
                            <div class="collapse menu-dropdown" id="dealers">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item ">
                                        <a href="{{url('admin/live-auctions')}}" class="nav-link" data-key="t-horizontal">Live Auction</a>
                                    </li>
                                    <li class="nav-item ">
                                        <a href="{{url('admin/liveauction/ocb')}}" class="nav-link" data-key="t-horizontal">OCB</a>
                                    </li>
                                    <li class="nav-item ">
                                        <a href="{{url('admin/liveauction/status/1')}}" class="nav-link" data-key="t-horizontal">In Negotiation</a>
                                    </li>
                                    <li class="nav-item ">
                                        <a href="{{url('admin/liveauction/status/2')}}" class="nav-link" data-key="t-horizontal">In Procured</a>
                                    </li>
                                    <li class="nav-item ">
                                        <a href="{{url('admin/liveauction/status/3')}}" class="nav-link" data-key="t-horizontal">RC Transfer</a>
                                    </li>
                                </ul>
                            </div>
                        </li>


                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#advertisement" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Advertisement</span>
                            </a>
                            <div class="collapse menu-dropdown" id="advertisement">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{url('admin/advertisement/buy')}}" class="nav-link" data-key="t-horizontal">Buy </a>
                                    </li>
                                    <a class="nav-link menu-link @yield('dashboard')" href="{{ url('admin/webenquiries');}}">
                                        <span data-key="t-dashboards">Web enquiries</span>
                                    </a>

                                    <!-- <li class="nav-item">
                                            <a href="{{url('admin/lead-status/inspection')}}" class="nav-link" data-key="t-horizontal">Pending Inspection</a>
                                        </li> -->
                                </ul>
                            </div>
                        </li>

                        <!-- <li class="nav-item">
                            <a class="nav-link menu-link @yield('dashboard')" href="{{ url('admin/webenquiries');}}">
                                <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Web enquiries</span>
                            </a>
                        </li> -->



                        @elseif($teaminfos->team_id == 3)
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="{{ url('admin/dashboard');}}">
                                <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Dashboard</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#leads" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-layout-3-line"></i> <span data-key="t-layouts">leads</span>
                            </a>
                            <div class="collapse menu-dropdown" id="leads">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ url('admin/show/assigned-leads');}}" class="nav-link" data-key="t-horizontal">All Leads</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/show/buy');}}" class="nav-link" data-key="t-horizontal">Buy Leads</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/show/sell');}}" class="nav-link" data-key="t-horizontal">Sell Leads</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/show/scrap');}}" class="nav-link" data-key="t-horizontal">Scrap Leads</a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ url('admin/lead-status/today-contacted');}}" class="nav-link" data-key="t-horizontal">Today Contacted Leads</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/lead-status/pending');}}" class="nav-link" data-key="t-horizontal">Pending Leads </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/lead-status/materialised');}}" class="nav-link" data-key="t-horizontal">Materialized Leads </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/lead-status/declined');}}" class="nav-link" data-key="t-horizontal">Declined Leads </a>
                                    </li>
                                    <!-- <li class="nav-item">
                                        <a href="{{ url('admin/leads/');}}" class="nav-link" data-key="t-horizontal">Pending Leads</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/leads');}}" class="nav-link" data-key="t-horizontal">Assigned Leads</a>
                                    </li> -->
                                </ul>
                            </div>
                        </li>


                        @else()
                        <!-- <li class="nav-item">
                            <a class="nav-link menu-link @yield('dashboard')" href="{{ url('admin/webenquiries');}}">
                                <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Web enquiries</span>
                            </a>
                        </li>
 -->

















                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#leads" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-layout-3-line"></i> <span data-key="t-layouts"> Leads</span>
                            </a>
                            <div class="collapse menu-dropdown" id="leads">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ url('admin/lead-status/inspected');}}" class="nav-link" data-key="t-horizontal">All Leads</a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ url('admin/show/today-contacted');}}" class="nav-link" data-key="t-horizontal">Assigned Leads</a>
                                    </li>


                                    <!-- <li class="nav-item">
                                        <a href="{{ url('admin/lead-status/pending');}}" class="nav-link" data-key="t-horizontal">Pending Leads </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/lead-status/materialised');}}" class="nav-link" data-key="t-horizontal">Materialized Leads </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/lead-status/declined');}}" class="nav-link" data-key="t-horizontal">Declined Leads </a>
                                    </li> -->
                                    <!-- <li class="nav-item">
                                        <a href="{{ url('admin/leads/');}}" class="nav-link" data-key="t-horizontal">Pending Leads</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/leads');}}" class="nav-link" data-key="t-horizontal">Assigned Leads</a>
                                    </li> -->
                                </ul>
                            </div>
                        </li>
                        <!-- <li class="nav-item">
                            <a class="nav-link menu-link" href="{{url('admin/lead-status/inventory')}}">
                                <i class="ri-pencil-ruler-2-line"></i> <span data-key="t-dashboards">Inventory</span>
                            </a>
                        </li> -->
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#dealers" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-compasses-2-line"></i> <span data-key="t-layouts">Dealers Registrations</span>
                            </a>
                            <div class="collapse menu-dropdown" id="dealers">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item ">
                                        <a href="{{url('admin/dealers/create')}}" class="nav-link  {{request()->is('admin/dealers/create') ? 'active' : '' }}" data-key="t-horizontal">Create Account</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/dealers')}}" class="nav-link {{request()->route()->getName() == 'dealers.index' ? 'active' : '' }}" data-key="t-horizontal">All Accounts</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/dealers-view/paid')}}" class="nav-link {{ (request()->is('admin/dealers-view/paid')) ? 'active' : '' }}" data-key="t-horizontal">Paid Accounts </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/dealers-view/refund')}}" class="nav-link {{ (request()->is('admin/dealers-view/refund')) ? 'active' : '' }}" data-key="t-horizontal">Refund Accounts </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/dealers-view/pending')}}" class="nav-link {{ (request()->is('admin/dealers-view/pending')) ? 'active' : '' }}" data-key="t-horizontal">Pending Accounts</a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#dealers" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-compasses-2-line"></i> <span data-key="t-layouts">Auction Details</span>
                            </a>
                            <div class="collapse menu-dropdown" id="dealers">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item ">
                                        <a href="{{url('admin/live-auctions')}}" class="nav-link" data-key="t-horizontal">Live Auction</a>
                                    </li>
                                    <li class="nav-item ">
                                        <a href="{{url('admin/liveauction/ocb')}}" class="nav-link" data-key="t-horizontal">OCB</a>
                                    </li>
                                    <li class="nav-item ">
                                        <a href="{{url('admin/liveauction/status/1')}}" class="nav-link" data-key="t-horizontal">In Negotiation</a>
                                    </li>
                                    <li class="nav-item ">
                                        <a href="{{url('admin/liveauction/status/2')}}" class="nav-link" data-key="t-horizontal">In Procured</a>
                                    </li>
                                    <li class="nav-item ">
                                        <a href="{{url('admin/liveauction/status/3')}}" class="nav-link" data-key="t-horizontal">RC Transfer</a>
                                    </li>
                                </ul>
                            </div>
                        </li>


                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#legalcheckforra" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Legal Check</span>
                            </a>
                            <div class="menu-dropdown" id="legalcheckforra">
                                <ul class="nav nav-sm flex-column">

                                    <li class="nav-item">
                                        <a href="{{url('admin/legal-request/all')}}" class="nav-link" data-key="t-horizontal">Your Request</a>
                                    </li>

                                </ul>
                            </div>
                        </li>


                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#radeals" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-hand-coin-line"></i> <span data-key="t-layouts">Your Deals</span>
                            </a>
                            <div class="menu-dropdown" id="radeals">
                                <ul class="nav nav-sm flex-column">

                                    <li class="nav-item">
                                        <a href="{{url('admin/ra-deals/all')}}" class="nav-link" data-key="t-horizontal">Your Deals</a>
                                    </li>

                                </ul>
                            </div>
                        </li>



                        @endif()
                        @break

                        @case('Admin Support')

                        <li class="nav-item">
                            <a class="nav-link menu-link" href="{{ url('admin/dashboard');}}">
                                <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Dashboard</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#users" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Assign User Role</span>
                            </a>
                            <div class="collapse menu-dropdown" id="users">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item ">
                                        <a href="{{ url('admin/roles');}}" class="nav-link @yield('roles')" data-key="t-horizontal">Designations</a>
                                    </li>
                                </ul>
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item ">
                                        <a href="{{ url('admin/teams');}}" class="nav-link @yield('teams')" data-key="t-horizontal">Departments</a>
                                    </li>
                                </ul>
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{ url('admin/users');}}" class="nav-link @yield('users')" data-key="t-horizontal">All Users</a>
                                    </li>
                                </ul>
                                {{-- get the roles and then  show layout --}}
                                @php
                                $usersss = DB::table('teams')->get(['id','name']);
                                @endphp
                                @foreach( $usersss as $usersrole)
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item ">
                                        <a class="nav-link menu-link @yield('{{Str::headline($usersrole->name)}}')" href="{{ url('admin/users/department/'.$usersrole->id)}}">
                                            {{ ucfirst($usersrole->name) }} </span>
                                        </a>
                                    </li>
                                </ul>
                                @endforeach
                            </div>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#dealers" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-compasses-2-line"></i> <span data-key="t-layouts">Dealers Registrations</span>
                            </a>
                            <div class="collapse menu-dropdown" id="dealers">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item ">
                                        <a href="{{url('admin/dealers/create')}}" class="nav-link  {{request()->is('admin/dealers/create') ? 'active' : '' }}" data-key="t-horizontal">Create Account</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/dealers')}}" class="nav-link {{request()->route()->getName() == 'dealers.index' ? 'active' : '' }}" data-key="t-horizontal">All Accounts</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/dealers-view/paid')}}" class="nav-link {{ (request()->is('admin/dealers-view/paid')) ? 'active' : '' }}" data-key="t-horizontal">Paid Accounts </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/dealers-view/refund')}}" class="nav-link {{ (request()->is('admin/dealers-view/refund')) ? 'active' : '' }}" data-key="t-horizontal">Refund Accounts </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/dealers-view/pending')}}" class="nav-link {{ (request()->is('admin/dealers-view/pending')) ? 'active' : '' }}" data-key="t-horizontal">Pending Accounts</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/dealers-view/active')}}" class="nav-link {{ (request()->is('admin/dealers-view/paid')) ? 'active' : '' }}" data-key="t-horizontal">Active Accounts</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/dealers-view/non-active')}}" class="nav-link {{ (request()->is('admin/dealers-view/paid')) ? 'active' : '' }}" data-key="t-horizontal">Non Active Accounts </a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link menu-link @yield('leads')" href="{{ url('admin/leads');}}">
                                <i class="ri-honour-line"></i> <span data-key="t-registration">Leads</span>
                            </a>
                        </li>



                        @break
                        @case('Car Jockey')
                        @dd("Please use inspection app")
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="{{ url('admin/dashboard');}}">
                                <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Dashboard</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#team" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Inspection</span>
                            </a>
                            <div class="collapse menu-dropdown" id="team">
                                <ul class="nav nav-sm flex-column">

                                    <li class="nav-item">
                                        <a href="{{ url('admin/inspections/pending');}}" class="nav-link" data-key="t-horizontal">New Inspection </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/inspections/qc');}}" class="nav-link" data-key="t-horizontal">QC Pending </a>
                                    </li>
                                    @if(gethostbyaddr($_SERVER['REMOTE_ADDR'])!='160.202.38.128')
                                    <li class="nav-item">
                                        <a href="{{ url('admin/inspections/all');}}" class="nav-link" data-key="t-horizontal">All </a>
                                    </li>
                                    @endif()
                                    <li class="nav-item">
                                        <a href="{{ url('admin/cj/cjrejcted');}}" class="nav-link" data-key="t-horizontal"> Inspection Miss</a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        @break


                        @case('Operation Manager')
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="{{ url('admin/dashboard');}}">
                                <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Dashboard</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="{{ url('admin/track-agents');}}">
                                <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards"> Calling Agents</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#inventory" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Unificars Inventory</span>
                            </a>
                            <div class="collapse menu-dropdown" id="inventory">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{url('admin/lead-status/inventory')}}" class="nav-link" data-key="t-horizontal">Inventory</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/lead-status/sold-cars')}}" class="nav-link" data-key="t-horizontal">Sold Cars</a>
                                    </li>

                                </ul>
                            </div>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#live-auctions" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-compasses-2-line"></i> <span data-key="t-layouts">Auction Details</span>
                            </a>
                            <div class="collapse menu-dropdown" id="live-auctions">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item ">
                                        <a href="{{url('admin/live-auctions')}}" class="nav-link" data-key="t-horizontal">Live Auction</a>
                                    </li>
                                    <li class="nav-item ">
                                        <a href="{{url('admin/liveauction/ocb')}}" class="nav-link" data-key="t-horizontal">OCB</a>
                                    </li>
                                    <li class="nav-item ">
                                        <a href="{{url('admin/liveauction/status/1')}}" class="nav-link" data-key="t-horizontal">In Negotiation</a>
                                    </li>
                                    <li class="nav-item ">
                                        <a href="{{url('admin/liveauction/status/2')}}" class="nav-link" data-key="t-horizontal">In Procured</a>
                                    </li>
                                    <li class="nav-item ">
                                        <a href="{{url('admin/liveauction/status/3')}}" class="nav-link" data-key="t-horizontal">RC Transfer</a>
                                    </li>
                                </ul>
                            </div>
                        </li>


                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#inspection" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Inspection</span>
                            </a>
                            <div class="collapse menu-dropdown" id="inspection">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{url('admin/lead-status/inspected')}}" class="nav-link" data-key="t-horizontal">Completed Inspection </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/lead-status/inspection')}}" class="nav-link" data-key="t-horizontal">Pending Inspection</a>
                                    </li>

                                </ul>
                            </div>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#dealers" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-compasses-2-line"></i> <span data-key="t-layouts">Dealers Registrations</span>
                            </a>
                            <div class="collapse menu-dropdown" id="dealers">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item ">
                                        <a href="{{url('admin/dealers/create')}}" class="nav-link  {{request()->is('admin/dealers/create') ? 'active' : '' }}" data-key="t-horizontal">Create Account</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/dealers')}}" class="nav-link {{request()->route()->getName() == 'dealers.index' ? 'active' : '' }}" data-key="t-horizontal">All Accounts</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/dealers-view/paid')}}" class="nav-link {{ (request()->is('admin/dealers-view/paid')) ? 'active' : '' }}" data-key="t-horizontal">Paid Accounts </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/dealers-view/refund')}}" class="nav-link {{ (request()->is('admin/dealers-view/refund')) ? 'active' : '' }}" data-key="t-horizontal">Refund Accounts </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/dealers-view/pending')}}" class="nav-link {{ (request()->is('admin/dealers-view/pending')) ? 'active' : '' }}" data-key="t-horizontal">Pending Accounts</a>
                                    </li>
                                </ul>
                            </div>
                        </li>


                        @break


                        @case('Retail Manager')
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="{{ url('admin/dashboard');}}">
                                <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Dashboard</span>
                            </a>
                        </li>


                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#inventory" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Unificars Inventory</span>
                            </a>
                            <div class="collapse menu-dropdown" id="inventory">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{url('admin/lead-status/inventory')}}" class="nav-link" data-key="t-horizontal">Inventory</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/lead-status/sold-cars')}}" class="nav-link" data-key="t-horizontal">Sold Cars</a>
                                    </li>

                                </ul>
                            </div>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#live-auctions" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-compasses-2-line"></i> <span data-key="t-layouts">Auction Details</span>
                            </a>
                            <div class="collapse menu-dropdown" id="live-auctions">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item ">
                                        <a href="{{url('admin/live-auctions')}}" class="nav-link" data-key="t-horizontal">Live Auction</a>
                                    </li>
                                    <li class="nav-item ">
                                        <a href="{{url('admin/liveauction/ocb')}}" class="nav-link" data-key="t-horizontal">OCB</a>
                                    </li>
                                    <li class="nav-item ">
                                        <a href="{{url('admin/liveauction/status/1')}}" class="nav-link" data-key="t-horizontal">In Negotiation</a>
                                    </li>
                                    <li class="nav-item ">
                                        <a href="{{url('admin/liveauction/status/2')}}" class="nav-link" data-key="t-horizontal">In Procured</a>
                                    </li>
                                    <li class="nav-item ">
                                        <a href="{{url('admin/liveauction/status/3')}}" class="nav-link" data-key="t-horizontal">RC Transfer</a>
                                    </li>
                                </ul>
                            </div>
                        </li>


                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#inspection" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Inspection</span>
                            </a>
                            <div class="collapse menu-dropdown" id="inspection">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{url('admin/lead-status/inspected')}}" class="nav-link" data-key="t-horizontal">Completed Inspection </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/lead-status/inspection')}}" class="nav-link" data-key="t-horizontal">Pending Inspection</a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        {{-- <li class="nav-item">
                            <a class="nav-link menu-link" href="#dealers" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-compasses-2-line"></i> <span data-key="t-layouts">Dealers Registrations</span>
                            </a>
                            <div class="collapse menu-dropdown" id="dealers">
                                <ul class="nav nav-sm flex-column">
                                   
                                    <li class="nav-item">
                                        <a href="{{url('admin/dealers')}}" class="nav-link {{request()->route()->getName() == 'dealers.index' ? 'active' : '' }}" data-key="t-horizontal">All Accounts</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{url('admin/dealers-view/paid')}}" class="nav-link {{ (request()->is('admin/dealers-view/paid')) ? 'active' : '' }}" data-key="t-horizontal">Paid Accounts </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{url('admin/dealers-view/refund')}}" class="nav-link {{ (request()->is('admin/dealers-view/refund')) ? 'active' : '' }}" data-key="t-horizontal">Refund Accounts </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{url('admin/dealers-view/pending')}}" class="nav-link {{ (request()->is('admin/dealers-view/pending')) ? 'active' : '' }}" data-key="t-horizontal">Pending Accounts</a>
                        </li>
                    </ul>
                </div>
                </li> --}}


                @break



                @case('Dealer Associate')
                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ url('admin/dashboard');}}">
                        <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Dashboard</span>
                    </a>
                </li>



                <li class="nav-item">
                    <a class="nav-link menu-link" href="#live-auctions" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                        <i class="ri-compasses-2-line"></i> <span data-key="t-layouts">Auction Details</span>
                    </a>
                    <div class="collapse menu-dropdown" id="live-auctions">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item ">
                                <a href="{{url('admin/live-auctions')}}" class="nav-link" data-key="t-horizontal">Live Auction</a>
                            </li>

                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="#dealers" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                        <i class="ri-compasses-2-line"></i> <span data-key="t-layouts">Dealers Registrations</span>
                    </a>
                    <div class="collapse menu-dropdown" id="dealers">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item ">
                                <a href="{{url('admin/dealers/create')}}" class="nav-link  {{request()->is('admin/dealers/create') ? 'active' : '' }}" data-key="t-horizontal">Create Account</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{url('admin/dealers')}}" class="nav-link {{request()->route()->getName() == 'dealers.index' ? 'active' : '' }}" data-key="t-horizontal">All Accounts</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{url('admin/dealers-view/paid')}}" class="nav-link {{ (request()->is('admin/dealers-view/paid')) ? 'active' : '' }}" data-key="t-horizontal">Paid Accounts </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{url('admin/dealers-view/refund')}}" class="nav-link {{ (request()->is('admin/dealers-view/refund')) ? 'active' : '' }}" data-key="t-horizontal">Refund Accounts </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{url('admin/dealers-view/pending')}}" class="nav-link {{ (request()->is('admin/dealers-view/pending')) ? 'active' : '' }}" data-key="t-horizontal">Pending Accounts</a>
                            </li>
                        </ul>
                    </div>
                </li>


                <li class="nav-item">
                    <a class="nav-link menu-link" href="#inspection" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                        <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Inspection</span>
                    </a>
                    <div class="collapse menu-dropdown" id="inspection">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="{{url('admin/lead-status/inspected')}}" class="nav-link" data-key="t-horizontal">Completed Inspection </a>
                            </li>

                        </ul>
                    </div>
                </li>







                @break
                @case('Sales Team Leader')
                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ url('admin/dashboard');}}">
                        <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Dashboard</span>
                    </a>
                </li>



                <li class="nav-item">
                    <a class="nav-link menu-link" href="#live-auctions" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                        <i class="ri-compasses-2-line"></i> <span data-key="t-layouts">Auction Details</span>
                    </a>
                    <div class="collapse menu-dropdown" id="live-auctions">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item ">
                                <a href="{{url('admin/live-auctions')}}" class="nav-link" data-key="t-horizontal">Live Auction</a>
                            </li>

                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="#dealers" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                        <i class="ri-compasses-2-line"></i> <span data-key="t-layouts">Dealers Registrations</span>
                    </a>
                    <div class="collapse menu-dropdown" id="dealers">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item ">
                                <a href="{{url('admin/dealers/create')}}" class="nav-link  {{request()->is('admin/dealers/create') ? 'active' : '' }}" data-key="t-horizontal">Create Account</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{url('admin/dealers')}}" class="nav-link {{request()->route()->getName() == 'dealers.index' ? 'active' : '' }}" data-key="t-horizontal">All Accounts</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{url('admin/dealers-view/paid')}}" class="nav-link {{ (request()->is('admin/dealers-view/paid')) ? 'active' : '' }}" data-key="t-horizontal">Paid Accounts </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{url('admin/dealers-view/refund')}}" class="nav-link {{ (request()->is('admin/dealers-view/refund')) ? 'active' : '' }}" data-key="t-horizontal">Refund Accounts </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{url('admin/dealers-view/pending')}}" class="nav-link {{ (request()->is('admin/dealers-view/pending')) ? 'active' : '' }}" data-key="t-horizontal">Pending Accounts</a>
                            </li>
                        </ul>
                    </div>
                </li>


                <li class="nav-item">
                    <a class="nav-link menu-link" href="#inspection" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                        <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Inspection</span>
                    </a>
                    <div class="collapse menu-dropdown" id="inspection">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="{{url('admin/lead-status/inspected')}}" class="nav-link" data-key="t-horizontal">Completed Inspection </a>
                            </li>

                        </ul>
                    </div>
                </li>







                @break

                @case('Kam')
                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ url('admin/dashboard');}}">
                        <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Dashboard</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="#dealers" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                        <i class="ri-compasses-2-line"></i> <span data-key="t-layouts">Dealers Registrations</span>
                    </a>
                    <div class="collapse menu-dropdown" id="dealers">
                        <ul class="nav nav-sm flex-column">

                            <li class="nav-item">
                                <a href="{{url('admin/dealers')}}" class="nav-link {{request()->route()->getName() == 'dealers.index' ? 'active' : '' }}" data-key="t-horizontal">All Accounts</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{url('admin/dealers/create')}}" class="nav-link {{request()->route()->getName() == 'dealers.index' ? 'active' : '' }}" data-key="t-horizontal">Create Accounts</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{url('admin/dealers-view/paid')}}" class="nav-link {{ (request()->is('admin/dealers-view/paid')) ? 'active' : '' }}" data-key="t-horizontal">Paid Accounts </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{url('admin/dealers-view/refund')}}" class="nav-link {{ (request()->is('admin/dealers-view/refund')) ? 'active' : '' }}" data-key="t-horizontal">Refund Accounts </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{url('admin/dealers-view/pending')}}" class="nav-link {{ (request()->is('admin/dealers-view/pending')) ? 'active' : '' }}" data-key="t-horizontal">Pending Accounts</a>
                            </li>
                        </ul>
                    </div>
                </li>


                @break



                @case('Drm')
                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ url('admin/dashboard');}}">
                        <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Dashboard</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="#advertisement" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                        <i class="ri-layout-3-line"></i> <span data-key="t-layouts">All Assigned Leads</span>
                    </a>
                    <div class="collapse menu-dropdown" id="advertisement">
                        <ul class="nav nav-sm flex-column">
                            <!-- <li class="nav-item">
                                <a href="{{url('admin/advertisement/buy')}}" class="nav-link" data-key="t-horizontal">Buy </a>
                            </li> -->



                            <li class="nav-item">
                                <a href="{{url('admin/lead-status/today-contacted')}}" class="nav-link" data-key="t-horizontal">Today Contact </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{url('admin/lead-status/pending')}}" class="nav-link" data-key="t-horizontal">Pending Contact</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{url('admin/lead-status/declined')}}" class="nav-link" data-key="t-horizontal">Declined Contact </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{url('admin/lead-status/materialised')}}" class="nav-link" data-key="t-horizontal">Materialised Contact </a>
                            </li>



                            <li class="nav-item">
                                <a href="{{ url('admin/show/assigned-leads');}}" class="nav-link" data-key="t-horizontal">All Contact</a>
                            </li>
                        </ul>
                    </div>
                </li>
                @if(getlogindetail('name') !='SAURAV SARAN')
                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#dealslist" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                        <i class="ri-wallet-2-fill "></i> <span data-key="t-layouts">Your Deals</span>
                    </a>
                    <div class="menu-dropdown collapse" id="dealslist">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="{{ url('admin/yourdeals/all') }}" class="nav-link" data-key="t-horizontal">All Deals
                                    @if(drmaccess()['alldeals'] > 0)
                                    <span class="badge badge-pill bg-danger">{{ drmaccess()['alldeals'] }}</span>
                                    @endif
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ url('admin/yourdeals/bid-increment') }}" class="nav-link" data-key="t-horizontal">Request For Bid Increment

                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ url('admin/yourdeals/confirmed') }}" class="nav-link" data-key="t-horizontal">Confirmed Token
                                    @if(drmaccess()['confirmeddeals'] > 0)
                                    <span class="badge badge-pill bg-danger">{{ drmaccess()['confirmeddeals'] }}</span>
                                    @endif
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ url('admin/yourdeals/pending') }}" class="nav-link" data-key="t-horizontal">Pending Token Confirmation
                                    @if(drmaccess()['pendingdeals'] > 0)
                                    <span class="badge badge-pill bg-danger">{{ drmaccess()['pendingdeals'] }}</span>
                                    @endif
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ url('admin/yourdeals/declinedtoken') }}" class="nav-link" data-key="t-horizontal">Declined Token
                                    @if(drmaccess()['declinedtokendeals'] > 0)
                                    <span class="badge badge-pill bg-danger">{{ drmaccess()['declinedtokendeals'] }}</span>
                                    @endif
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ url('admin/yourdeals/notified') }}" class="nav-link" data-key="t-horizontal">Notified Drm
                                    @if(drmaccess()['notifieddeals'] > 0)
                                    <span class="badge badge-pill bg-danger">{{ drmaccess()['notifieddeals'] }}</span>
                                    @endif
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ url('admin/yourdeals/remaining-amount') }}" class="nav-link" data-key="t-horizontal">Pending Remaining Amount Confirmation
                                    @if(drmaccess()['remainingamountdeals'] > 0)
                                    <span class="badge badge-pill bg-danger">{{ drmaccess()['remainingamountdeals'] }}</span>
                                    @endif
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ url('admin/yourdeals/declinedremaining-amount') }}" class="nav-link" data-key="t-horizontal">Declined Remaining Amount Confirmation
                                    @if(drmaccess()['declinedremainingamountdeals'] > 0)
                                    <span class="badge badge-pill bg-danger">{{ drmaccess()['declinedremainingamountdeals'] }}</span>
                                    @endif
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ url('admin/yourdeals/confirmedremaining-amount') }}" class="nav-link" data-key="t-horizontal">Confirmed Remaining Amount Confirmation
                                    @if(drmaccess()['confirmedremainingamountdeals'] > 0)
                                    <span class="badge badge-pill bg-danger">{{ drmaccess()['confirmedremainingamountdeals'] }}</span>
                                    @endif
                                </a>
                            </li>
                        </ul>
                    </div>

                </li>
                @endif()
                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#live-auctions" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                        <i class="ri-compasses-2-line"></i> <span data-key="t-layouts">Auction Details</span>
                    </a>
                    <div class=" menu-dropdown collapse" id="live-auctions">
                        <ul class="nav nav-sm flex-column">

                            <li class="nav-item ">
                                <a href="{{url('admin/live-auctions')}}" class="nav-link" data-key="t-horizontal">Live Auction</a>
                            </li>
                            <li class="nav-item ">
                                <a href="{{url('admin/liveauction/ocb')}}" class="nav-link" data-key="t-horizontal">OCB</a>
                            </li>
                            <li class="nav-item ">
                                <a href="{{url('admin/liveauction/status/1')}}" class="nav-link" data-key="t-horizontal">In Negotiation</a>
                            </li>
                            <li class="nav-item ">
                                <a href="{{url('admin/liveauction/status/2')}}" class="nav-link" data-key="t-horizontal">In Procured</a>
                            </li>
                            <li class="nav-item ">
                                <a href="{{url('admin/liveauction/status/3')}}" class="nav-link" data-key="t-horizontal">RC Transfer</a>
                            </li>

                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="#listedcars" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                        <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Web Cars</span>
                    </a>
                    <div class="collapse menu-dropdown" id="listedcars">
                        <!-- <ul class="nav nav-sm flex-column">
                            <li class="nav-item ">
                                <a href="{{ url('admin/webcars/assured-cars');}}" class="nav-link" data-key="t-horizontal">Precured Cars</a>
                            </li>
                        </ul> -->
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item ">
                                <a href="{{ url('admin/webcars/direct-from-sellers');}}" class="nav-link" data-key="t-horizontal">Direct From Seller</a>
                            </li>
                        </ul>

                    </div>
                </li>

                <!-- <li class="nav-item">
                            <a class="nav-link menu-link" href="{{url('admin/dealers/categories/assigned')}}">
                                <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">My Dealers</span>
                            </a>
                        </li> -->








                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#dealers" data-bs-toggle="collapse" role="button" aria-expanded="true" aria-controls="brands">
                        <i class="ri-compasses-2-line"></i> <span data-key="t-layouts">Dealers</span>
                    </a>
                    <div class=" menu-dropdown collapse" id="dealers">
                        <ul class="nav nav-sm flex-column">

                            <li class="nav-item ">
                                <a href="{{url('admin/dealers/categories/assigned')}}" class="nav-link  {{request()->is('admin/dealers/create') ? 'active' : '' }}" data-key="t-horizontal">My Dealers </a>
                            </li>
                            <li class="nav-item ">
                                <a href="{{url('admin/dealers/create')}}" class="nav-link  {{request()->is('admin/dealers/create') ? 'active' : '' }}" data-key="t-horizontal">Create Account</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{url('admin/dealers/categories/assigned/active')}}" class="nav-link {{request()->route()->getName() == 'dealers.index' ? 'active' : '' }}" data-key="t-horizontal">Active Dealers </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{url('admin/dealers/categories/assigned/paid')}}" class="nav-link {{ (request()->is('admin/dealers-view/paid')) ? 'active' : '' }}" data-key="t-horizontal">Paid Dealers</a>
                            </li>

                            <li class="nav-item">
                                <a href="{{url('admin/dealers/categories/assigned/pending')}}" class="nav-link {{ (request()->is('admin/dealers-view/pending')) ? 'active' : '' }}" data-key="t-horizontal">Pending Dealers</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{url('admin/dealers/categories/assigned/deactivated')}}" class="nav-link {{ (request()->is('admin/dealers/categories/assigned/deactivated')) ? 'active' : '' }}" data-key="t-horizontal">Blacklisted Dealers</a>
                            </li>
                        </ul>
                    </div>
                </li>


                @if(getlogindetail('role') =='Drm' || getlogindetail('role')=='admin' || getlogindetail('role')=='Subadmin' )


                @else


                @endif

                <!-- <li class="nav-item">
                            <a class="nav-link menu-link" href="#inspection" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Inspection</span>
                            </a>
                            <div class="collapse menu-dropdown" id="inspection">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{url('admin/lead-status/inspected')}}" class="nav-link" data-key="t-horizontal">Completed Inspection </a>
                                    </li>
                                   
                                </ul>
                            </div>
                        </li> -->







                @break

                @case('Retail Associate')
                @case('Senior Retail Associate')

                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ url('admin/dashboard');}}">
                        <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Dashboard</span>
                    </a>
                </li>




                <!-- <li class="nav-item">
                            <a class="nav-link menu-link" href="{{ url('admin/pr-requests');}}">
                                <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Pr Request</span>
                            </a>
                        </li> -->
                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#team" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                        <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Assigned Leads</span>
                    </a>
                    <div class="menu-dropdown collapse" id="team">
                        <ul class="nav nav-sm flex-column">
                            @if(getlogindetail('role') == 'Senior Retail Associate')
                            <li class="nav-item">
                                <a href="{{ url('admin/show/assigned-leads');}}" class="nav-link" data-key="t-horizontal">All Leads </a>
                            </li>
                            @endif()
                            <li class="nav-item">
                                <a href="{{url('admin/raleads/1')}}" class="nav-link" data-key="t-horizontal">Hot Leads</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{url('admin/raleads/2')}}" class="nav-link" data-key="t-horizontal">Warm Leads</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{url('admin/raleads/3')}}" class="nav-link" data-key="t-horizontal">Cold Leads </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{url('admin/raleads/4')}}" class="nav-link" data-key="t-horizontal">Cx Sold Car </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{url('admin/lead-status/today-contacted')}}" class="nav-link" data-key="t-horizontal">Today Contact </a>
                            </li>
                            {{-- <li class="nav-item">
                                        <a href="{{url('admin/lead-status/pending')}}" class="nav-link" data-key="t-horizontal">Pending Contact</a>
                </li>
                <li class="nav-item">
                    <a href="{{url('admin/lead-status/declined')}}" class="nav-link" data-key="t-horizontal">Declined Contact </a>
                </li>
                <li class="nav-item">
                    <a href="{{url('admin/lead-status/materialised')}}" class="nav-link" data-key="t-horizontal">Materialised Contact </a>
                </li> --}}
                <li class="nav-item">
                    <a href="{{url('admin/lead-status/all')}}" class="nav-link" data-key="t-horizontal">All Contact </a>
                </li>
                <!-- <li class="nav-item">
                                <a href="{{url('admin/your-leads')}}" class="nav-link" data-key="t-horizontal">Assigned  Leads </a>
                            </li> -->


                </ul>
            </div>
            </li>
            <li class="nav-item">
                <a class="nav-link menu-link" href="#legalcheckforra" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                    <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Legal Check</span>
                </a>
                <div class="menu-dropdown" id="legalcheckforra">
                    <ul class="nav nav-sm flex-column">

                        <li class="nav-item">
                            <a href="{{url('admin/legal-request/all')}}" class="nav-link" data-key="t-horizontal">Your Request</a>
                        </li>

                    </ul>
                </div>
            </li>


            <li class="nav-item">
                <a class="nav-link menu-link" href="#radeals" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                    <i class="ri-hand-coin-line"></i> <span data-key="t-layouts">Your Deals</span>
                </a>
                <div class="menu-dropdown" id="radeals">
                    <ul class="nav nav-sm flex-column">

                        <li class="nav-item">
                            <a href="{{url('admin/ra-deals/all')}}" class="nav-link" data-key="t-horizontal">Your Deals</a>
                        </li>

                    </ul>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link menu-link" href="#advertisement" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                    <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Buyers Leads</span>
                </a>
                <div class="collapse menu-dropdown" id="advertisement">
                    <ul class="nav nav-sm flex-column">
                        {{-- <li class="nav-item">
                            <a href="{{url('admin/advertisement/buy')}}" class="nav-link" data-key="t-horizontal">Buy </a>
            </li> --}}

            <li class="nav-item">
                <a href="{{url('admin/lead-status/ra_today-contacted')}}" class="nav-link" data-key="t-horizontal">Today Contact </a>
            </li>
            <li class="nav-item">
                <a href="{{url('admin/lead-status/ra_pending')}}" class="nav-link" data-key="t-horizontal">Pending Contact</a>
            </li>
            <li class="nav-item">
                <a href="{{url('admin/lead-status/ra_declined')}}" class="nav-link" data-key="t-horizontal">Declined Contact </a>
            </li>
            <li class="nav-item">
                <a href="{{url('admin/lead-status/ra_materialised')}}" class="nav-link" data-key="t-horizontal">Materialised Contact </a>
            </li>
            <li class="nav-item">
                <a href="{{url('admin/lead-status/ra_intersted')}}" class="nav-link" data-key="t-horizontal">Interested Contact </a>
            </li>

            <li class="nav-item">
                <a href="{{ url('admin/lead-status/ra_all');}}" class="nav-link" data-key="t-horizontal">All Contact</a>
            </li>
            </ul>
        </div>
        </li>

        @if(getlogindetail('role') == 'Senior Retail Associate')


        <li class="nav-item">
            <a class="nav-link menu-link" href="#inspection21" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Assigned By You </span>
            </a>
            <div class="collapse menu-dropdown" id="inspection21">
                <ul class="nav nav-sm flex-column">
                    @php
                    $allreatailers = DB::table('users')->where('role','Retail Associate')->where('is_active',1)->where('flag',0)->get();


                    @endphp
                    @if(!empty($allreatailers))
                    @foreach($allreatailers as $reatilorslistingname)
                    <li class="nav-item">
                        <a href="{{url('admin/assignedbyyou/'.$reatilorslistingname->id)}}" class="nav-link" data-key="t-horizontal">{{ucwords(strtolower($reatilorslistingname->name)) ?? ''}} </a>
                    </li>
                    @endforeach()
                    @endif()

                </ul>
            </div>
        </li>

        @endif()





        <!-- <li class="nav-item">
                            <a class="nav-link menu-link" href="#inspection" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Inspection</span>
                            </a>
                            <div class="collapse menu-dropdown" id="inspection">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{url('admin/lead-status/inspect')}}" class="nav-link" data-key="t-horizontal">Completed Inspection </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/lead-status/cjassigned')}}" class="nav-link" data-key="t-horizontal">CJ Assigned Inspection </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/lead-status/inspection')}}" class="nav-link" data-key="t-horizontal">Pending Inspection</a>
                                    </li>
                                </ul>
                            </div>
                        </li> -->
        <!-- <li class="nav-item">
                            <a class="nav-link menu-link" href="#inventory" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Unificars Inventory</span>
                            </a>
                            <div class="collapse menu-dropdown" id="inventory">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{url('admin/lead-status/inventory')}}" class="nav-link" data-key="t-horizontal">Inventory</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/lead-status/sold-cars')}}" class="nav-link" data-key="t-horizontal">Sold Cars</a>
                                    </li>

                                </ul>
                            </div>
                        </li> -->
        <!-- <li class="nav-item">
                            <a class="nav-link menu-link @yield('dashboard')" href="{{ url('admin/webenquiries');}}">
                                <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Web enquiries</span>
                            </a>
                        </li> -->


        <!-- <li class="nav-item">
                            <a class="nav-link menu-link" href="#advertisement" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Advertisement</span>
                            </a>
                            <div class="collapse menu-dropdown" id="advertisement">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{url('admin/advertisement/buy')}}" class="nav-link" data-key="t-horizontal">Buy </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{url('admin/advertisement/blogenquiries')}}" class="nav-link" data-key="t-horizontal">Blogs  Enquiry</a>
                                    </li>
                                </ul>
                            </div>
                        </li> -->

        {{-- <li class="nav-item">
                            <a class="nav-link menu-link" href="#inventory" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
                                <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Unificars Inventory</span>
                            </a>
                            <div class="collapse menu-dropdown" id="inventory">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="{{url('admin/lead-status/inventory')}}" class="nav-link" data-key="t-horizontal">Inventory</a>
        </li>
        <li class="nav-item">
            <a href="{{url('admin/lead-status/sold-cars')}}" class="nav-link" data-key="t-horizontal">Sold Cars</a>
        </li>

        </ul>
    </div>
    </li> --}}

    <!-- <li class="nav-item">
        <a class="nav-link menu-link" href="#live-auctions" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
            <i class="ri-compasses-2-line"></i> <span data-key="t-layouts">Auction Details</span>
        </a>
        <div class="collapse menu-dropdown" id="live-auctions">
            <ul class="nav nav-sm flex-column">
                <li class="nav-item ">
                    <a href="{{url('admin/live-auctions')}}" class="nav-link" data-key="t-horizontal">Live Auction</a>
                </li>
                <li class="nav-item ">
                    <a href="{{url('admin/liveauction/ocb')}}" class="nav-link" data-key="t-horizontal">OCB</a>
                </li>
                <li class="nav-item ">
                    <a href="{{url('admin/liveauction/status/1')}}" class="nav-link" data-key="t-horizontal">In Negotiation</a>
                </li>
                <li class="nav-item ">
                    <a href="{{url('admin/liveauction/status/2')}}" class="nav-link" data-key="t-horizontal">In Procured</a>
                </li>
                <li class="nav-item ">
                    <a href="{{url('admin/liveauction/status/3')}}" class="nav-link" data-key="t-horizontal">RC Transfer</a>
                </li>
            </ul>
        </div>
    </li> -->


    <!-- <li class="nav-item">
        <a class="nav-link menu-link" href="#inspection" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
            <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Inspection</span>
        </a>
        <div class="collapse menu-dropdown" id="inspection">
            <ul class="nav nav-sm flex-column">
                <li class="nav-item">
                    <a href="{{url('admin/lead-status/inspected')}}" class="nav-link" data-key="t-horizontal">Completed Inspection </a>
                </li>
                <li class="nav-item">
                    <a href="{{url('admin/lead-status/inspection')}}" class="nav-link" data-key="t-horizontal">Pending Inspection</a>
                </li>
            </ul>
        </div>
    </li> -->
    @break

    @case('Digital Maketer')
    @if(getlogindetail('role') =='Digital Maketer')



    <li class="nav-item">
        <a class="nav-link menu-link )" href="#leadsection" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
            <i class=" ri-car-washing-line"></i> <span data-key="t-layouts">Leads</span>
        </a>
        <div class="collapse menu-dropdown  {{ request()->is('admin/leads*') ? 'show' : '' }}" id="leadsection">
            <ul class="nav nav-sm flex-column">
                <li class="nav-item">
                    <a href="{{url('admin/leads')}}" class="nav-link {{ request()->is('admin/leads') ? 'active' : '' }}" data-key="t-horizontal">All Leads </a>
                </li>
                <li class="nav-item">
                    <a href="{{url('admin/leads/create')}}" class="nav-link {{ request()->is('admin/leads/create') ? 'active' : '' }}" data-key="t-horizontal">Add Lead</a>
                </li>
                <li class="nav-item">
                    <a href="{{url('admin/pdi')}}" class="nav-link {{ request()->is('admin/leads') ? 'active' : '' }}" data-key="t-horizontal">PDI </a>
                </li>

                <li class="nav-item">
                    <!-- <a href="{{url('admin/leads/status/buy')}}" class="nav-link {{ request()->is('admin/leads/status/buy') ? 'active' : '' }}" data-key="t-horizontal"> Buy Leads</a> -->


                    <a href="#buyleadssidebar" class="nav-link {{ request()->is('admin/leads/status/buy/*') ? 'active' : '' }}" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="buyleadssidebar" data-key="t-apexcharts">
                        Buy Leads
                    </a>
                    <div class="collapse menu-dropdown" id="buyleadssidebar">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="{{url('admin/leads/status/buy')}}" class="nav-link" data-key="t-line"> All
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{url('admin/leads/status/buy/web-enquiry')}}" class="nav-link  {{ request()->is('admin/leads/status/buy/web-enquiry') ? 'active' : '' }}" class="nav-link" data-key="t-area"> Web Enquiry
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{url('admin/leads/status/buy/just-dial')}}" class="nav-link  {{ request()->is('admin/leads/status/buy/just-dial') ? 'active' : '' }}" data-key="t-horizontal">Just Dial</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{url('admin/leads/status/buy/facebook')}}" class="nav-link  {{ request()->is('admin/leads/status/buy/facebook') ? 'active' : '' }}" data-key="t-horizontal">Facebook</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{url('admin/leads/status/buy/other')}}" class="nav-link  {{ request()->is('admin/leads/status/buy/other') ? 'active' : '' }}" data-key="t-horizontal">Other</a>
                            </li>



                        </ul>
                    </div>

                </li>

                <li class="nav-item">
                    <!-- <a href="{{url('admin/leads/status/buy')}}" class="nav-link {{ request()->is('admin/leads/status/buy') ? 'active' : '' }}" data-key="t-horizontal"> Buy Leads</a> -->


                    <a href="#sellleadssidebar" class="nav-link {{ request()->is('admin/leads/status/sell/*') ? 'active' : '' }}" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sellleadssidebar" data-key="t-apexcharts">
                        Sell Leads
                    </a>
                    <div class="collapse menu-dropdown" id="sellleadssidebar">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="{{url('admin/leads/status/buy')}}" class="nav-link" data-key="t-line"> All
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{url('admin/leads/status/sell/web-enquiry')}}" class="nav-link  {{ request()->is('admin/leads/status/sell/web-enquiry') ? 'active' : '' }}" class="nav-link" data-key="t-area"> Web Enquiry
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{url('admin/leads/status/sell/just-dial')}}" class="nav-link  {{ request()->is('admin/leads/status/sell/just-dial') ? 'active' : '' }}" data-key="t-horizontal">Just Dial</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{url('admin/leads/status/sell/facebook')}}" class="nav-link  {{ request()->is('admin/leads/status/sell/facebook') ? 'active' : '' }}" data-key="t-horizontal">Facebook</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{url('admin/leads/status/sell/other')}}" class="nav-link  {{ request()->is('admin/leads/status/sell/other') ? 'active' : '' }}" data-key="t-horizontal">Other</a>
                            </li>



                        </ul>
                    </div>

                </li>
                <!-- <li class="nav-item">
                                        <a href="{{url('admin/leads/status/sell')}}" class="nav-link  {{ request()->is('admin/leads/status/sell') ? 'active' : '' }}" data-key="t-horizontal">Sell Leads</a>
                                    </li> -->


            </ul>
        </div>
    </li>
    <li class="nav-item">
        <a class="nav-link menu-link @yield('dashboard')" href="{{ url('admin/blogs');}}">
            <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Blogs</span>
        </a>
    </li>
    @else
    @endif
    @break

    @case('Customer Associate')
    @if(getlogindetail('role') =='Customer Associate')
    {{-- <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ url('admin/dealerexcelenquiry');}}">
    <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Dealer Enquiry</span>
    </a>
    </li> --}}
    <li class="nav-item">
        <a class="nav-link menu-link" href="#dealslist" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
            <i class="ri-wallet-2-fill"></i> <span data-key="t-layouts">Dealer Leads</span>
        </a>
        <div class="collapse menu-dropdown" id="dealslist">
            <ul class="nav nav-sm flex-column">
                <li class="nav-item">
                    <a href="{{ url('admin/dealerexcelenquiry/all');}}" class="nav-link" data-key="t-horizontal">All Leads
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('admin/dealerexcelenquiry/interested') }}" class="nav-link" data-key="t-horizontal">Interested
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('admin/dealerexcelenquiry/not-interested') }}" class="nav-link" data-key="t-horizontal">Not Interested
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('admin/dealerexcelenquiry/hot-leads') }}" class="nav-link" data-key="t-horizontal">Hot Leads

                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('admin/dealerexcelenquiry/call-back') }}" class="nav-link" data-key="t-horizontal">Call Back

                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('admin/dealerexcelenquiry/materaialised') }}" class="nav-link" data-key="t-horizontal">Materaialised

                    </a>
                </li>

            </ul>
        </div>

    </li>

    <li class="nav-item">
        <!-- <a class="nav-link menu-link" href="#advertisement" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
            <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Buyers Leads</span>
        </a> -->
        <div class="collapse menu-dropdown" id="advertisement">
            <ul class="nav nav-sm flex-column">
                <li class="nav-item">
                    <a href="{{url('admin/advertisement/buy')}}" class="nav-link" data-key="t-horizontal">Buy </a>
                </li>

                {{-- <li class="nav-item">
                                <a href="{{url('admin/lead-status/today-contacted')}}" class="nav-link" data-key="t-horizontal">Today Contact </a>
    </li>
    <li class="nav-item">
        <a href="{{url('admin/lead-status/pending')}}" class="nav-link" data-key="t-horizontal">Pending Contact</a>
    </li>
    <li class="nav-item">
        <a href="{{url('admin/lead-status/declined')}}" class="nav-link" data-key="t-horizontal">Declined Contact </a>
    </li>
    <li class="nav-item">
        <a href="{{url('admin/lead-status/materialised')}}" class="nav-link" data-key="t-horizontal">Materialised Contact </a>
    </li> --}}
    {{--


                            <li class="nav-item">
                                <a href="{{ url('admin/show/assigned-leads');}}" class="nav-link" data-key="t-horizontal">All Contact</a>
    </li> --}}
    </ul>
    </div>
    </li>
    <li class="nav-item">
        <a class="nav-link menu-link" href="#sadvertisement" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
            <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Assigned Leads</span>
        </a>
        <div class="collapse menu-dropdown" id="sadvertisement">
            <ul class="nav nav-sm flex-column">
                <!-- <li class="nav-item">
                                <a href="{{url('admin/advertisement/buy')}}" class="nav-link" data-key="t-horizontal">Buy </a>
                            </li> -->

                <li class="nav-item">
                    <a href="{{url('admin/lead-status/fb-today-contacted')}}" class="nav-link" data-key="t-horizontal">Today Contact </a>
                </li>
                <li class="nav-item">
                    <a href="{{url('admin/lead-status/fb-intersted')}}" class="nav-link" data-key="t-horizontal">Interested Contact </a>
                </li>
                <li class="nav-item">
                    <a href="{{url('admin/lead-status/fb-pending')}}" class="nav-link" data-key="t-horizontal">Pending Contact</a>
                </li>
                <li class="nav-item">
                    <a href="{{url('admin/lead-status/fb-declined')}}" class="nav-link" data-key="t-horizontal">Declined Contact </a>
                </li>
                <li class="nav-item">
                    <a href="{{url('admin/lead-status/fb-materialised')}}" class="nav-link" data-key="t-horizontal">Materialised Contact </a>
                </li>

                <li class="nav-item">
                    <a href="{{url('admin/lead-status/fb-all')}}" class="nav-link" data-key="t-horizontal">All Contact </a>
                </li>
                {{--


                            <li class="nav-item">
                                <a href="{{ url('admin/show/assigned-leads');}}" class="nav-link" data-key="t-horizontal">All Contact</a>
    </li> --}}
    </ul>
    </div>
    </li>
    @else
    @endif
    @break

    @case('Quality Check')
    <li class="nav-item">
        <a class="nav-link menu-link" href="{{ url('admin/dashboard');}}">
            <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Dashboard</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link menu-link" href="{{ url('admin/pr-requests');}}">
            <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Pr Request</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link menu-link" href="#team" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
            <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Assigned Leads</span>
        </a>
        <div class="collapse menu-dropdown" id="team">
            <ul class="nav nav-sm flex-column">
                <li class="nav-item">
                    <a href="{{url('admin/lead-status/today-contacted')}}" class="nav-link" data-key="t-horizontal">Today Contact </a>
                </li>
                <li class="nav-item">
                    <a href="{{url('admin/lead-status/pending')}}" class="nav-link" data-key="t-horizontal">Pending Contact</a>
                </li>
                <li class="nav-item">
                    <a href="{{url('admin/lead-status/declined')}}" class="nav-link" data-key="t-horizontal">Declined Contact </a>
                </li>
                <li class="nav-item">
                    <a href="{{url('admin/lead-status/all')}}" class="nav-link" data-key="t-horizontal">Materialised Contact </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('admin/qc-leads');}}" class="nav-link" data-key="t-horizontal">All Leads </a>
                </li>
            </ul>
        </div>
    </li>
    <li class="nav-item">
        <a class="nav-link menu-link" href="#inspection" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
            <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Inspection</span>
        </a>
        <div class="collapse menu-dropdown" id="inspection">
            <ul class="nav nav-sm flex-column">
                <li class="nav-item">
                    <a href="{{url('admin/lead-status/inspect')}}" class="nav-link" data-key="t-horizontal">Completed Inspection </a>
                </li>
                <!-- <li class="nav-item">
                                        <a href="{{url('admin/lead-status/inspection')}}" class="nav-link" data-key="t-horizontal">Pending Inspection</a>
                                    </li> -->
            </ul>
        </div>
    </li>

    @break
    @case('DE')
    <li class="nav-item">
        <a class="nav-link menu-link @yield('leads')" href="{{ url('admin/leads');}}">
            <i class="ri-honour-line"></i> <span data-key="t-registration">Leads</span>
        </a>
    </li>
    @break
    @case('Price Discovery')
    <li class="nav-item">
        <a class="nav-link menu-link" href="#leads" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
            <i class="ri-layout-3-line"></i> <span data-key="t-layouts"> All Reports</span>
        </a>
        <div class="collapse menu-dropdown" id="leads">
            <ul class="nav nav-sm flex-column">
                <li class="nav-item">
                    <a href="{{ url('admin/lead-status/inspected');}}" class="nav-link" data-key="t-horizontal">All Leads</a>
                </li>



                <!-- <li class="nav-item">
                                        <a href="{{ url('admin/lead-status/today-contacted');}}" class="nav-link" data-key="t-horizontal">Today  Leads</a>
                                    </li> -->
                <!-- <li class="nav-item">
                                        <a href="{{ url('admin/lead-status/pending');}}" class="nav-link" data-key="t-horizontal">Pending Leads </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/lead-status/materialised');}}" class="nav-link" data-key="t-horizontal">Materialized Leads </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/lead-status/declined');}}" class="nav-link" data-key="t-horizontal">Declined Leads </a>
                                    </li> -->
                <!-- <li class="nav-item">
                                        <a href="{{ url('admin/leads/');}}" class="nav-link" data-key="t-horizontal">Pending Leads</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ url('admin/leads');}}" class="nav-link" data-key="t-horizontal">Assigned Leads</a>
                                    </li> -->
            </ul>
        </div>
    </li>
    <li class="nav-item">
        <a class="nav-link menu-link" href="{{url('admin/lead-status/inventory')}}">
            <i class="ri-pencil-ruler-2-line"></i> <span data-key="t-dashboards">Inventory</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link menu-link" href="#inspection" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
            <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Inspection Reports</span>
        </a>
        <div class="collapse menu-dropdown" id="inspection">
            <ul class="nav nav-sm flex-column">
                <li class="nav-item">
                    <a href="{{url('admin/lead-status/pd/today')}}" class="nav-link" data-key="t-horizontal">View Reports</a>
                </li>
                <li class="nav-item">
                    <a href="{{url('admin/live-auctions')}}" class="nav-link" data-key="t-horizontal">Live Auction</a>
                </li>
                <li class="nav-item ">
                    <a href="{{url('admin/liveauction/ocb')}}" class="nav-link" data-key="t-horizontal">OCB</a>
                </li>
                <li class="nav-item ">
                    <a href="{{url('admin/liveauction/ocbpannelstaging')}}" class="nav-link" data-key="t-horizontal">OCB Staging</a>
                </li>

            </ul>
        </div>
    </li>


    @break
    @case('Customer Executive')

    <li class="nav-item">
        <a class="nav-link menu-link @yield('leads')" href="{{ url('admin/leads');}}">
            <i class="ri-honour-line"></i> <span data-key="t-registration">Leads</span>
        </a>
    </li>

    @if(getlogindetail('name') == 'Sonia')
    <li class="nav-item">
        <a class="nav-link menu-link" href="#dealers" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
            <i class="ri-compasses-2-line"></i> <span data-key="t-layouts">Dealers Registrations</span>
        </a>
        <div class="collapse menu-dropdown" id="dealers">
            <ul class="nav nav-sm flex-column">
                <li class="nav-item ">
                    <a href="{{url('admin/dealers/create')}}" class="nav-link  {{request()->is('admin/dealers/create') ? 'active' : '' }}" data-key="t-horizontal">Create Account</a>
                </li>
                <li class="nav-item">
                    <a href="{{url('admin/dealers')}}" class="nav-link {{request()->route()->getName() == 'dealers.index' ? 'active' : '' }}" data-key="t-horizontal">All Accounts</a>
                </li>
                <li class="nav-item">
                    <a href="{{url('admin/dealers-view/paid')}}" class="nav-link {{ (request()->is('admin/dealers-view/paid')) ? 'active' : '' }}" data-key="t-horizontal">Paid Accounts </a>
                </li>
                <li class="nav-item">
                    <a href="{{url('admin/dealers-view/refund')}}" class="nav-link {{ (request()->is('admin/dealers-view/refund')) ? 'active' : '' }}" data-key="t-horizontal">Refund Accounts </a>
                </li>
                <li class="nav-item">
                    <a href="{{url('admin/dealers-view/pending')}}" class="nav-link {{ (request()->is('admin/dealers-view/pending')) ? 'active' : '' }}" data-key="t-horizontal">Pending Accounts</a>
                </li>
            </ul>
        </div>
    </li>

    @endif()
    <li class="nav-item">
        <a class="nav-link menu-link" href="#followups" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
            <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Follow ups Leads</span>
        </a>
        <div class="collapse menu-dropdown" id="followups">
            <ul class="nav nav-sm flex-column">

                <li class="nav-item">
                    <a href="{{url('admin/show/today-followups')}}" class="nav-link" data-key="t-horizontal">Today </a>
                </li>
                <li class="nav-item">
                    <a href="{{url('admin/show/future-followups')}}" class="nav-link" data-key="t-horizontal">Future </a>
                </li>


            </ul>
        </div>
    </li>
    <li class="nav-item">
        <a class="nav-link menu-link" href="#leads" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
            <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Assigned Leads</span>
        </a>
        <div class="collapse menu-dropdown" id="leads">
            <ul class="nav nav-sm flex-column">



                <li class="nav-item">
                    <a href="{{ url('admin/show/today-contacted');}}" class="nav-link" data-key="t-horizontal">Today Contacted Leads</a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('admin/show/pending');}}" class="nav-link" data-key="t-horizontal">Pending Leads </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('admin/show/interested');}}" class="nav-link" data-key="t-horizontal">Interested Leads </a>
                </li>
                <!-- <li class="nav-item">
                                        <a href="{{ url('admin/show/sell');}}" class="nav-link" data-key="t-horizontal">Sell Leads </a>
                                    </li> -->
                <li class="nav-item">
                    <a href="{{ url('admin/show/declined');}}" class="nav-link" data-key="t-horizontal">Declined Leads </a>
                </li>


            </ul>
        </div>
    </li>
    <li class="nav-item">

        <a class="nav-link menu-link @yield('leads')" href="{{ url('admin/show/assigned-leads');}}">
            <i class="ri-honour-line"></i> <span data-key="t-registration">Assigned Leads</span>
        </a>
    </li>
    <!-- <li class="nav-item">
        <a class="nav-link menu-link @yield('dashboard')" href="{{ url('admin/webenquiries');}}">
            <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Web enquiries</span>
        </a>
    </li> -->


    <li class="nav-item">
        <a class="nav-link menu-link" href="#advertisement" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
            <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Advertisement</span>
        </a>
        <div class="collapse menu-dropdown" id="advertisement">
            <ul class="nav nav-sm flex-column">
                <li class="nav-item">
                    <a href="{{url('admin/advertisement/buy')}}" class="nav-link" data-key="t-horizontal">Buy </a>
                </li>
                <!-- <li class="nav-item">
                    <a href="{{url('admin/advertisement/blogenquiries')}}" class="nav-link" data-key="t-horizontal">Blogs Enquiry</a>
                </li> -->
            </ul>
        </div>
    </li>
    @break
    @case('Procurement Associate')
    <li class="nav-item">
        <a class="nav-link menu-link @yield('dashboard')" href="{{ url('admin/dashboard');}}">
            <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Dashboard</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link menu-link" href="#leads" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
            <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Assigned Leads</span>
        </a>
        <div class="collapse menu-dropdown" id="leads">
            <ul class="nav nav-sm flex-column">



                <li class="nav-item">
                    <a href="{{ url('admin/show/today-contacted');}}" class="nav-link" data-key="t-horizontal">Today Contacted Leads</a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('admin/show/pending');}}" class="nav-link" data-key="t-horizontal">Pending Leads </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('admin/show/interested');}}" class="nav-link" data-key="t-horizontal">Interested Leads </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('admin/show/declined');}}" class="nav-link" data-key="t-horizontal">Declined Leads </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('admin/show/assigned-leads');}}" class="nav-link" data-key="t-horizontal">All Leads </a>
                </li>


            </ul>
        </div>
    </li>
    <li class="nav-item">
        <a class="nav-link menu-link" href="#inspection21" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
            <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Customers Visit</span>
        </a>
        <div class="collapse menu-dropdown" id="inspection21">
            <ul class="nav nav-sm flex-column">
                <li class="nav-item">
                    <a href="{{url('admin/customer-visits')}}" class="nav-link" data-key="t-horizontal">All Visits </a>
                </li>
                <li class="nav-item">
                    <a href="{{url('admin/customer-visits/add')}}" class="nav-link" data-key="t-horizontal">Add New Visit</a>
                </li>
            </ul>
        </div>
    </li>
    <li class="nav-item">
        <a class="nav-link menu-link" href="#inventory" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
            <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Unificars Inventory</span>
        </a>
        <div class="collapse menu-dropdown" id="inventory">
            <ul class="nav nav-sm flex-column">
                <li class="nav-item">
                    <a href="{{url('admin/lead-status/inventory')}}" class="nav-link" data-key="t-horizontal">Inventory</a>
                </li>
                <li class="nav-item">
                    <a href="{{url('admin/lead-status/sold-cars')}}" class="nav-link" data-key="t-horizontal">Sold Cars</a>
                </li>

            </ul>
        </div>
    </li>

    <li class="nav-item">
        <a class="nav-link menu-link" href="#dealers" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
            <i class="ri-compasses-2-line"></i> <span data-key="t-layouts">Dealers Registrations</span>
        </a>
        <div class="collapse menu-dropdown" id="dealers">
            <ul class="nav nav-sm flex-column">
                <li class="nav-item ">
                    <a href="{{url('admin/dealers/create')}}" class="nav-link  {{request()->is('admin/dealers/create') ? 'active' : '' }}" data-key="t-horizontal">Create Account</a>
                </li>
                <li class="nav-item">
                    <a href="{{url('admin/dealers')}}" class="nav-link {{request()->route()->getName() == 'dealers.index' ? 'active' : '' }}" data-key="t-horizontal">All Accounts</a>
                </li>
                <li class="nav-item">
                    <a href="{{url('admin/dealers-view/paid')}}" class="nav-link {{ (request()->is('admin/dealers-view/paid')) ? 'active' : '' }}" data-key="t-horizontal">Paid Accounts </a>
                </li>
                <li class="nav-item">
                    <a href="{{url('admin/dealers-view/refund')}}" class="nav-link {{ (request()->is('admin/dealers-view/refund')) ? 'active' : '' }}" data-key="t-horizontal">Refund Accounts </a>
                </li>
                <li class="nav-item">
                    <a href="{{url('admin/dealers-view/pending')}}" class="nav-link {{ (request()->is('admin/dealers-view/pending')) ? 'active' : '' }}" data-key="t-horizontal">Pending Accounts</a>
                </li>
            </ul>
        </div>
    </li>

    <li class="nav-item">
        <a class="nav-link menu-link" href="#live-auctions" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
            <i class="ri-compasses-2-line"></i> <span data-key="t-layouts">Auction Details</span>
        </a>
        <div class="collapse menu-dropdown" id="live-auctions">
            <ul class="nav nav-sm flex-column">
                <li class="nav-item ">
                    <a href="{{url('admin/live-auctions')}}" class="nav-link" data-key="t-horizontal">Live Auction</a>
                </li>
                <li class="nav-item ">
                    <a href="{{url('admin/liveauction/ocbpannelstaging')}}" class="nav-link" data-key="t-horizontal">OCB</a>
                </li>
                <li class="nav-item ">
                    <a href="{{url('admin/liveauction/ocb')}}" class="nav-link" data-key="t-horizontal">OCB Staging</a>
                </li>
                <li class="nav-item ">
                    <a href="{{url('admin/liveauction/status/1')}}" class="nav-link" data-key="t-horizontal">In Negotiation</a>
                </li>
                <li class="nav-item ">
                    <a href="{{url('admin/liveauction/status/2')}}" class="nav-link" data-key="t-horizontal">In Procured</a>
                </li>
                <li class="nav-item ">
                    <a href="{{url('admin/liveauction/status/3')}}" class="nav-link" data-key="t-horizontal">RC Transfer</a>
                </li>
            </ul>
        </div>
    </li>
    <li class="nav-item">
        <a class="nav-link menu-link" href="#inspection" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="brands">
            <i class="ri-layout-3-line"></i> <span data-key="t-layouts">Report</span>
        </a>
        <div class="collapse menu-dropdown" id="inspection">
            <ul class="nav nav-sm flex-column">
                <li class="nav-item">
                    <a href="{{url('admin/lead-status/inspected')}}" class="nav-link" data-key="t-horizontal">View </a>
                </li>
                <!-- <li class="nav-item">
                                        <a href="{{url('admin/lead-status/inspection')}}" class="nav-link" data-key="t-horizontal">Pending Inspection</a>
                                    </li> -->
            </ul>
        </div>
    </li>





    @break

    @endswitch
    {{-- <li class="nav-item">
                            <a class="nav-link menu-link @yield('dashboard')" href="{{ url('chatify');}}">
    <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Chat With Your Team</span>
    </a>
    </li> --}}
    </ul>
    </div>
    <!-- Sidebar -->
    </div>
    <div class="sidebar-background"></div>
    </div>
    <!-- Left Sidebar End -->
    <!-- Vertical Overlay-->
    <div class="vertical-overlay"></div>
    <!-- ============================================================== -->
    <!-- Start right Content here -->
    <!-- ============================================================== -->
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                @section('content')
                @show()
            </div>
            <!-- container-fluid -->
        </div>
        <!-- End Page-content -->
        <footer class="footer">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <script>
                            document.write(new Date().getFullYear())
                        </script> © {{ getwebdetail('title') ?? '' }}.
                    </div>
                    <div class="col-sm-6">
                        <div class="text-sm-end d-none d-sm-block">
                            Design & Develop by <a href="http://unificars.com/">UNIFICARS</a>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>
    <!-- end main content-->
    </div>
    <!-- END layout-wrapper -->
    <!-- END layout-wrapper -->
    <!-- JAVASCRIPT -->
    <script src="{{asset('admin/libs/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{asset('admin/libs/simplebar/simplebar.min.js')}}"></script>
    <script src="{{asset('admin/libs/node-waves/waves.min.js')}}"></script>
    <script src="{{asset('admin/libs/feather-icons/feather.min.js')}}"></script>
    <script src="{{asset('admin/js/pages/plugins/lord-icon-2.1.0.js')}}"></script>
    <script src="{{asset('admin/js/plugins.js')}}"></script>

    <script src="{{asset('admin/js/app.js')}}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.1/js/toastr.js"></script>
    <script src="{{asset('admin/js/pages/form-wizard.init.js')}}"></script>

    <script src="{{asset('admin/js/custom.js')}}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="{{ asset('admin/js/pages/datatables.init.js') }}"></script>

    <script src="{{ asset('admin/js/pages/datatables.init.js') }}"></script>
    <script type="text/javascript">
        $('.new_Btn').click(function() {
            $('#html_btn').click();
        });
        $(document).ready(function() {
            toastr.options.timeOut = 10000;
            @if(Session::has('message') && count(Session::get('message')))
            @php
            $list = ''
            @endphp
            @foreach(Session::get('message') as $list)
            toastr.success("{{$list}}");
            @endforeach()
            @endif()
            @if(Session::has('error') && count(Session::get('error')))
            @php
            $list = ''
            @endphp
            @foreach(Session::get('error') as $errors)
            toastr.error("{{$errors}}");
            @endforeach()
            @endif()
        });
        @php
        $message = ''
        @endphp
        $(document).ready(function() {
            var multipleCancelButton = new Choices('#choices-multiple-remove-button', {
                removeItemButton: true,
                maxItemCount: 10,
                searchResultLimit: 10,
                renderChoiceLimit: 10
            });
        });
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <script>
        Pusher.logToConsole = true;
        var pusher = new Pusher('73b1370b775610e04c47', {
            cluster: 'ap2'
        });

        @if(getlogindetail('role') == 'admin' || getlogindetail('role') == 'subadmin' || getlogindetail('role') == 'drm' || getlogindetail('role') == 'Drm')
        var channel = pusher.subscribe('my-channel');
        channel.bind('auctions', function(data) {
            if (data && data.bid) {

                if (data.bid.ocb == true) {
                    toastr.success(`<a href="{{url('admin/live-auction/${data.bid.auction_id}')}}">Congratulations, there is a Quick buy winner of ${data.bid.brand} containing UNC ${data.bid.unique_id}</a><br/>Final Amout ${data.bid.auction_amount}`, {
                        timeOut: 500000,
                        extendedTimeOut: 0,
                        onclick: function() {
                            window.location.href = "{{url('admin/live-auction/${data.bid.auction_id}')}}";
                        }
                    });
                } else {
                    toastr.success(`<a href="{{url('admin/live-auction/${data.bid.auction_id}')}}">Congratulations, there is a new bid on ${data.bid.brand} containing UNC ${data.bid.unique_id}</a><br/>New bid amount is ${data.bid.auction_amount}`, {
                        timeOut: 500000,
                        extendedTimeOut: 0,
                        onclick: function() {
                            window.location.href = "{{url('admin/live-auction/${data.bid.auction_id}')}}";
                        }
                    });
                }

            } else {
                console.error('Invalid data structure received:', data);
            }
        });


        @endif()

        @if(getlogindetail('role') == 'Retail Associates' || getlogindetail('role') == 'Manager')
        var channel = pusher.subscribe('my-channel');
        channel.bind('auctions', function(data) {
            if (data && data.bid) {
                if (data.bid.ocb === true) {

                    toastr.success(`<a href="{{url('admin/leads/details/${data.bid.lead_id}')}}">Congratulations, there is a Quick buy winner of ${data.bid.brand} containing UNC ${data.bid.unique_id}</a><br/>Final  amount is ${data.bid.raamount}`, {
                        timeOut: 500000,
                        extendedTimeOut: 0,
                        onclick: function() {
                            window.location.href = "{{url('admin/leads/details/${data.bid.lead_id}')}}";
                        }
                    });
                } else {
                    toastr.success(`<a href="{{url('admin/leads/details/${data.bid.lead_id}')}}">Congratulations, there is a new bid on ${data.bid.brand} containing UNC ${data.bid.unique_id}</a><br/>New bid amount is ${data.bid.raamount}`, {
                        timeOut: 500000,
                        extendedTimeOut: 0,
                        onclick: function() {
                            window.location.href = "{{url('admin/leads/details/${data.bid.lead_id}')}}";
                        }
                    });
                }

            } else {
                console.error('Invalid data structure received:', data);
            }
        });

        @endif()


        // Enable pusher logging - don't include this in production
        // Pusher.logToConsole = true;

        // var pusher = new Pusher('73b1370b775610e04c47', {
        //     cluster: 'ap2'
        // });

        // var channel = pusher.subscribe('my-channel');
        // channel.bind('auctions', function(data) {
        //     toastr.sucess(JSON.stringify(data));

        //     alert(JSON.stringify(data));
        // });
    </script>


</body>

</html>