`@extends('admin.layout')



@section('leads','active')

@section('content')


<meta name="csrf-token" content="{{ csrf_token() }}" />

<script src="https://code.jquery.com/jquery-3.6.1.js" integrity="sha256-3zlB5s2uwoUzrXK3BT7AX3FyvojsraNFxCc2vC/7pNI=" crossorigin="anonymous"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>


<!-- start page title -->


<div class="row">

    <div class="col-12">

        <div class="page-title-box d-sm-flex align-items-center justify-content-between">

            <h4 class="mb-sm-0">All Customer Visits</h4>



            <div class="page-title-right">

                <ol class="breadcrumb m-0">

                    <li class="breadcrumb-item"><a href="javascript: void(0);">All Customer Visits</a></li>

                    <li class="breadcrumb-item active">All Customer Visits</li>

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


                </div>

                <div class="card-body">

                    <table id="examplesss" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">

                        <thead>

                            <tr>

                                <th data-ordering="false">S.no.</th>
                                <th data-ordering="false">Customer Name</th>
                                <th data-ordering="false">Customer Mobile</th>
                                <th data-ordering="false">Requirement</th>
                                <th data-ordering="false">Car Name</th>
                                <th data-ordering="false">Address</th>
                                <th data-ordering="false">Final Status</th>
                                <th data-ordering="false">Created At</th>


                            </tr>

                        </thead>


                        <tbody>


                            @if(!empty($vistis))
                            @foreach($vistis as $key=>$listing)
                            <tr>
                                <td>{{++$key}}</td>

                                <td><a href="{{url('admin/customer-visits/edit/'.$listing->id)}}">{{$listing->customer_name ?? ''}}</a></td>
                                <td>{{$listing->customer_mobile ?? ''}}</td>
                                <td>{{$listing->requirement ?? ''}}</td>
                                <td>{{$listing->car_name ?? ''}}</td>
                                <td>{{$listing->address ?? ''}}</td>
                                <td>

                                    @php
                                    $final =DB::table('customervisitfollowups')->where('id',$listing->id)->orderby('id','desc')->first();


                                    @endphp


                                    @if(!empty($final)){{$final->status ?? ''}} @endif()</td>

                                    <td>
                                        {{$listing->created_at ?? ''}}
                                    </td>
                            </tr>
                            @endforeach()
                            @endif()


                        </tbody>

                    </table>
                    <div class=" d-flex justify-content-end">
                        {{ $vistis->links() }}

                    </div>

                </div>

            </div>

        </div>

        <!--end col-->

    </div>

    <!--end row-->






    @endsection()