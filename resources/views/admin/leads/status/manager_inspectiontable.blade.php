
            <div class="card-body">
                <table id="inspectedtable"  class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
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
                            @if(getlogindetail('role')=='Manager' || getlogindetail('role')=='admin' || getlogindetail('role')=='subadmin' )
                            <th data-ordering="false">Source</th>
                            @endif()
                            <th data-ordering="false">QC Approvel </th>
                            <th data-ordering="false">PD price relased (UC) </th>

                            <th data-ordering="false">Send to your website</th>
                            <th data-ordering="false">Request For </th>
                            <th data-ordering="false">Status</th>
                            <th data-ordering="false">Created at</th>
                            <th data-ordering="false">Call Now</th>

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
                            @if(getlogindetail('role')=='admin' ||getlogindetail('role')=='subadmin' )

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

                                @if(getlogindetail('role')=='admin' || getlogindetail('role')=='subadmin'  || getlogindetail('role')=='Manager' || getlogindetail('role')=='Quality Check')
                                @if(!empty($inspected))


                                @if(empty($list->cwebsite_price))

                                <button class="btn btn-sm btn-success" data-bs-target="#change_password" data-bs-toggle="modal" onclick="showchangepasswordpopup('{{ $list->id }}', 'leads')">Send  customer vehicle  </button>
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
