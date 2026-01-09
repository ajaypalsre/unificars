@extends('admin.layout')



@section('leads','active')

@section('content')


<meta name="csrf-token" content="{{ csrf_token() }}" />

<script src="https://code.jquery.com/jquery-3.6.1.js" integrity="sha256-3zlB5s2uwoUzrXK3BT7AX3FyvojsraNFxCc2vC/7pNI=" crossorigin="anonymous"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-3-typeahead/4.0.2/bootstrap3-typeahead.min.js"></script>


<!-- start page title -->


<div class="row">

    <div class="col-12">

        <div class="page-title-box d-sm-flex align-items-center justify-content-between">

            <h4 class="mb-sm-0">All Leads</h4>



            <div class="page-title-right">

                <ol class="breadcrumb m-0">

                    <li class="breadcrumb-item"><a href="javascript: void(0);">All Leads</a></li>

                    <li class="breadcrumb-item active">All Leads</li>

                </ol>

            </div>



        </div>

    </div>

</div>

<!-- end page title -->



<div class="row">

    <div class="col-lg-12">

        <div class="card">

            <div class="card-header">

                <div class="row g-2">

                    <div class="col-sm-1">

                        <h5 class="card-title mb-0">Leads</h5>

                    </div>
                    @if(isset($countleads))
                    <div class="alert alert-info col-md-12">
                        <b>Total @if(isset($type)) {{$type}} @endif() Leads : @if(isset($countleads)) {{$countleads ?? 0}} @endif()</b>



                    </div>
                    @endif()
                    <div class="col-sm-6">
                        <form action="{{url('admin/getlist')}}" method="post" style="display:flex;">
                            @csrf()

                            <input type="date" value="{{$date ??''}}" name="lead_date" class="form-control">

                            <select class="form-control" name="type">
                                <option value="All" selected>All</option>
                                <option value="Buy" @if(isset($type)) @if($type=='Buy' ) {{'selected'}} @endif() @endif()>Buy</option>
                                <option value="Sell" @if(isset($type)) @if($type=='Sell' ) {{'selected'}} @endif() @endif()>Sell</option>

                            </select>
                            <div class="">
                                <input type="submit" class="btn btn-sm btn-success p-2" value="submit">
                            </div>
                        </form>
                    </div>
                    <div class="col-sm-5">
                        <div class="row">
                            <div class="col-md-2">
                                <a href="{{url('admin/leads')}}" class="btn btn-sm  btn-primary p-2">All leads</a>
                            </div>

                            <div class="col-md-5">




                                <form action="{{url('admin/leadsindex')}}" method="post" style="display:flex;">
                                    @csrf()

                                    <input class='form-control search' required placeholder="Search UNC" name="searchlead_id">








                                    <input type="submit" class="btn btn-sm btn-primary" style="
    height: 33px;
