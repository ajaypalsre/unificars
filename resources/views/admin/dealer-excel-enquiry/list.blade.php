@extends('admin.layout')



@section('leads','active')

@section('content')


<meta name="csrf-token" content="{{ csrf_token() }}" />

<script src="https://code.jquery.com/jquery-3.6.1.js" integrity="sha256-3zlB5s2uwoUzrXK3BT7AX3FyvojsraNFxCc2vC/7pNI=" crossorigin="anonymous"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-3-typeahead/4.0.2/bootstrap3-typeahead.min.js"></script>
<style>
    .cross-shadow-ribbon {
        position: relative;
        background: #EA4335;
        top: 0px;
        padding: 0px;
        margin-left: 15px;
        color: #FFF;
        border-radius: 0 0 2px 2px;
        width: max-content;
    }

    .cross-shadow-ribbon:before {
        content: "";
        position: absolute;
        left: -15px;
        right: 0;
        top: 0;
        bottom: 0;
        width: 0;
        height: 0;
        border-bottom: 15px solid #A42F25;
        border-left: 15px solid transparent;
    }

    .table tr td {
        position: relative;
        overflow: hidden;
        /* width: 200px;
        height: 100px;
        font-size: 8px; */
    }

    .table tr td .ribbon-button {
        content: attr(data-ribbon);
        position: absolute;
        width: 45px;
        height: 25px;
        background: #428bca;
        color: white;
        top: -5px;
        text-align: center;
        line-height: 25px;
        right: -15px;
        transform: rotate(45deg);
        box-shadow: 0 2px 4px 0 rgba(0, 0, 0, 0.2), 0 3px 10px 0 rgba(0, 0, 0, 0.19);
    }
</style>

<style>
    .dropbtn {
        /* background-color: #04AA6D; */
        color: white;
        padding: 4px;
        font-size: 12px;
        border: none;
    }

    .dropdown {
        position: fixed;
        display: contents;
    }

    .dropdown-content {
        display: none;
        position: relative;
        background-color: #f1f1f1;
        min-width: 160px;
        box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
        z-index: 1;
        border-radius: 8px;
    }

    .dropdown-content p {
        color: black;
        padding: 8px 16px;
        text-decoration: none;
        display: block;
    }

    .dropdown-content p:hover {
        background-color: #ddd;
    }

    .dropdown:hover .dropdown-content {
        display: block;
    }

    /* .dropdown:hover .dropbtn {background-color: #3e8e41;} */
</style>


<!-- start page title -->


