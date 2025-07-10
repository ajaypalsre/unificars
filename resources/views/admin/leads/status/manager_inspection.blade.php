@extends('admin.layout')
@section('leads','active')
@section('content')
<script src="https://code.jquery.com/jquery-3.6.1.js" integrity="sha256-3zlB5s2uwoUzrXK3BT7AX3FyvojsraNFxCc2vC/7pNI=" crossorigin="anonymous"></script>
<meta name="csrf-token" content="{{ csrf_token() }}" />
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
                    <div class="col-sm-4">
                        <h5 class="card-title mb-0">Leads</h5>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <label>From </label>
                            <input type="date" name="from" id="from_date" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label>To </label>
                            <input type="date" name="to" id="to_date" class="form-control">
                        </div>
                        <div class="col-md-3 mt-3 ">
                            <button type="button" onclick="gettofrominspections()" class="btn btn-success btn-sm">Search</button>
                        </div>
                    </div>



                    <div class="col-sm-auto ms-auto">

                        <input type="search"  id="form1" placeholder="search reports" class="form-control" />
                        <button class="btn btn-primary btn-sm mt-2" id="appplying" onclick="showresult()">Search</button>

                    </div>
                </div>
            </div>
            <div class="card-body" id="recordsTable">
                <table id="inspectedtable" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                    <thead>
                        <tr>

                            <th data-ordering="false">S.no.</th>
                            <th data-ordering="false">Inspected BY </th>
                            <th data-ordering="false"> Cj History </th>
                            @if(getlogindetail('role')=='admin' || getlogindetail('role')=='Senior Manager' || getlogindetail('role')=='Manager' )

                            <th data-ordering="false">Assign To </th>
                            @endif()
                            <th data-ordering="false"> Vehicle Name </th>

                            <th data-ordering="false">Lead Code</th>
                            <th data-ordering="false">Client Name</th>
                            <th data-ordering="false">Mobile Number</th>
                            @if(getlogindetail('role')=='Manager' || getlogindetail('role')=='admin' )
                            <th data-ordering="false">Source</th>
                            @endif()
                            <th data-ordering="false">QC Approvel </th>
                            <th data-ordering="false">PD price relased (UC) </th>

                            <th data-ordering="false">Send to your website</th>
                            <th data-ordering="false">Request For </th>
                            <th data-ordering="false">Status</th>
                            <th data-ordering="false">Created at</th>
                            <th data-ordering="false">Call Now</th>
                            @if(getlogindetail('role') == 'Manager' || getlogindetail('role') == 'admin' || getlogindetail('role') == 'subadmin')
                            <th data-ordering="false">Edit</th>
                            @endif

                            @if(getlogindetail('role')=='Retail Associate' || getlogindetail('role')=='Quality Check' || getlogindetail('role')=='admin' || getlogindetail('role')=='Manager')
                            <th data-ordering="false">Verify Vahaan</th>
                            @endif()
                        </tr>
                    </thead>
                    <tbody>
                        @if(!empty($leads))
                        @foreach($leads as $list)
                        @php
                        $inspected = DB::table('inspect_details')->where('lead_id',$list->id)->first();
                        $pducpriceshow = DB::table('vahaan_details')->where('lead_id',$list->id)->select('id','pd_tcp')->first();

                        @endphp






                        @if($list->status =='Precured' ||$list->status =='Sold' )

                        @php

                        $trcolor = '#45cb85';
                        $colors ='white';

                        @endphp



                        @else
                        @php
                        $trcolor = '';
                        $colors ='';

                        @endphp

                        @endif()
                        <tr style="background: {{$trcolor}} ; color : {{$colors}};">
                            <td>{{$loop->index+1}}</td>
                            <td>
                                {{ $list->name ?? ''}} <br>


                                @if(!empty($inspected))
                                <span class="badge badge-soft-dark p-2">Inspected <br><br>

                                    {{ $inspected->created_at ?? '' }}

                                    <!-- {{$inspected->created_at ?? ''}} -->


                                </span>&nbsp;&nbsp;
                                <a href="{{url('admin/inspections/report/'.$list->id)}}" class=" btn btn-info btn-sm">View Report</a>
                                <a href="{{url('admin/downloadPDF/inspection-report/'.$list->id)}}" class="ri-arrow-down-circle-line text-sucess fs-18 float-end align-middle"></a>
                                @if(getlogindetail('role')=='admin' || getlogindetail('role')=='subadmin')
                                <p>{{$inspected->registration_number ?? ''}}</p>
                                @else
                                <p>@if(!empty($inspected)){{ substr($inspected->registration_number,0,-4) ?? ''}}@endif</p>
                                @endif

                                @endif()
                            </td>
                            <td><a href="{{url('admin/cjhistory/'.$list->id)}}" data-bs-toggle="modal" data-bs-target="#cjhistory" class="btn btn-sm primary" onclick="cjhistory('{{ $list->id }}', 'current_login_addresses')">View</a></td>
                            @if(getlogindetail('role')=='admin' || getlogindetail('role')=='Senior Manager' || getlogindetail('role')=='Manager' )
                            <td>

                                @php
                                $reatailers = DB::table('users')->where('role','Retail Associate')->where('is_active',1)->where('flag',0)->get();

                                $assignedd =DB::table('further_assigneds')->where('lead_id',$list->id ?? 0)->get();



                                @endphp
                                @if( count($assignedd) > 0 )
                                @php $lead_id =$assignedd[0]->assigned_user; @endphp

                                @else


                                @php $lead_id = 0;@endphp
                                @endif()



                                <select class="form-control" onchange="changestatus('{{ $list->id }}', this.value)">
                                    <option value="">Assign RA
                                    </option>
                                    @if(!empty( $reatailers))
                                    @foreach ($reatailers as $reatailerslist)
                                    <option value="{{ $reatailerslist->id }}" {{ ($lead_id ==$reatailerslist->id) ? 'selected' : '';}}>{{ $reatailerslist->name ?? '' }}</option>

                                    @endforeach


                                    @endif()
                                </select>

                                <span id="status11_{{$list->id}}"></span>


                            </td>

                            @endif()

                            <td>{{$list->brand ?? ''}}</td>
                            <td><a href="{{url('admin/leads/details/'.$list->id)}}">{{$list->unique_id}}</a></td>
                            <td><a href="{{url('admin/leads/details/'.$list->id)}}">{{$list->cli_name}}</a></td>
                            @if(getlogindetail('role')=='admin' || getlogindetail('role')=='subadmin')

                            <td>@if(!empty($list->mobile)) {{$list->mobile ?? ''}} @endif</td>
                            @else()
                            <td>@if(!empty($list->mobile)) {{maskingNumber($list->mobile) ?? ''}} @endif</td>

                            @endif()
                            @if(getlogindetail('role')=='Manager' || getlogindetail('role')=='admin' )

                            <td>{{$list->source}}</td>
                            @endif()
                            <td>

                                @if(!empty($inspected))
                                @if( $inspected->accept_or_reject == 2 )
                                @php
                                $msg = 'Qc Rejected';
                                $color = "danger";

                                @endphp
                                @elseif($inspected->accept_or_reject == 1)
                                @php

                                $msg = 'Approved';
                                $color = "success";

                                @endphp


                                @else()
                                @php

                                $msg = 'Pending';
                                $color = "info";

                                @endphp

                                @endif()
                                <span class="badge badge-soft-{{$color}} p-2">{{$msg ?? ''}} <br><br>{{$inspected->qc_approve_or_reject_date}}</span>&nbsp;&nbsp;

                                @else()


                                <span class="badge badge-soft-info p-2">Report Not Generated</span>

                                @endif()





                            </td>
                            <td>



                                @if(!empty($pducpriceshow))
                                <span class="badge badge-label bg-success"> <br><br> ₹ {{$pducpriceshow->pd_tcp }}<br></span>&nbsp;&nbsp;

                                @endif()
                            </td>
                            <td>
