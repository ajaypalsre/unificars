@extends('admin.layout')

@section('users','active')
@section('content')




<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">All User</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">All Users</a></li>
                    <li class="breadcrumb-item active">All User</li>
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
                        <h5 class="card-title mb-0">Users</h5>
                    </div>

                    
                </div>
            </div>
            <div class="card-body">
                <table id="example22" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                    <thead>
                        <tr>
                            <th data-ordering="false">S.no.</th>
                            <th data-ordering="false">Profile </th>
                            <th data-ordering="false">Name</th>

                            <th data-ordering="false">Email</th>
                            <th data-ordering="false">Phone Number</th>
                            <th data-ordering="false">Gender</th>
                            <th data-ordering="false">Move To</th>

                            <th data-ordering="false">Created On</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $list)
                        <tr>
                            <td>{{$loop->index+1}}</td>
                            <td>
                                @if($list->profilepic !='')

                                @php 

                                $url = strpos($list->profilepic, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false
                            ? str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $list->profilepic)
                            : 'https://crm.unificars.com/uploads/inpectedImages/' . $list->profilepic;

                                @endphp
                                <a href="{{$url}}" target="__blank"><img src="{{$url}}" style="width:50px;height:50px;"></a>

                                @endif()
                                
                            </td>
                            <td>{{$list->name ?? ''}}</td>
                            <td>{{$list->email ??  ''}}</td>
                            <td>{{$list->phone  ?? ''}}</td>
                            <td>{{$list->gender ?? ''}}</td>
                            <td>
                                @php 

                                $buyleadstototal =App\Models\Lead::with(['Assign' => function ($query) {
                                    $query->select('id', 'team_id', 'user_id');
                                }])
                                    ->where('branch_id', getlogindetail('branch_id'))
                                    ->where('request_for', 'buy')
                                    ->where('mobile', $list->phone)

                                    ->orderBy('id', 'desc')->select('id')->count();
                                 $selltotalleads =App\Models\Lead::with(['Assign' => function ($query) {
                                    $query->select('id', 'team_id', 'user_id');
                                }])
                                    ->where('branch_id', getlogindetail('branch_id'))
                                    ->where('request_for', 'sell')
                                    ->where('mobile', $list->phone)

                                    ->orderBy('id', 'desc')->select('id')->count();

                                    $chrtotalleads =App\Models\Lead::with(['Assign' => function ($query) {
                                    $query->select('id', 'team_id', 'user_id');
                                }])
                                    ->where('branch_id', getlogindetail('branch_id'))
                                    ->where('request_for', 'Car Health Report')
                                    ->where('mobile', $list->phone)

                                    ->orderBy('id', 'desc')->select('id')->count();

                                    $totalchallan =  DB::table('web_challans')->where('mobile', $list->phone)->count();


                                @endphp
                                    <a href="{{url('admin/users/buy/'.$list->id)}}" class="btn btn-primary btn-sm">Buy 
                                        
                                    @if($buyleadstototal > 0 )
                                    <span class="badge badge-pill bg-danger">{{$buyleadstototal}}</span>



                                    @endif()
                                     </a>
                                    <a href="{{url('admin/users/sell/'.$list->id)}}" class="btn btn-warning btn-sm">Sell

                                    @if($selltotalleads > 0 )
                                    <span class="badge badge-pill bg-danger">{{$selltotalleads}}</span>



                                    @endif()



                                    </a>
                                    <a href="{{url('admin/users/chr/'.$list->id)}}" class="btn btn-info btn-sm">CHR
                                    @if($chrtotalleads > 0 )
                                    <span class="badge badge-pill bg-danger">{{$chrtotalleads}}</span>



                                    @endif()


                                    </a>
                                    <a href="{{url('admin/users/challan/'.$list->id)}}" class="btn btn-primary btn-sm">Challan

                                    @if($totalchallan > 0 )
                                    <span class="badge badge-pill bg-danger">{{$totalchallan}}</span>



                                    @endif()

                                    </a>

                            </td>
                            <td>{{$list->created_at}}</td>



                           
                        </tr>
                        @endforeach()

                    </tbody>
                </table>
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
                <h5 class="modal-title" id="myModalLabel">Update Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="btn-close"></button>
            </div>
            <div class="modal-body">
                <form method="post" id="changepassworddata">
                    <span id="changepassworddiv"></span>
                    @csrf()
                    @method('post')

                    <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                        <button type="button" class="btn w-sm btn-light" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn w-sm btn-success " id="delete-record">Update Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    function showchangepasswordpopup(id, table) {
        $.ajax({
            url: "{{ url('admin/users/changepassworddiv')}}" + "/" + id + '/' + table,
            type: 'get',
            cache: true,
            contentType: false,
            processData: false,
            success: function(result) {
                $("#changepassworddiv").html(result);
            },
        })
    }
    $(document).ready(function() {
        $('#example22').DataTable({
            "pageLength": 50,  // Set default number of rows to display
            "responsive": true,
            "lengthMenu": [10, 25, 50, 75, 100], // Optional: Customize the dropdown menu for page length
        });
    });
    $(document).on('submit', '#changepassworddata', function(ev) {
        $('.error').html('');

        ev.preventDefault(); // Prevent browers default submit.
        var formData = new FormData(this);
        var error = false;

        if (error == false) {
            $.ajax({
                url: "{{ url('admin/users/updatepassword') }} ",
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




@endsection()