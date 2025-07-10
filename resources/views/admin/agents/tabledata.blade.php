@foreach($leads as $list)

@if($list->status =='Precured' ||$list->status =='Sold' )

@php

$trcolor = '#36b336';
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

    <td><a href="{{url('admin/leads/details/'.$list->id)}}">{{$list->unique_id}}</a></td>
    <td>{{date('d M Y' , strtotime($list->created_at))}}</td>


    <td><a href="{{url('admin/leads/details/'.$list->id)}}">{{$list->cli_name}}</a></td>

    @if(getlogindetail('role')=='admin')
    <td>{{$list->mobile}}</td>
    @else()
    <td>{{ maskingNumber($list->mobile) }} </td>
    @endif()


    <td>{{$list->request_for}}</td>
    <td>@if($list->status!='')<button class="btn btn-{{($list->status == 'pending') ? 'danger' : 'info'}}  btn-sm">{{$list->status}}</button>@endif()</td>
    <td><button onclick="callnow('{{$list->mobile ?? 0}}' ,'{{$list->id }}')" class="btn btn-primary btn-sm hstackloader{{$list->id }}">Call Now</button><span id="error{{$list->id}}"></span></td>

    <td>{{$list->source}}</td>

    <td>



        <div class="dropdown d-inline-block">

            <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">

                <i class="ri-more-fill align-middle"></i>

            </button>

            <ul class="dropdown-menu dropdown-menu-end">

                <li><a href="{{route('leads.edit',$list->id)}}" class="dropdown-item edit-item-btn"><i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Edit</a></li>
                @if(getlogindetail('role') =='admin')

                <li>

                    <a class="dropdown-item" data-bs-target="#deletepopup" data-bs-toggle="modal" onclick="deletepopup({{ $list->id }},'leads','delete')" href="javascript:void(0);">

                        <i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i> Delete

                    </a>

                </li>
                @endif()


            </ul>

        </div>

    </td>

</tr>

@endforeach()