" value="Search">

                                </form>

                            </div>
                            <div class="col-md-3">



                                <div class="list-grid-nav gap-1">
                                    @if(getlogindetail('role') == 'admin' || getlogindetail('role') == 'Customer Executive')
                                    <div class="list-grid-nav gap-1">
                                        <a class="nav-link menu-link @yield('leads')" href="{{ url('admin/leads/create');}}" class="btn btn-success btn-sm"><i class="ri-add-fill me-1 align-bottom"></i> Leads</a>
                                    </div>


                                    @endif()

                                </div>
                            </div>

                        </div>


                    </div>
                </div>

                <div class="card-body">

                    <table id="examplesss" class="table table-bordered dt-responsive nowrap table-striped align-middle">

                        <thead>

                            <tr>

                                <th data-ordering="false">S.no.</th>

                                <th data-ordering="false">Lead Code</th>
                                <th data-ordering="false">Vehicle</th>
                                <th data-ordering="false">Lead Date</th>

                                <th data-ordering="false">Assign To</th>

                                <th data-ordering="false">Client Name</th>

                                <th data-ordering="false">Mobile Number</th>
                                <th data-ordering="false">Request For </th>
                                <th data-ordering="false">Status</th>


                                <th data-ordering="false">Call Now</th>
                                <th data-ordering="false">Source</th>


                                <th data-ordering="false">Action</th>
                                <th data-ordering="false">Assign</th>
                                <th data-ordering="false">Assigned to SRA Or QC or B2b Department</th>
                                <th data-ordering="false">Assigned to CE</th>
                                <th data-ordering="false">Assigned to DRM</th>
                                <th data-ordering="false">Assigned to CA</th>

                            </tr>

                        </thead>

                        <tbody>
                            @foreach($leads as $list)

                            @php
                            // Row color logic
                            if ($list->status == 'Precured' || $list->status == 'Sold') {
                            $trcolor = '#36b336';
                            $colors = 'white';
                            } else {
                            $trcolor = '';
                            $colors = '';
                            }

                            // Assigned user
                            $assignedUserName = $list->Assign->first()?->user?->name ?? '';

                            // Retail Associate
                            $ra_id = $list->Further->first()?->assigned_user ?? 0;

                            // ✅ FIXED: QC uses qc_id
                            $main_assign_id =
                            $list->QC->first()?->qc_id ??
                            $list->CJ->first()?->cj_id ??
                            $list->Assigntob2b?->user_id ??
                            0;
                            @endphp


                            <tr style="background: {{ $trcolor }}; color: {{ $colors }};">

                                {{-- S.No --}}
                                <td>{{ $loop->iteration }}</td>

                                {{-- Lead Code + Inspection --}}
                                <td>
                                    <a href="{{ url('admin/leads/details/'.$list->id) }}">
                                        {{ $list->unique_id }}
                                    </a><br>

                                    @if($list->inspectDetail)
                                    @if($list->inspectDetail->final_submission == 1)
                                    <span class="btn btn-sm btn-soft-success material-shadow-none">
                                        Inspection Completed
                                    </span>
                                    @else
                                    <span class="btn btn-sm btn-soft-warning material-shadow-none">
                                        Inspection Started
                                    </span>
                                    @endif
                                    @endif
                                </td>

                                {{-- Vehicle --}}
                                <td>{{ $list->brand ?? '' }} {{ $list->model ?? '' }}</td>

                                {{-- Lead Date --}}
                                <td>
                                    @if($list->created_at)
                                    {{ date('d M Y', strtotime($list->created_at)) }}
                                    @endif
                                </td>

                                {{-- Assigned To --}}
                                <td>{{ $assignedUserName }}</td>

                                {{-- Client --}}
                                <td>
                                    <a href="{{ url('admin/leads/details/'.$list->id) }}">
                                        {{ $list->cli_name }}
                                    </a>
                                    <a href="{{ url('admin/chats/'.$list->id) }}">
                                        <img src="{{ asset('WhatsApp_icon.png.webp') }}" style="width:45px;">
                                    </a>
                                </td>

                                {{-- Mobile --}}
                                @if(getlogindetail('role') == 'admin' || getlogindetail('role') == 'subadmin')
                                <td>{{ $list->mobile }}</td>
                                @else
                                <td>{{ maskingNumber($list->mobile) }}</td>
                                @endif

                                {{-- Request For --}}
                                <td>{{ $list->request_for }}</td>

                                {{-- Status --}}
                                <td>
                                    @if($list->status)
                                    <button class="btn btn-info btn-sm">{{ $list->status }}</button>
                                    @endif
                                </td>

                                {{-- Call Now --}}
                                <td>
                                    <button onclick="callnow('{{ $list->mobile }}','{{ $list->id }}')"
                                        class="btn btn-primary btn-sm hstackloader{{ $list->id }}">
                                        Call Now
                                    </button>
                                    <span id="error{{ $list->id }}"></span>
                                </td>

                                {{-- Source --}}
                                <td>{{ $list->source }}</td>

                                {{-- Actions --}}
                                <td>
                                    @if(getlogindetail('role') == 'admin')
                                    <div class="dropdown d-inline-block">
                                        <button class="btn btn-soft-secondary btn-sm dropdown" data-bs-toggle="dropdown">
                                            <i class="ri-more-fill"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <a href="{{ route('leads.edit',$list->id) }}" class="dropdown-item">
                                                    Edit
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#deletepopup"
                                                    onclick="deletepopup({{ $list->id }},'leads','delete')">
                                                    Delete
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                    @endif
                                </td>

                                {{-- Assign Retail Associate --}}
                                <td>
                                    <select class="form-control"
                                        onchange="changestatus22('{{ $list->id }}', this.value)">
                                        <option value="">Assign RA</option>
                                        @foreach($retailers ?? [] as $ra)
                                        <option value="{{ $ra->id }}"
                                            {{ $ra_id == $ra->id ? 'selected' : '' }}>
                                            {{ $ra->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </td>

                                {{-- Assign SRA / QC / CJ / B2B --}}
                                <td>
                                    @if($main_assign_id == 4)
                                    <span>Assign to Preeti Sukla</span>
                                    @else
                                    <select class="form-control"
                                        onchange="changestatus('{{ $list->id }}', this.value)">
                                        <option value="">Assign Lead</option>
                                        @foreach($staff ?? [] as $s)
                                        <option value="{{ $s['id'] }}"
                                            {{ $main_assign_id == $s['id'] ? 'selected' : '' }}>
                                            {{ $s['name'] }} - {{ $s['role'] }}
                                        </option>
                                        @endforeach
                                    </select>
                                    <span id="status_{{ $list->id }}"></span>
                                    @endif
                                </td>

                                {{-- Assign CE --}}
                                <td>
                                    <select class="form-control"
                                        onchange="changestatus('{{ $list->id }}', this.value)">
                                        <option value="">Assign Lead</option>
                                        @foreach($staff1 ?? [] as $ce)
                                        <option value="{{ $ce->id }}">
                                            {{ $ce->name }} - {{ $ce->role }}
                                        </option>
                                        @endforeach
                                    </select>
                                    <span id="status11_{{ $list->id }}"></span>
                                </td>

                                {{-- Assign DRM --}}
                                <td>
                                    <select class="form-control"
                                        onchange="changedrmstatus('{{ $list->id }}', this.value)">
                                        <option value="">Assign Lead</option>
                                        @foreach($drms ?? [] as $drm)
                                        <option value="{{ $drm->id }}">
                                            {{ $drm->name }} - {{ $drm->role }}
                                        </option>
                                        @endforeach
                                    </select>
                                </td>

                                {{-- Assign CA --}}
                                <td>
                                    <select class="form-control"
                                        onchange="assignto_fbca(this.value,'{{ $list->id }}')">
                                        <option value="">Assign Lead</option>
                                        @foreach($cas ?? [] as $ca)
                                        <option value="{{ $ca->id }}">
                                            {{ $ca->name }} - {{ $ca->role }}
                                        </option>
                                        @endforeach
                                    </select>
                                </td>

                            </tr>
                            @endforeach
                        </tbody>


                    </table>
                    <div class=" d-flex justify-content-end">
                        {{ $leads->links() }}

                    </div>

                </div>

            </div>

        </div>

        <!--end col-->

    </div>

    <!--end row-->


    <script>
        // $(document).ready(function() {
        //     $('select').selectize({
        //         sortField: 'text'
        //     });
        // });
        $(document).ready(function() {
            $('#examplesss').DataTable({
                "paging": false,

            });
        });

        var route = "{{url('admin/autocomplete-search/unces')}}";
        $('.search').typeahead({
            source: function(query, process) {
                return $.get(route, {
                    query: query,
                }, function(data) {
                    return process(data);
                });
            },


        });

        function assignto_fbca(assignid, listid) {
            var csrfToken = $('meta[name="csrf-token"]').attr('content');
            $.ajax({
                url: "{{ url('admin/assignto_fbca') }}",
                type: 'post',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                data: {
                    assignid: assignid,
                    listid: listid
                },
                success: function(result) {
                    if (result.code == 200) {
                        swal(result.message, ' ', 'success');
                    } else if (result.code == 401) {
                        $.each(result.message, function(prefix, val) {
                            $('#' + prefix + '_error').text(val[0]);
                        });
                        swal(result.message, ' ', 'error');
                    } else {
                        swal(result.message, ' ', 'error');
                    }
                },
            })
        }

        function changestatus22(id, value) {
            $(".hstackloader").html('<lord-icon src="https://cdn.lordicon.com/dpinvufc.json" trigger="loop" colors="primary:#4bb543,secondary:#4bb543" style="width:50px;"> </lord-icon>');

            $.ajax({
                url: "{{ url('admin/assignedFurther') }}",
                type: 'post',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    id: id,
                    flag: value
                },
                beforeSend: function() {
                    $(".hstack").css('display', 'none');
                    $(".error").text('');
                },
                success: function(result) {
                    if (result.code == 200) {
                        swal('Assigned Successfully', '', 'success');
                    } else if (result.code == 401) {
                        $.each(result.message, function(prefix, val) {
                            $('#' + prefix + '_error').text(val[0]);
                        });
                        swal(result.message, ' ', 'error');
                    } else {
                        swal(result.message, ' ', 'error');
                    }
                    // $("#status11_" + id).html(result.message);
                }
            })


        }


        function changestatus(id, value) {
            $(".hstackloader").html('<lord-icon src="https://cdn.lordicon.com/dpinvufc.json" trigger="loop" colors="primary:#4bb543,secondary:#4bb543" style="width:50px;"> </lord-icon>');

            $.ajax({
                url: "{{ url('admin/assignedsra') }}",
                type: 'post',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    id: id,
                    flag: value
                },
                beforeSend: function() {
                    $(".hstack").css('display', 'none');
                    $(".error").text('');
                },
                success: function(result) {
                    $("#status_" + id).html(result.message);
                    $("#status11_" + id).html(result.message);
                }
            })

        }

        function changedrmstatus(id, value) {
            $(".hstackloader").html('<lord-icon src="https://cdn.lordicon.com/dpinvufc.json" trigger="loop" colors="primary:#4bb543,secondary:#4bb543" style="width:50px;"> </lord-icon>');

            $.ajax({
                url: "{{ url('admin/assignetodrm') }}",
                type: 'post',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    id: id,
                    drm_id: value
                },
                beforeSend: function() {
                    $(".hstack").css('display', 'none');
                    $(".error").text('');
                },
                success: function(result) {
                    if (result.code == 200) {
                        swal(result.message, ' ', 'success');
                    } else if (result.code == 400) {
                        swal(result.message, ' ', 'error');
                    } else {
                        swal(result.message, ' ', 'error');
                    }
                }
            })

        }
    </script>


    @include('admin.deactivate')

    @endsection()