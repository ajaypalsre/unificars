<div class="offcanvas-body profile-offcanvas p-0">
    <div class="team-cover">
        <img src="{{asset('admin/images/small/img-9.jpg')}}" alt="" class="img-fluid" />
    </div>
    <div class="p-3">
        <div class="team-settings">
            <div class="row">
                <div class="col">
                </div>
                <div class="col text-end dropdown">
                    <a href="javascript:void(0);" id="dropdownMenuLink14" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="ri-more-fill fs-17"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuLink14">
                        <li><a class="dropdown-item" href="javascript:void(0);"><i class="ri-eye-line me-2 align-middle"></i>View</a></li>
                        <li><a class="dropdown-item" data-bs-target="#deletepopup" data-bs-toggle="modal" onclick="deletepopup(<?= $id ?>,'vendor','delete')" href="javascript:void(0);"><i class="ri-delete-bin-5-line me-2 align-middle"></i>Delete</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <!--end col-->
    </div>
    <div class="p-3 text-center">

        
        <img src="{{asset('admin/images/users/avatar-1.jpg')}}" alt="" class="avatar-lg img-thumbnail rounded-circle mx-auto" />

        @php if (!empty($name)) { @endphp
        <div class="mt-3">
            <h5 class="fs-15"><a href="javascript:void(0);" class="link-primary">{{ $name}}</a></h5>
            <p class="text-muted">{{ $role}}</p>
        </div>
        @php } @endphp
    </div>

    <!--end row-->
    <div class="p-3">
        <h5 class="fs-15 mb-3">Personal Details</h5>
        @php if (!empty($phone)) { @endphp
            <div class="mb-3">
                <p class="text-muted text-uppercase fw-semibold fs-12 mb-2">Number</p>
                <h6>{{$phone}}</h6>
            </div>
        @php } @endphp

        @php if (!empty($email)) { @endphp
            <div class="mb-3">
                <p class="text-muted text-uppercase fw-semibold fs-12 mb-2">Email</p>
                <h6> {{$email}} </h6>
            </div>
        @php } @endphp

    </div>
  

</div>
</div>
<!--end offcanvas-body-->