<div class="row">

    <div class="col-12">

        <div class="page-title-box d-sm-flex align-items-center justify-content-between">

            <h4 class="mb-sm-0">All Dealer Enquiry</h4>



            <div class="page-title-right">

                <ol class="breadcrumb m-0">

                    <li class="breadcrumb-item"><a href="javascript: void(0);">All Dealer Enquiry</a></li>

                    <li class="breadcrumb-item active">All Dealer Enquiry</li>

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

                        <h5 class="card-title mb-0"> </h5>

                        <button type="button" class="btn btn-primary me-3" data-bs-toggle="modal" data-bs-target="#uploadExcel"  onclick="showimportdiv()"><em class="icon ni ni-upload"></em>Upload Excel</button>

                    </div>

                </div>

                <div class="card-body">

                    <table id="examplesss" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">

                        <thead>

                            <tr>
                                <th data-ordering="false">S.no.</th>
                                <th data-ordering="false">Name</th>
                                <th data-ordering="false">Contact no</th>
                                <th data-ordering="false">Contact no 2</th>
                                <th data-ordering="false">Date</th>
                                <th data-ordering="false">Add Remark</th>
                                <th data-ordering="false">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($enquiry as $list)

                            <tr>
                                <td>{{$loop->index+1}}</td>
                                <td>
                                    <div class="box" style="display:ruby-text;">
                                        <div class="cross-shadow-ribbon"
                                            onclick="getcallhistory('{{ $list->contact_no ?? 0 }}')"
                                            type="button" data-bs-toggle="offcanvas"
                                            data-bs-target="#offcanvasRight2" aria-controls="offcanvasRight2"
                                            class="btn btn-sm btn-info">Call Recording !</div>
                                            
                                    </div>
                                    <button class="ribbon-button" data-bs-toggle="offcanvas"
                                        data-bs-target="#offcanvasRight" aria-controls="offcanvasRight"
                                        onclick="checkremarks({{ $list->id }})">★</button>
                                    {{$list->name }}
                                </td>
                                <td>
                                    @if (getlogindetail('role') == 'admin' || getlogindetail('role') == 'subadmin')
                                        {{ $list->contact_no }}
                                    @else
                                        {{maskingNumber($list->contact_no) ?? ''}}
                                    @endif
                                    <br>
                                    <button onclick="callnow('{{$list->contact_no ?? 0}}' ,'{{$list->id }}')" class="btn btn-primary btn-sm hstackloader{{$list->id }}">Call Now</button><span id="error{{$list->id}}"></span>
                                </td>
                                <td>
                                    @if (getlogindetail('role') == 'admin' || getlogindetail('role') == 'subadmin')
                                        {{ $list->contact_no2 }}
                                    @else
                                        {{maskingNumber($list->contact_no2) ?? ''}}
                                    @endif
                                    <br>
                                    <button onclick="callnow('{{$list->contact_no2 ?? 0}}' ,'{{$list->id }}')" class="btn btn-primary btn-sm hstackloader{{$list->id }}">Call Now</button><span id="error{{$list->id}}"></span>
                                </td>
                                <td>@if(!empty($list->created_at)){{date($list->created_at)}} @endif()</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                                        data-bs-target="#RemarkModel"
                                                        onclick="Remarkit({{ $list->id }})">Add</button>
                                </td>
                                <td>
                                    @if(getlogindetail('role') == 'admin' || getlogindetail('role') == 'subadmin' || getlogindetail('role') == 'Customer Associate')
                                    <div class="dropdown">
                                        <button class="dropbtn btn btn-sm btn-secondary">Update Status</button>
                                        <div class="dropdown-content">
                                            <a class="dropdown-item edit-item-btn" onclick="updatedealerstatus({{ $list->id }} , '1')">
                                                Interested
                                            </a>
                                            <a class="dropdown-item edit-item-btn" onclick="updatedealerstatus({{ $list->id }} , '2')">
                                                Not Interested
                                            </a>
                                            <a class="dropdown-item edit-item-btn" onclick="updatedealerstatus({{ $list->id }} , '3')">
                                                Hot Leads
                                            </a>
                                            <a class="dropdown-item edit-item-btn" onclick="updatedealerstatus({{ $list->id }} , '4')">
                                                Call Back
                                            </a>
                                            <a class="dropdown-item edit-item-btn" onclick="updatedealerstatus({{ $list->id }} , '5')">
                                                Materaialised
                                            </a>
                                        </div>
                                    </div>
                                    
                                    
                                    @else
                                    @endif
                                </td>
                                

                            </tr>

                            @endforeach()

                        </tbody>

                    </table>
                    <div class=" d-flex justify-content-end">
                        {{ $enquiry->links(("pagination::bootstrap-4")) }}

                    </div>

                </div>

            </div>

        </div>


        <div class="offcanvas offcanvas-end" data-bs-scroll="true" data-bs-backdrop="true" tabindex="-1"
            id="offcanvasRight2" aria-labelledby="offcanvasRight2Label">

        </div>

        <div class="offcanvas offcanvas-end" data-bs-scroll="true" data-bs-backdrop="true" tabindex="-1"
            id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="offcanvasScrollingLabel">All Remarks</h5>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
                <div id="showremarks">

                </div>
            </div>
        </div>


        <div class="modal fade" id="RemarkModel" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="staticBackdropLabel">Add Remark</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="post" id="submitremarks">
                        @csrf()
                        @method('post')
                        <input type="hidden" id="r_id" name="r_id">
                        <div class="mb-3">
                            <label for="remarks" class="form-label">Enter Remarks</label>
                            <textarea class="form-control" id="remarks" name="remarks" rows="2" required></textarea>
                            <span id="remarks_error" class="text-danger"></span>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

        <!--end col-->

        <div class="modal fade" tabindex="-1" id="uploadExcel">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <a href="#" class="close" data-bs-dismiss="modal">
                        <em class="icon ni ni-cross"></em>
                    </a>
                    <div class="modal-body modal-body-lg text-center">
                        <div class="nk-modal">
                            <!-- <div class="preview-icon-box card card-bordered"> -->
                            <div class="preview-icon-wrap w-20 " style="margin:auto; width: 22%; ">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 90 90">
                                    <rect x="14.5" y="5" width="56" height="70" rx="6" ry="6" fill="#e3e7fe" stroke="#6576ff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></rect>
                                    <path d="M69.38,85H29.62a6.06,6.06,0,0,1-6.12-6V21a6.06,6.06,0,0,1,6.12-6H59.16L75.5,30.47V79A6.06,6.06,0,0,1,69.38,85Z" fill="#fff" stroke="#6576ff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                                    <polyline points="59.5 16 59.5 31 74.5 31.07" fill="none" stroke="#6576ff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></polyline>
                                    <rect x="34.5" y="40" width="30" height="30" fill="#f5f7ff" stroke="#6576ff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></rect>
                                    <line x1="34.5" y1="48" x2="63.5" y2="48" fill="none" stroke="#6576ff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></line>
                                    <line x1="45.5" y1="70" x2="45.5" y2="40" fill="none" stroke="#6576ff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></line>
                                    <line x1="34.5" y1="56" x2="63.5" y2="56" fill="none" stroke="#6576ff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></line>
                                    <line x1="34.5" y1="64" x2="63.5" y2="64" fill="none" stroke="#6576ff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></line>
                                </svg>
                            </div>
                            <!-- </div> -->
                            <h4 class="nk-modal-title">Upload Excel!</h4>
                            <div class="nk-modal-text">
                                <div class="caption-text">
                                    <form method="post" id="importexcel">
                                        @csrf()
                                        <div class="form-group">
                                            <div class="form-control-wrap">
                                                <input type="text" name="company_id" class="form-file-input" value="" style="display:none;">
                                                <div class="form-file"> 
                                                    <input type="file" name="file" class="form-file-input" id="customFile" required> 
                                                    {{-- <label class="form-file-label" for="customFile">Choose file</label>  --}}
                                                </div>
                                            </div>
                                        </div>
        
                                        <span class="sub-text-sm">
                                            <button type="submit" class="btn btn-lg btn-primary">Save</button>
                                        </span>
                                    </form>
                                </div>
        
                            </div>
        
                        </div>
                    </div>
        
                </div>
            </div>
        </div>

    </div>

    <!--end row-->

   


    <script>
        $(document).ready(function() {
            $('select').selectize({
                sortField: 'text'
            });
        });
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
    </script>

