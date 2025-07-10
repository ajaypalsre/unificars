<style>
    .acitivity-item::before {
        content: "";
        position: absolute;
        border-left: 3px dashed gray;
        left: 16px;
        height: 100%;
        top: 5px;
        z-index: 0;
    }
</style>

<div class="offcanvas-header">
    <h5 id="offcanvasRightLabel">Lead Description Update List</h5>
    <button type="button" class="btn-close btn-primary text-reset m-3" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>
<div class="offcanvas-body">
    <div class="acitivity-timeline">
        <table class="table table-bordered">
            <thead style="background: #454a56; color: white;">
                <tr>
                    <th> User </th>
                    <th> Description </th>
                    <th> TimeStamp </th>
                </tr>
            </thead>
            <tbody>
                @if(!empty($description))
                @foreach($description as $value)
                    <tr>
                        <th>
                            @php $user = App\Models\User::where('id',$value->user_id)->first(); @endphp
                            {{ $user->name ?? '' }} <br>
                            ({{ $user->role ?? '' }})
                        </th>
                        <th>{{ $value->description }} </th>
                        <th>{{ $value->timestamp }} </th>
                    </tr>
                @endforeach()
                @endif
            </tbody>
        </table>


    </div>
</div>