g
                            @if(getlogindetail('role')=='admin' || getlogindetail('role') == 'subadmin' || getlogindetail('role') == 'Manager' || getlogindetail('role') == 'Quality Check')
                                @if(!empty($inspected))


                                @if(empty($list->cwebsite_price))

                                <button class="btn btn-sm btn-success" data-bs-target="#change_password" data-bs-toggle="modal" onclick="showchangepasswordpopup('{{ $list->id }}', 'leads')">Send customer vehicle </button>
                                @else()
                                <span class="badge badge-soft-dark p-2">customer vehichle sended <br><br> {{date('Y-m-d h:i:s',strtotime($list->cwebsite_sent_date))}}</span>&nbsp;&nbsp;

                                <button class="btn btn-sm btn-success" data-bs-target="#change_password" data-bs-toggle="modal" onclick="showchangepasswordpopup('{{ $list->id }}', 'leads')">Edit</button>
                                <a class="btn btn-danger btn-sm " data-bs-target="#deletepopup" data-bs-toggle="modal" onclick="deletepopup('{{$list->id }}','leads','remove it from website2')" href="javascript:void(0);">Remove</a>
                                @endif()



                                ||


                                @if(empty($list->website_price))
                                <a href="{{url('admin/uploadwebsitephotos/'.$list->id)}}" class="btn btn-success btn-sm">Send</a>

                                @else()
                                <span class="badge badge-soft-dark p-2">Sent <br><br> {{date('Y-m-d h:i:s',strtotime($list->website_sent_date))}}</span>&nbsp;&nbsp;
                                <a href="{{url('admin/uploadwebsitephotos/'.$list->id)}}" class="btn btn-success btn-sm">Edit</a>

                                <!-- <button class="btn btn-sm btn-success" data-bs-target="#change_password" data-bs-toggle="modal" onclick="showchangepasswordpopup('{{ $list->id }}', 'leads')">Edit</button> -->
                                <a class="btn btn-danger btn-sm " data-bs-target="#deletepopup" data-bs-toggle="modal" onclick="deletepopup('{{$list->id }}','leads','remove it from website')" href="javascript:void(0);">Remove</a>
                                @endif()

                                @endif()
                                @endif()
                                <a href="{{ url('admin/webcars/features/'.$list->id) }}" class="btn btn-primary btn-sm">Features</button>

                            </td>




                            <td>{{$list->request_for}}</td>
                            <td> <span class="badge badge-gradient-dark">{{$list->status}}</span></td>


                            <td>{{$list->created_at}}<br>
                                Updated at : {{$list->updated_at ?? ''}}
                            </td>
                            <td>
                                <button onclick="callnow('{{$list->mobile ?? 0}}' ,'{{$list->id }}')" class="btn btn-primary hstackloader{{$list->id }}  btn-sm">Call Now</button><span id="error{{$list->id}}"></span>

                            </td>
                            @if(getlogindetail('role')=='Manager' || getlogindetail('role') == 'admin' || getlogindetail('role') == 'subadmin')
                            <td>
                                <a href="{{url('admin/inspections/create2/'.$list->id)}}" class="btn btn-sm btn-primary btn-sm">Edit</a>
                            </td>
                            @endif
                            @if(getlogindetail('role')=='Retail Associate' || getlogindetail('role')=='Quality Check' || getlogindetail('role')=='admin' || getlogindetail('role')=='Manager')
                            <td data-ordering="false">
                                @if(!empty($inspected))
                                @if($inspected->process == 'Inventory')
                                <a href="{{url('admin/leads/vahaan_verify/'.$list->id)}}" class=" btn btn-info btn-sm">Verify Vahaan</a>
                                @endif
                                @endif()
                            </td>
                            @endif
                        </tr>
                        @endforeach()
                        @else
                        <tr>
                            <td colspan="100" class="text-center">No Leads assigned yet</td>
                        </tr>
                        @endif()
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
@include('admin.deactivate')
<div class="modal fade zoomIn" id="change_password" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-soft-info p-3">
                <h5 class="modal-title" id="myModalLabel">Send this to our website</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="btn-close"></button>
            </div>
            <div class="modal-body">
                <form method="post" id="changepassworddata">
                    <span id="changepassworddiv"></span>
                    @csrf()
                    @method('POST')

                    <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                        <button type="button" class="btn w-sm btn-light" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn w-sm btn-success " id="delete-record">Send</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- Default Modals -->