<script>
    $(document).on('submit', '#importexcel', function(ev) {
        $('.error').html('');

        ev.preventDefault(); // Prevent browers default submit.
        var formData = new FormData(this);
        var error = false;

        if (error == false) {
            $.ajax({
                url: "{{ url('admin/dealer/importexcel') }}",
                type: 'post',
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $(".submitbtn").css('display', 'none');
                    $(".spinner-border").css('display', 'block');
                },
                success: function(result) {
                    if (result.code == 200) {
                        swal(result.message, ' ', 'success');
                        reloadpage();
                    } else if (result.code == 400) {
                        $.each(result.message, function(prefix, val) {
                            $('#' + prefix + '_error2').text(val[0]);
                            showwarning(val[0]);
                        });
                    } else {
                        swal(result.message, ' ', 'error');
                    }
                },
                error: function(xhr) {
                    $(".submitbtn").css('display', 'grid');
                    $(".spinner-border").css('display', 'none');
                },
                complete: function() {
                    $(".submitbtn").css('display', 'grid');
                    $(".spinner-border").css('display', 'none');
                },
            })
        }
    })
</script>
<script>
    function Remarkit(id) {
        var r_id = document.getElementById('r_id');
        r_id.value = id;
    }

    $(document).on('submit', '#submitremarks', function(ev) {
        $('.error').html('');

        ev.preventDefault(); // Prevent browers default submit.
        var formData = new FormData(this);
        var error = false;

        if (error == false) {
            $.ajax({
                url: "{{ url('admin/dealerremarks') }} ",
                type: 'post',
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $(".hstackloader").html(
                        '<lord-icon src="https://cdn.lordicon.com/dpinvufc.json" trigger="loop" colors="primary:#4bb543,secondary:#4bb543" style="width:50px;"> </lord-icon>'
                        );
                    $(".hstack").css('display', 'none');
                    $(".error").text('');
                },
                success: function(result) {
                    if (result.code == 200) {
                        swal(result.message, ' ', 'success');

                        setTimeout(() => {
                            $("#RemarkModel").modal('hide');
                            $("#submitremarks").reset[0];
                        }, 1000);

                        
                        
                        // reloadpage();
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

    function getcallhistory(mobile) {
        $.ajax({
            url: "{{ url('admin/callrecordings') }}",
            type: 'post',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                mobile: mobile,
            },
            success: function(result) {
                $("#offcanvasRight2").html(result);
            }
        })
    }

    function checkremarks(id) {
        var csrfToken = $('meta[name="csrf-token"]').attr('content');

        $.ajax({
            url: "{{ url('admin/checkdealerremarks') }}",
            type: 'post',
            headers: {
                'X-CSRF-TOKEN': csrfToken // Include the CSRF token in the request headers
            },
            data: {
                id: id
            },

            success: function(result) {
                $("#showremarks").html(result);

            },
        })
    }


    // function search(search){

    //     setTimeout(()=>{
    //         $.ajax({
    //         url: "{{ url('admin/searchwebenquiry') }}",
    //         data: {
    //             search: search
    //         },
    //         headers: {
    //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    //         },
    //         type: 'POST',
    //         success: function(result) {
    //             $(".searchenquiry").html(result);
    //         },
    //     })
    //     },800)
      
    // }
    function updatedealerstatus(listid, assignid) {
    var csrfToken = $('meta[name="csrf-token"]').attr('content');
    $.ajax({
        url: "{{ url('admin/updatedealerstatus') }}",
        type: 'post',
        headers: {
            'X-CSRF-TOKEN': csrfToken 
        },
        data: {
            listid: listid,
            assignid: assignid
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
</script>

</script>

    @include('admin.deactivate')

    @endsection()