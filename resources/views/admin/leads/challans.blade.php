@extends('admin.layout')
@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}" />
<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>

<div class="card">
    <div class="card-body">
        <table id="examplesss" class="table table-bordered dt-responsive nowrap table-striped align-middle">
            <thead>
                <tr>
                    <th data-ordering="false">S.no.</th>
                    <th data-ordering="false">Mobile Number</th>
                    <th data-ordering="false">Vehicle Number</th>
                    <th data-ordering="false">Challans</th>
                    <th data-ordering="false">Created At</th>
                </tr>
            </thead>
            <tbody>
                @if(!empty($challans))
                @foreach($challans as $list)
                <tr>
                    <td>{{$loop->index+1}}</td>
                    <td>{{$list->mobile ?? ''}}</td>
                    <td>{{$list->vehilce_number ?? ''}}</td>
                    <td>
                        <a href="{{url('admin/get/challaninfo/'.$list->id)}}"
                            class="challan-count btn btn-info btn-sm"
                            >
                            {{ count(json_decode($list->challan_info)) }} Challans
                        </a>
                    </td>
                    <td>{{$list->created_at ?? ''}}</td>
                </tr>
                @endforeach
                @endif
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        ...
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>
    </div>
  </div>
</div>

@endsection

<script>
    var csrfToken = $('meta[name="csrf-token"]').attr('content');

    function showChallan(element) {
        $.ajax({
            url: "{{ url('admin/get/challaninfo') }}",
            type: 'post',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                id: element,
                _token : '{{csrf_token()}}',
            },
            success: function(result) {
                if (result.code == 200) {
                    // swal(result.message, ' ', 'success');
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