<!-- <button type="button" class="btn btn-primary " data-bs-toggle="modal" data-bs-target="#cjhistory">Standard Modal</button> -->
<div id="cjhistory" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myModalLabel">CJ HISTORY </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> </button>
            </div>
            <div class="modal-body">
                <span id="cjhistoryss"></span>


            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
            </div>

        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->








<script>
    function cjhistory(id, table) {
        $.ajax({
            url: "{{ url('admin/cjhistroy')}}" + "/" + id + '/' + table,
            type: 'get',
            cache: true,
            contentType: false,
            processData: false,
            success: function(result) {
                $("#cjhistoryss").html(result);
            },
        })
    }

    function showchangepasswordpopup(id, table) {
        $.ajax({
            url: "{{ url('admin/websiteleads')}}" + "/" + id + '/' + table,
            type: 'get',
            cache: true,
            contentType: false,
            processData: false,
            success: function(result) {
                $("#changepassworddiv").html(result);
            },
        })
    }
    $(document).on('submit', '#changepassworddata', function(ev) {
        $('.error').html('');

        ev.preventDefault(); // Prevent browers default submit.
        var formData = new FormData(this);
        var error = false;

        if (error == false) {
            $.ajax({
                url: "{{ url('admin/websiteleads/statusentowebsite') }} ",
                type: 'post',
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $(".hstackloader").html('<lord-icon src="https://cdn.lordicon.com/dpinvufc.json" trigger="loop" colors="primary:#4bb543,secondary:#4bb543" style="width:50px;"> </lord-icon>');
                    $(".hstack").css('display', 'none');
                    $(".error").text('');
                },
                success: function(result) {
                    if (result.code == 200) {
                        swal(result.message, ' ', 'success');
                        reloadpage();
                    } else if (result.code == 401) {
                        $.each(result.message, function(prefix, val) {
                            $('#' + prefix + '_error').text(val[0]);
                        });
                        swal(result.message, ' ', 'error');
                    } else {
                        swal(result.message, ' ', 'error');
                    }
                },
                error: function(xhr) {
                    $(".hstack").css('display', 'flex');
                },
                complete: function() {
                    $(".hstack").css('display', 'flex');
                    $(".hstackloader").text('');
                },
            })
        }
    })
</script>
<script>
    function gettofrominspections() {
        var from = $('#from_date').val();
        var to = $('#to_date').val();
        $.ajax({
            url: "{{ url('admin/fromandtoinspectionto') }}",
            type: 'post',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                from: from,
                to: to
            },
            success: function(result) {
                $("#recordsTable").html(result);

            }
        })
    }

    function showresult() {

        let id  = $('#form1').val();
        



        if (id.length >= 3) {
            $('#appplying').html('Please Wait ...');
           
                $.ajax({
                    url: "{{url('admin/inspectedsearchbar')}}",
                    type: 'post',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        id: id
                    },
                    success: function(result) {
                        $('#appplying').html('Search');

                        $("#recordsTable").html(result);
                        
                    },
                })

           


        }


    }
    $(document).ready(function() {
        $('#inspectedtable').DataTable({
            "paging": false,

        });
    });


    function changestatus(id, value) {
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
                $("#status_" + id).html(result.message);
            }
        })

    }
</script>

@endsection()