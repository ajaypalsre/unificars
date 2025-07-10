@extends('admin.layout')
@section("{{$userrole}}",'active')
@section('content')

<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" />
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">

<meta name="csrf-token" content="{{ csrf_token() }}" />


<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">All {{$userrole}}</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">All {{$userrole}}</a></li>
                    <li class="breadcrumb-item active">All {{$userrole}}</li>
                </ol>
            </div>

        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <div class="row g-2">
                    <div class="col-sm-4">
                        <!-- <h5 class="card-title mb-0">{{$userrole}} </h5> -->
                    </div>

                    <div class="col-sm-auto ms-auto">
                        <!-- <div class="list-grid-nav gap-1">
                            <a href="{{ url('admin/users/create')}}" class="btn btn-success btn-sm"><i class="ri-add-fill me-1 align-bottom"></i>Add User</a>
                        </div> -->
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form method="post" action="{{url('admin/depaertments/alloteam')}}">
                    @csrf()
                    <table id="example" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                        <thead>
                            <tr>
                                <th data-ordering="false">S.no.</th>
                                <th data-ordering="false">Unique Id</th>
                                <th data-ordering="false">Designation</th>
                                <th data-ordering="false">Name</th>
                                <th data-ordering="false">Email</th>
                                <th data-ordering="false">View Quality Check </th>

                                <!-- <th data-ordering="false">Action</th> -->
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($teamMembers as $list)
                            <tr>
                                <td>{{$loop->index+1}}</td>
                                <td>{{$list->code}}</td>
                                <td>{{$list->role}}</td>
                                <td>{{$list->name}}</td>
                                <td>{{$list->email}}</td>
                                <td>
                                    @php $assignedd =DB::table('supervisions')->where('subordinate_id',$list->id)->get()

                                    @endphp
                                    @if($userrole =='Manager')
                                    
                                    <b>
                                        <p>Assigned all team members</p>
                                    </b>
                                    @else()
                                    <select class="form-control" name="subordinateid" onchange="changestatus({{$list->id}}, this.value)">
                                        <option value="">Assign Superior</option>

                                        @if(!empty($reportsTo))
                                        @foreach($reportsTo as $supervisior)

                                        <option value="{{$supervisior->id}}" {{  selectedOption($assignedd[0]->supervisor_id ?? '' ,$supervisior->id)}} >{{$supervisior->name}} -{{$supervisior->role}}</option>
                                        @endforeach()

                                        @endif()
                                    </select>
                                    <span id="status_{{$list->id}}"></span>
                                   

                                    @endif()

                                </td>



                                <!-- <td>
                                    <button class="btn btn-sm btn-success" data-bs-target="#change_password" data-bs-toggle="modal" onclick="showchangepasswordpopup('{{ $list->id }}', 'users')"><i class="ri-key-fill"></i></button>

                                    <div class="dropdown d-inline-block">
                                        <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="ri-more-fill align-middle"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li><a href="{{route('users.edit',$list->id)}}" class="dropdown-item edit-item-btn"><i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Edit</a></li>
                                            <li>
                                                <a class="dropdown-item" data-bs-target="#deletepopup" data-bs-toggle="modal" onclick="deletepopup({{ $list->id }},'users','delete')" href="javascript:void(0);">
                                                    <i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i> Delete
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </td> -->
                            </tr>
                            @endforeach()

                        </tbody>
                    </table>

                </form>
            </div>
        </div>
    </div>
    <!--end col-->
</div>
<!--end row-->

<script>
    function changestatus(id, value) {

        $.ajax({
            url: "{{ url('admin/depaertments/alloteam') }}",
            type: 'post',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                id: id,
                flag: value
            },
            success: function(result) {
                $("#status_" + id).html(result.message);
            }
        })

    }
</script>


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

@endsection()