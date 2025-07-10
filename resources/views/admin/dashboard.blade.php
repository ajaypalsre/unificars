@extends('admin.layout')
@section('dashboard', 'active')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Dashboard</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboards</a></li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </div>

        </div>
    </div>
</div>


<div class="row">
    <div class="col">

        <div class="h-100">
            <div class="row mb-3 pb-1">
                <div class="col-12">
                    <div class="d-flex align-items-lg-center flex-lg-row flex-column">
                        <div class="flex-grow-1">
                            <h4 class="fs-16 mb-1">Hello , {{ getlogindetail('name') }} !</h4>
                            @if (getlogindetail('role') == 'admin' || getlogindetail('role') == 'subadmin')
                            <p class="text-muted mb-0">Here's what's happening with your business today.</p>
                            @endif
                        </div>
                        @if(getlogindetail('role')=='admin' || getlogindetail('role')=='subadmin' || getlogindetail('role')=='Price Discovery' || getlogindetail('role')=='Quality Check')
                        <div class="col-12 col-md-2">
                            <a href="{{url('admin/auctionlmultiplesectioneads/multpleauction')}}" class="btn btn-primary btn-success">Update Live Auction</a>
                        </div>
                        @endif()
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col">

                    <div class="h-100">
                        @if(getlogindetail('role') =='admin')
                        <form method="POST" enctype="multipart/form-data" action="{{ route('excel-import') }}">
                            <div class="row">
                                @csrf
                                <div class="col-md-3">
                                    <input type="file" name="import" class="form-control">
                                    <br>
                                </div>
                                <div class="col-md-6">

                                    <button type="submit" class="btn btn-primary btn-sm">
                                        Import Excel
                                    </button>
                                </div>



                            </div>
                        </form>

                        @endif()

                        <div class="row">
                            
                            @switch(getlogindetail('role'))
                            @case('admin')
                            @case('Senior Manager')
                            @case('Manager')
                            @case('subadmin')
                            @if(getlogindetail('role') =='admin' || getlogindetail('role')=='subadmin' || getlogindetail('role')=='Manager')
                            <div class="row mb-3 pb-1">
                                <div class="col-12">
                                    <div class="d-flex align-items-lg-center flex-lg-row flex-column">
                                        <div class="mt-3 mt-lg-0">
                                            <div class="row">

                                                <div class="col-md-4 ">
                                                    <a href="{{ url('admin/leads/create') }}" class="btn btn-soft-success"><i class="ri-add-circle-line align-middle me-1"></i> Add
                                                        Leads</a>

                                                </div>
                                                <div class="col-md-4">


                                                    <input type="date" onchange="fetchrecord(this.value,'')" class="form-control">

                                                </div>
                                                <div class="col-md-4">


                                                    <input type="month" onchange="fetchrecord('',this.value)" class="form-control">

                                                </div>




                                            </div>

                                        </div>
                                    </div>
                                </div>

                            </div>


                            <div id="showleadsinfo"></div>


                            <div id="hideafterajax">
                                <div class="row">

                                    <div class="col-xl-3 col-md-6">

                                        <div class="card card-animate">
                                            <div class="card-body">
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-grow-1 overflow-hidden">
                                                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">
                                                            Today Leads</p>
                                                    </div>

                                                </div>
                                                <div class="d-flex align-items-end justify-content-between mt-4">
                                                    <div>
                                                        <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value" data-target="{{ $todayleads ?? 0 }}">{{ $todayleads ?? 0 }}</span>
                                                        </h4>
                                                        <a href="{{ url('admin/leads/dashboard/today/' . date('Y-m-d')) }}" class="text-decoration-underline">View </a>
                                                    </div>
                                                    <div class="avatar-sm flex-shrink-0">
                                                        <span class="avatar-title bg-soft-success rounded fs-3">
                                                            <i class="bx bx-dollar-circle text-success"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-xl-3 col-md-6">

                                        <div class="card card-animate">
                                            <div class="card-body">
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-grow-1 overflow-hidden">
                                                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">
                                                            Today scheduled Inspection</p>
                                                    </div>
                                                    <div class="flex-shrink-0">

                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-end justify-content-between mt-4">
                                                    <div>
                                                        <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value" data-target="{{ $todayinspection ?? 0 }}">{{ $todayinspection ?? 0 }}</span>
                                                        </h4>
                                                        <a href="{{ url('admin/leads/dashboard/inspection/' . date('Y-m-d')) }}" class="text-decoration-underline">View</a>
                                                    </div>
                                                    <div class="avatar-sm flex-shrink-0">
                                                        <span class="avatar-title bg-soft-info rounded fs-3">
                                                            <i class="bx bx-shopping-bag text-info"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-xl-3 col-md-6">

                                        <div class="card card-animate">
                                            <div class="card-body">
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-grow-1 overflow-hidden">
                                                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">
                                                            Today Completed Inspection</p>
                                                    </div>
                                                    <div class="flex-shrink-0">

                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-end justify-content-between mt-4">
                                                    <div>
                                                        <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value" data-target="{{ $compltedinspection ?? 0 }}">{{ $compltedinspection ?? 0 }}</span>
                                                        </h4>
                                                        <a href="{{ url('admin/leads/dashboard/inspected/' . date('Y-m-d')) }}" class="text-decoration-underline">View</a>
                                                    </div>
                                                    <div class="avatar-sm flex-shrink-0">
                                                        <span class="avatar-title bg-soft-warning rounded fs-3">
                                                            <i class="bx bx-user-circle text-warning"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-md-6">

                                        <div class="card card-animate">
                                            <div class="card-body">
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-grow-1 overflow-hidden">
                                                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">
                                                            Pd Realeased Price</p>
                                                    </div>
                                                    <div class="flex-shrink-0">

                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-end justify-content-between mt-4">
                                                    <div>
                                                        <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value" data-target="{{ $pdrealseddate ?? 0 }}">{{ $pdrealseddate ?? 0 }}</span>
                                                        </h4>
                                                        <a href="#" class="text-decoration-underline">#</a>

                                                    </div>
                                                    <div class="avatar-sm flex-shrink-0">
                                                        <span class="avatar-title bg-soft-warning rounded fs-3">
                                                            <i class="bx bx-user-circle text-warning"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-md-6">

                                        <div class="card card-animate">
                                            <div class="card-body">
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-grow-1 overflow-hidden">
                                                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">
                                                            Buy Leads</p>
                                                    </div>
                                                    <div class="flex-shrink-0">

                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-end justify-content-between mt-4">
                                                    <div>
                                                        <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value" data-target="{{ $buyleads ?? 0 }}">{{ $buyleads ?? 0 }}</span>
                                                        </h4>
                                                        <a href="{{ url('admin/leads/dashboard/today/' . date('Y-m-d')) .'/buy' }}" class="text-decoration-underline">View</a>

                                                    </div>
                                                    <div class="avatar-sm flex-shrink-0">
                                                        <span class="avatar-title bg-soft-warning rounded fs-3">
                                                            <i class="bx bx-user-circle text-warning"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-xl-3 col-md-6">

                                        <div class="card card-animate">
                                            <div class="card-body">
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-grow-1 overflow-hidden">
                                                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">
                                                            Sell Leads</p>
                                                    </div>
                                                    <div class="flex-shrink-0">

                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-end justify-content-between mt-4">
                                                    <div>
                                                        <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value" data-target="{{ $sellleads ?? 0 }}">{{ $sellleads ?? 0 }}</span>
                                                        </h4>
                                                        <a href="{{ url('admin/leads/dashboard/today/' . date('Y-m-d')) .'/sell' }}" class="text-decoration-underline">View</a>

                                                    </div>
                                                    <div class="avatar-sm flex-shrink-0">
                                                        <span class="avatar-title bg-soft-warning rounded fs-3">
                                                            <i class="bx bx-user-circle text-warning"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-md-6">

                                        <div class="card card-animate">
                                            <div class="card-body">
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-grow-1 overflow-hidden">
                                                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">
                                                            Web Enquiry</p>
                                                    </div>
                                                    <div class="flex-shrink-0">

                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-end justify-content-between mt-4">
                                                    <div>
                                                        <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value" data-target="{{ $webenquiries ?? 0 }}">{{ $webenquiries ?? 0 }}</span>
                                                        </h4>
                                                        <a href="{{ url('admin/webenquiries') }}" class="text-decoration-underline">View</a>

                                                    </div>
                                                    <div class="avatar-sm flex-shrink-0">
                                                        <span class="avatar-title bg-soft-warning rounded fs-3">
                                                            <i class="bx bx-user-circle text-warning"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="col-xl-3 col-md-6">

                                        <div class="card card-animate">
                                            <div class="card-body">
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-grow-1 overflow-hidden">
                                                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">
                                                            Missed Calls</p>
                                                    </div>
                                                    <div class="flex-shrink-0">

                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-end justify-content-between mt-4">
                                                    <div>
                                                        <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value" data-target="{{ $missedcalls ?? 0 }}">{{ $missedcalls ?? 0 }}</span>
                                                        </h4>
                                                        <a href="{{ url('admin/missedcalls') }}" class="text-decoration-underline">View</a>

                                                    </div>
                                                    <div class="avatar-sm flex-shrink-0">
                                                        <span class="avatar-title bg-soft-warning rounded fs-3">
                                                            <i class="bx bx-user-circle text-warning"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            @endif()
                            <div class="row">
                                <div class="col-md-12 card card-animate">
                                    <canvas id="monthlyChart" width="1200" height="500"></canvas>

                                    <script>
                                        var monthlyData = @json($monthlyData);

                                        var labels = monthlyData.map(item => item.month);
                                        var data = monthlyData.map(item => item.count);

                                        var ctx = document.getElementById('monthlyChart').getContext('2d');
                                        var myChart = new Chart(ctx, {
                                            type: 'bar',
                                            data: {
                                                labels: labels,
                                                datasets: [{
                                                    label: 'Monthly Leads',
                                                    data: data,
                                                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                                                    borderColor: 'rgba(75, 192, 192, 1)',
                                                    borderWidth: 1
                                                }]
                                            },
                                            options: {
                                                scales: {
                                                    y: {
                                                        beginAtZero: true
                                                    }
                                                }
                                            }
                                        });
                                    </script>
                                </div>
                            </div>
                            <div class="row">

                                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">



                                <div class="col-md-8">
                                    <div class="">
                                        <div class="card-header mb-3">
                                            <center><b>About Users</b></center>
                                        </div>
                                        <div class="row">
                                            @if (!empty($teamsroles))
                                            @foreach ($teamsroles as $roleslist)
                                            <div class="col-lg-4 col-md-4">
                                                <div class="card">
                                                    <div class="card-body" style="height:100px;">
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar-sm flex-shrink-0">
                                                                <span class="avatar-title bg-light text-success rounded-circle fs-3">
                                                                    <i class="fa fa-user" aria-hidden="true"></i>

                                                                </span>
                                                            </div>
                                                            <div class="flex-grow-1 ms-3">

                                                                <p class="text-uppercase fw-bold fs-13 text-muted mb-1">
                                                                    {{ $roleslist->role }}
                                                                </p>
                                                                <h4 class=" mb-0"><span class="counter-value" data-target="{{ $roleslist->rolescount }}">{{ $roleslist->rolescount }}</span>
                                                                </h4>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach()
                                            @else
                                            <div class="col-lg-4 col-md-4">
                                                <div class="card">
                                                    <div class="card-body" style="height:100px;">
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar-sm flex-shrink-0">
                                                                <span class="avatar-title bg-light text-success rounded-circle fs-3">
                                                                    <i class="fa fa-user" aria-hidden="true"></i>

                                                                </span>
                                                            </div>
                                                            <div class="flex-grow-1 ms-3">

                                                                <p class="text-uppercase fw-bold fs-13 text-muted mb-1">
                                                                    No User Added Yet</p>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endif()

                                        </div>



                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-header">
                                            <center><b>About Users</b></center>
                                        </div>
                                        <div class="card-body">
                                            <?php
                                            $arr[] = "'Retail Associate'";
                                            $arr[] = "'Manager'";
                                            $arr[] = "'Users'";
                                            $arr[] = "'Car Jockey'";
                                            $arr[] = "'Data Entry'";

                                            $arr2[] = "'#4BB543'";
                                            $arr2[] = "'#F32013'";
                                            $arr2[] = "'#0000FF'";
                                            $arr2[] = "'#FFA500'";
                                            $arr2[] = "'#FFC0CB'";

                                            $arr3[] = $retail ?? '';
                                            $arr3[] = $manager ?? '';
                                            $arr3[] = $users ?? '';
                                            $arr3[] = $cj ?? '';
                                            $arr3[] = $DE ?? '';

                                            $piechartlabel = '[' . implode(', ', $arr) . ']';
                                            $piechartcolor = '[' . implode(', ', $arr2) . ']';
                                            $piechartval = '[' . implode(', ', $arr3) . ']';
                                            ?>

                                            <canvas id="myChart"></canvas>

                                            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                                            <script>
                                                var ctx = document.getElementById("myChart").getContext('2d');
                                                var myChart = new Chart(ctx, {
                                                    type: 'pie',
                                                    data: {
                                                        labels: <?= $piechartlabel ?>,
                                                        datasets: [{
                                                            backgroundColor: <?= $piechartcolor ?>,
                                                            data: <?= $piechartval ?>
                                                        }]
                                                    },
                                                });
                                            </script>

                                        </div>
                                    </div>

                                </div>
                            </div>



                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card-header">
                                    <center><b>About Leads</b></center>
                                </div>
                                <div class="card crm-widget">
                                    <div class=" overflow-hidden">
                                        <div class="card-body bg-marketplace d-flex" style="border-top: 1px solid black ;">
                                            <div class="flex-grow-1">
                                                <h4 class="fs-18 lh-base fw-bold mb-0">Today's target market <span class="text-success">experts.</span> </h4>
                                                <p class="mb-0 mt-2 pt-1 text-muted">The world's first and largest
                                                    digital marketplace.</p>
                                                <div class="d-flex gap-3 mt-4">
                                                    <a href="{{ url('admin/leads') }}" class="btn btn-primary btn-sm">View Leads </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="row row-cols-xxl-5 row-cols-md-3 row-cols-1 g-0">
                                            <div class="col">
                                                <div class="py-4 px-3">
                                                    <h5 class="text-muted text-uppercase fs-13">Total </h5>
                                                    <a href="{{ url('admin/admin-lead-status/all') }}">
                                                        <div class="d-flex align-items-center">

                                                            <div class="flex-grow-1 ms-3">

                                                                <h2 class="mb-0"><span class="counter-value" data-target="{{ $leads }}">{{ $leads }}</span>
                                                                </h2>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="mt-3 mt-md-0 py-4 px-3">
                                                    <a href="{{ url('admin/admin-lead-status/inspection') }}">
                                                        <h5 class="text-muted text-uppercase fs-13">Inspection </h5>
                                                        <div class="d-flex align-items-center">

                                                            <div class="flex-grow-1 ms-3">
                                                                <h2 class="mb-0"><span class="counter-value" data-target="{{ $inspectionleads }}">{{ $inspectionleads }}</span>
                                                                </h2>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="mt-3 mt-md-0 py-4 px-3">
                                                    <a href="{{ url('admin/admin-lead-status/inspected') }}">
                                                        <h5 class="text-muted text-uppercase fs-13">Inspected </i></h5>
                                                        <div class="d-flex align-items-center">

                                                            <div class="flex-grow-1 ms-3">
                                                                <h2 class="mb-0"><span class="counter-value" data-target="{{ $inspectedleads }}">{{ $inspectedleads }}</span>
                                                                </h2>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="mt-3 mt-lg-0 py-4 px-3">
                                                    <a href="{{ url('admin/admin-lead-status/declined') }}">
                                                        <h5 class="text-muted text-uppercase fs-13">Declined </h5>
                                                        <div class="d-flex align-items-center">

                                                            <div class="flex-grow-1 ms-3">
                                                                <h2 class="mb-0"><span class="counter-value" data-target="{{ $declinedLeads }}">{{ $declinedLeads }}</span>
                                                                </h2>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="mt-3 mt-lg-0 py-4 px-3">
                                                    <a href="{{ url('admin/admin-lead-status/not-action') }}">
                                                        <h5 class="text-muted text-uppercase fs-13">Not Action </h5>
                                                        <div class="d-flex align-items-center">

                                                            <div class="flex-grow-1 ms-3">
                                                                <h2 class="mb-0"><span class="counter-value" data-target="{{ $notAction }}">{{ $notAction }}</span>
                                                                </h2>

                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>


                            </div>
                            <div class="col-md-6">

                                <div class="card pb-3">
                                    <div class="card-header">
                                        <center><b>About Leads</b></center>
                                    </div>
                                    <div class="row">

                                        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
                                        <canvas id="leadschart" style="width:100%;max-width:600px"></canvas>

                                        <script>
                                            var xValues = ["Total Leads", "Inspection Leads", "Inspected Leads", "Declined Leads", "Not Action"];
                                            var yValues = ["{{ $leads }}", "{{ $inspectionleads }}", "{{ $inspectedleads }}", "{{ $declinedLeads }}",
                                                "{{ $notAction }}"
                                            ];
                                            var barColors = [
                                                "#b91d47",
                                                "#00aba9",
                                                "#2b5797",
                                                "#e8c3b9",
                                                "#1e7145"
                                            ];

                                            new Chart("leadschart", {
                                                type: "doughnut",
                                                data: {
                                                    labels: xValues,
                                                    datasets: [{
                                                        backgroundColor: barColors,
                                                        data: yValues
                                                    }]
                                                },
                                                options: {
                                                    title: {
                                                        display: true,
                                                        text: ""
                                                    }
                                                }
                                            });
                                        </script>

                                    </div>


                                </div>



                            </div>

                        </div>

                    </div>



                </div>
                @break

                @case('inspector')
                <div class="col-xl-3 col-md-6">

                    <div class="card card-animate">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1 overflow-hidden">
                                    <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Assinged Dealer
                                    </p>
                                </div>

                            </div>
                            <div class="d-flex align-items-end justify-content-between mt-4">
                                <div>
                                    <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value" data-target="{{ particularCount('assign_dealers', 'inspection_id', getlogindetail('id')) }}">{{ particularCount('assign_dealers', 'inspection_id', getlogindetail('id')) }}</span>
                                    </h4>
                                    <a href="{{ url('assigndealer/assign') }}" class="text-decoration-underline">View
                                    </a>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                @break

                @case('Accounts')
                <div class="col-xl-12">
                    <div class="d-flex flex-column h-100">
                        <div class="row">
                            <div class="col-xl-3 col-md-3">
                                <div class="card card-animate overflow-hidden">
                                    <div class="position-absolute start-0" style="z-index: 0;">
                                        <svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 120" width="200" height="120">
                                            <style>
                                                .s0 {
                                                    opacity: .05;
                                                    fill: var(--vz-success)
                                                }
                                            </style>
                                            <path id="Shape 8" class="s0" d="m189.5-25.8c0 0 20.1 46.2-26.7 71.4 0 0-60 15.4-62.3 65.3-2.2 49.8-50.6 59.3-57.8 61.5-7.2 2.3-60.8 0-60.8 0l-11.9-199.4z"></path>
                                        </svg>
                                    </div>
                                    <div class="card-body" style="z-index:1 ;">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1 overflow-hidden">
                                                <p class="text-uppercase fw-medium text-muted text-truncate mb-3"> Total Deals</p>
                                                <h4 class="fs-22 fw-semibold ff-secondary mb-0"><span class="counter-value" data-target="{{$alldeals ?? 0}}">{{$alldeals ?? 0}}</span></h4>
                                            </div>

                                        </div>
                                    </div><!-- end card body -->
                                </div><!-- end card -->
                            </div><!--end col-->
                            <div class="col-xl-3 col-md-3">
                                <!-- card -->
                                <div class="card card-animate overflow-hidden">
                                    <div class="position-absolute start-0" style="z-index: 0;">
                                        <svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 120" width="200" height="120">
                                            <style>
                                                .s0 {
                                                    opacity: .05;
                                                    fill: var(--vz-success)
                                                }
                                            </style>
                                            <path id="Shape 8" class="s0" d="m189.5-25.8c0 0 20.1 46.2-26.7 71.4 0 0-60 15.4-62.3 65.3-2.2 49.8-50.6 59.3-57.8 61.5-7.2 2.3-60.8 0-60.8 0l-11.9-199.4z"></path>
                                        </svg>
                                    </div>
                                    <div class="card-body" style="z-index:1 ;">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1 overflow-hidden">
                                                <p class="text-uppercase fw-medium text-muted text-truncate mb-3"> Pending Token Confirmation</p>
                                                <h4 class="fs-22 fw-semibold ff-secondary mb-0"><span class="counter-value" data-target="{{$pendingdeals ?? 0}}">{{$pendingdeals ?? 0}}</span></h4>
                                            </div>

                                        </div>
                                    </div><!-- end card body -->
                                </div><!-- end card -->
                            </div><!-- end col -->
                            <div class="col-xl-3 col-md-3">
                                <!-- card -->
                                <div class="card card-animate overflow-hidden">
                                    <div class="position-absolute start-0" style="z-index: 0;">
                                        <svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 120" width="200" height="120">
                                            <style>
                                                .s0 {
                                                    opacity: .05;
                                                    fill: var(--vz-success)
                                                }
                                            </style>
                                            <path id="Shape 8" class="s0" d="m189.5-25.8c0 0 20.1 46.2-26.7 71.4 0 0-60 15.4-62.3 65.3-2.2 49.8-50.6 59.3-57.8 61.5-7.2 2.3-60.8 0-60.8 0l-11.9-199.4z"></path>
                                        </svg>
                                    </div>
                                    <div class="card-body" style="z-index:1 ;">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1 overflow-hidden">
                                                <p class="text-uppercase fw-medium text-muted text-truncate mb-3">Confirmed Token </p>
                                                <h4 class="fs-22 fw-semibold ff-secondary mb-0"><span class="counter-value" data-target="{{$confirmed ?? 0}}">{{$confirmed ?? 0}}</span></h4>
                                            </div>

                                        </div>
                                    </div><!-- end card body -->
                                </div><!-- end card -->
                            </div><!-- end col -->
                            <div class="col-xl-3 col-md-3">
                                <!-- card -->
                                <div class="card card-animate overflow-hidden">
                                    <div class="position-absolute start-0" style="z-index: 0;">
                                        <svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 120" width="200" height="120">
                                            <style>
                                                .s0 {
                                                    opacity: .05;
                                                    fill: var(--vz-success)
                                                }
                                            </style>
                                            <path id="Shape 8" class="s0" d="m189.5-25.8c0 0 20.1 46.2-26.7 71.4 0 0-60 15.4-62.3 65.3-2.2 49.8-50.6 59.3-57.8 61.5-7.2 2.3-60.8 0-60.8 0l-11.9-199.4z"></path>
                                        </svg>
                                    </div>
                                    <div class="card-body" style="z-index:1 ;">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1 overflow-hidden">
                                                <p class="text-uppercase fw-medium text-muted text-truncate mb-3">Declined Token </p>
                                                <h4 class="fs-22 fw-semibold ff-secondary mb-0"><span class="counter-value" data-target="{{$declinedtoken ?? 0}}">{{$declinedtoken ?? 0}}</span></h4>
                                            </div>

                                        </div>
                                    </div><!-- end card body -->
                                </div><!-- end card -->
                            </div><!-- end col -->

                            <div class="col-xl-3 col-md-3">
                                <!-- card -->
                                <div class="card card-animate overflow-hidden">
                                    <div class="position-absolute start-0" style="z-index: 0;">
                                        <svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 120" width="200" height="120">
                                            <style>
                                                .s0 {
                                                    opacity: .05;
                                                    fill: var(--vz-success)
                                                }
                                            </style>
                                            <path id="Shape 8" class="s0" d="m189.5-25.8c0 0 20.1 46.2-26.7 71.4 0 0-60 15.4-62.3 65.3-2.2 49.8-50.6 59.3-57.8 61.5-7.2 2.3-60.8 0-60.8 0l-11.9-199.4z"></path>
                                        </svg>
                                    </div>
                                    <div class="card-body" style="z-index:1 ;">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1 overflow-hidden">
                                                <p class="text-uppercase fw-medium text-muted text-truncate mb-3">Notified Drm </p>
                                                <h4 class="fs-22 fw-semibold ff-secondary mb-0"><span class="counter-value" data-target="{{$notified ?? 0}}">{{$notified ?? 0}}</span></h4>
                                            </div>

                                        </div>
                                    </div><!-- end card body -->
                                </div><!-- end card -->
                            </div><!-- end col -->


                            <div class="col-xl-3 col-md-3">
                                <!-- card -->
                                <div class="card card-animate overflow-hidden">
                                    <div class="position-absolute start-0" style="z-index: 0;">
                                        <svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 120" width="200" height="120">
                                            <style>
                                                .s0 {
                                                    opacity: .05;
                                                    fill: var(--vz-success)
                                                }
                                            </style>
                                            <path id="Shape 8" class="s0" d="m189.5-25.8c0 0 20.1 46.2-26.7 71.4 0 0-60 15.4-62.3 65.3-2.2 49.8-50.6 59.3-57.8 61.5-7.2 2.3-60.8 0-60.8 0l-11.9-199.4z"></path>
                                        </svg>
                                    </div>
                                    <div class="card-body" style="z-index:1 ;">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1 overflow-hidden">
                                                <p class="text-uppercase fw-medium text-muted text-truncate mb-3">Pending Remaining Amount Confirmation </p>
                                                <h4 class="fs-22 fw-semibold ff-secondary mb-0"><span class="counter-value" data-target="{{$remaingdeals ?? 0}}">{{$remaingdeals ?? 0}}</span></h4>
                                            </div>

                                        </div>
                                    </div><!-- end card body -->
                                </div><!-- end card -->
                            </div><!-- end col -->


                            <div class="col-xl-3 col-md-3">
                                <!-- card -->
                                <div class="card card-animate overflow-hidden">
                                    <div class="position-absolute start-0" style="z-index: 0;">
                                        <svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 120" width="200" height="120">
                                            <style>
                                                .s0 {
                                                    opacity: .05;
                                                    fill: var(--vz-success)
                                                }
                                            </style>
                                            <path id="Shape 8" class="s0" d="m189.5-25.8c0 0 20.1 46.2-26.7 71.4 0 0-60 15.4-62.3 65.3-2.2 49.8-50.6 59.3-57.8 61.5-7.2 2.3-60.8 0-60.8 0l-11.9-199.4z"></path>
                                        </svg>
                                    </div>
                                    <div class="card-body" style="z-index:1 ;">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1 overflow-hidden">
                                                <p class="text-uppercase fw-medium text-muted text-truncate mb-3">Declined Remaining Amount Confirmation </p>
                                                <h4 class="fs-22 fw-semibold ff-secondary mb-0"><span class="counter-value" data-target="{{$declinedreaminigaccount ?? 0}}">{{$declinedreaminigaccount ?? 0}}</span></h4>
                                            </div>

                                        </div>
                                    </div><!-- end card body -->
                                </div><!-- end card -->
                            </div><!-- end col -->
                            <div class="col-xl-3 col-md-3">
                                <!-- card -->
                                <div class="card card-animate overflow-hidden">
                                    <div class="position-absolute start-0" style="z-index: 0;">
                                        <svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 120" width="200" height="120">
                                            <style>
                                                .s0 {
                                                    opacity: .05;
                                                    fill: var(--vz-success)
                                                }
                                            </style>
                                            <path id="Shape 8" class="s0" d="m189.5-25.8c0 0 20.1 46.2-26.7 71.4 0 0-60 15.4-62.3 65.3-2.2 49.8-50.6 59.3-57.8 61.5-7.2 2.3-60.8 0-60.8 0l-11.9-199.4z"></path>
                                        </svg>
                                    </div>
                                    <div class="card-body" style="z-index:1 ;">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1 overflow-hidden">
                                                <p class="text-uppercase fw-medium text-muted text-truncate mb-3">Confirmed Remaining Amount Confirmation </p>
                                                <h4 class="fs-22 fw-semibold ff-secondary mb-0"><span class="counter-value" data-target="{{$confirmedremaining ?? 0}}">{{$confirmedremaining ?? 0}}</span></h4>
                                            </div>

                                        </div>
                                    </div><!-- end card body -->
                                </div><!-- end card -->
                            </div><!-- end col -->

                        </div><!--end row-->
                    </div>




                </div>

                <h3 class="text-center uppercase"><b>CUSTOMER DEALS</b></h3>
                <hr>


                <div class="col-xl-12">
                    <div class="d-flex flex-column h-100">
                        <div class="row">
                            <div class="col-xl-3 col-md-3">
                                <div class="card card-animate overflow-hidden">
                                    <div class="position-absolute start-0" style="z-index: 0;">
                                        <svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 120" width="200" height="120">
                                            <style>
                                                .s0 {
                                                    opacity: .05;
                                                    fill: var(--vz-success)
                                                }
                                            </style>
                                            <path id="Shape 8" class="s0" d="m189.5-25.8c0 0 20.1 46.2-26.7 71.4 0 0-60 15.4-62.3 65.3-2.2 49.8-50.6 59.3-57.8 61.5-7.2 2.3-60.8 0-60.8 0l-11.9-199.4z"></path>
                                        </svg>
                                    </div>
                                    <div class="card-body" style="z-index:1 ;">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1 overflow-hidden">
                                                <p class="text-uppercase fw-medium text-muted text-truncate mb-3"> Total Deals</p>
                                                <h4 class="fs-22 fw-semibold ff-secondary mb-0"><span class="counter-value" data-target="{{$allcustomerdeals ?? 0}}">{{$allcustomerdeals ?? 0}}</span></h4>
                                            </div>

                                        </div>
                                    </div><!-- end card body -->
                                </div><!-- end card -->
                            </div><!--end col-->
                            <div class="col-xl-3 col-md-3">
                                <!-- card -->
                                <div class="card card-animate overflow-hidden">
                                    <div class="position-absolute start-0" style="z-index: 0;">
                                        <svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 120" width="200" height="120">
                                            <style>
                                                .s0 {
                                                    opacity: .05;
                                                    fill: var(--vz-success)
                                                }
                                            </style>
                                            <path id="Shape 8" class="s0" d="m189.5-25.8c0 0 20.1 46.2-26.7 71.4 0 0-60 15.4-62.3 65.3-2.2 49.8-50.6 59.3-57.8 61.5-7.2 2.3-60.8 0-60.8 0l-11.9-199.4z"></path>
                                        </svg>
                                    </div>
                                    <div class="card-body" style="z-index:1 ;">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1 overflow-hidden">
                                                <p class="text-uppercase fw-medium text-muted text-truncate mb-3">Client Token Realease Request</p>
                                                <h4 class="fs-22 fw-semibold ff-secondary mb-0"><span class="counter-value" data-target="{{$client_token ?? 0}}">{{$releasedtokenrequest ?? 0}}</span></h4>
                                            </div>
                                        </div>
                                    </div><!-- end card body -->
                                </div><!-- end card -->
                            </div><!-- end col -->
                            <div class="col-xl-3 col-md-3">
                                <!-- card -->
                                <div class="card card-animate overflow-hidden">
                                    <div class="position-absolute start-0" style="z-index: 0;">
                                        <svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 120" width="200" height="120">
                                            <style>
                                                .s0 {
                                                    opacity: .05;
                                                    fill: var(--vz-success)
                                                }
                                            </style>
                                            <path id="Shape 8" class="s0" d="m189.5-25.8c0 0 20.1 46.2-26.7 71.4 0 0-60 15.4-62.3 65.3-2.2 49.8-50.6 59.3-57.8 61.5-7.2 2.3-60.8 0-60.8 0l-11.9-199.4z"></path>
                                        </svg>
                                    </div>
                                    <div class="card-body" style="z-index:1 ;">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1 overflow-hidden">
                                                <p class="text-uppercase fw-medium text-muted text-truncate mb-3">Released Client Token </p>
                                                <h4 class="fs-22 fw-semibold ff-secondary mb-0"><span class="counter-value" data-target="{{$releasedtoken ?? 0}}">{{$releasedtoken ?? 0}}</span></h4>
                                            </div>

                                        </div>
                                    </div><!-- end card body -->
                                </div><!-- end card -->
                            </div><!-- end col -->
                            <div class="col-xl-3 col-md-3">
                                <!-- card -->
                                <div class="card card-animate overflow-hidden">
                                    <div class="position-absolute start-0" style="z-index: 0;">
                                        <svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 120" width="200" height="120">
                                            <style>
                                                .s0 {
                                                    opacity: .05;
                                                    fill: var(--vz-success)
                                                }
                                            </style>
                                            <path id="Shape 8" class="s0" d="m189.5-25.8c0 0 20.1 46.2-26.7 71.4 0 0-60 15.4-62.3 65.3-2.2 49.8-50.6 59.3-57.8 61.5-7.2 2.3-60.8 0-60.8 0l-11.9-199.4z"></path>
                                        </svg>
                                    </div>
                                    <div class="card-body" style="z-index:1 ;">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1 overflow-hidden">
                                                <p class="text-uppercase fw-medium text-muted text-truncate mb-3">Release Remining Client Payment Request </p>
                                                <h4 class="fs-22 fw-semibold ff-secondary mb-0"><span class="counter-value" data-target="{{$requestforremainingamounclients ?? 0}}">{{$requestforremainingamounclients ?? 0}}</span></h4>
                                            </div>

                                        </div>
                                    </div><!-- end card body -->
                                </div><!-- end card -->
                            </div><!-- end col -->


                            <div class="col-xl-3 col-md-3">
                                <!-- card -->
                                <div class="card card-animate overflow-hidden">
                                    <div class="position-absolute start-0" style="z-index: 0;">
                                        <svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 120" width="200" height="120">
                                            <style>
                                                .s0 {
                                                    opacity: .05;
                                                    fill: var(--vz-success)
                                                }
                                            </style>
                                            <path id="Shape 8" class="s0" d="m189.5-25.8c0 0 20.1 46.2-26.7 71.4 0 0-60 15.4-62.3 65.3-2.2 49.8-50.6 59.3-57.8 61.5-7.2 2.3-60.8 0-60.8 0l-11.9-199.4z"></path>
                                        </svg>
                                    </div>
                                    <div class="card-body" style="z-index:1 ;">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1 overflow-hidden">
                                                <p class="text-uppercase fw-medium text-muted text-truncate mb-3">Confirmed Remaining Amount Confirmation </p>
                                                <h4 class="fs-22 fw-semibold ff-secondary mb-0"><span class="counter-value" data-target="{{$releasedclientpayment ?? 0}}">{{$releasedclientpayment ?? 0}}</span></h4>
                                            </div>

                                        </div>
                                    </div><!-- end card body -->
                                </div><!-- end card -->
                            </div><!-- end col -->

                        </div><!--end row-->
                    </div>




                </div>
                @break;
                @case('Customer Executive')
                @case('Drm')


                <div class="col-xl-3 col-md-6">

                                        <div class="card card-animate">
                                            <div class="card-body">
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-grow-1 overflow-hidden">
                                                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">
                                                            Missed Calls</p>
                                                    </div>
                                                    <div class="flex-shrink-0">

                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-end justify-content-between mt-4">
                                                    <div>
                                                        <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value" data-target="{{ $missedcalls ?? 0 }}">{{ $missedcalls ?? 0 }}</span>
                                                        </h4>
                                                        <a href="{{ url('admin/missedcalls') }}" class="text-decoration-underline">View</a>

                                                    </div>
                                                    <div class="avatar-sm flex-shrink-0">
                                                        <span class="avatar-title bg-soft-warning rounded fs-3">
                                                            <i class="bx bx-user-circle text-warning"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                

                @break;

                @case('Digital Maketer')

                        <form method="POST" enctype="multipart/form-data" action="{{ route('excel-import') }}">
                            <div class="row">
                                @csrf
                                <div class="col-md-3">
                                    <input type="file" name="import" class="form-control">
                                    <br>
                                </div>
                                <div class="col-md-6">

                                    <button type="submit" class="btn btn-primary btn-sm">
                                        Import Excel
                                    </button>
                                </div>



                            </div>
                        </form>


                @endswitch()
            </div>



        </div>

    </div>

</div>
</div>

<script>
    function fetchrecord(value, month) {
        $.ajax({
            url: "{{ url('admin/fectchedleadsrecords') }}",
            type: 'post',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                datevalue: value,
                month: month,

            },
            success: function(result) {
                $('#showleadsinfo').html(result);
                $('#hideafterajax').html('');


            },
        })

    }
</script>
<!-- <script>
        function fetchrecord(value) {
            $.ajax({
                url: "{{ url('admin/fectchedleadsrecords') }}",
                type: 'post',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    datevalue: value
                },
                success: function(result) {
                    $('#showleadsinfo').html(result);
                    $('#hideafterajax').html('');


                },
            })

        }
    </script> -->


@endsection()