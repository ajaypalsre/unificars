<table id="examplesss" class="table table-bordered dt-responsive nowrap table-striped align-middle">
    <thead>
        <tr>
            <th data-ordering="false">S.no.</th>
            <th data-ordering="false">Enquiry </th>
            <th data-ordering="false">Year</th>
            <th data-ordering="false">km driven </th>
            <th data-ordering="false">Ownwership </th>
            <th data-ordering="false">Fuel Type </th>
            <th data-ordering="false">Add Remark</th>
            <th data-ordering="false">Customer Mobile</th>
            <th data-ordering="false">OTP / OTP STATUS</th>
            <th data-ordering="false">Inspection Type</th>
            <th data-ordering="false">Customer Name</th>
            <th data-ordering="false">Address</th>
            <th data-ordering="false">Date and time</th>
            <th data-ordering="false">Created at</th>
        </tr>
    </thead>
    <tbody>
        <div class="searchenquiry"></div>
        
            @foreach ($enquires as $key => $list)
            
                <tr>
                    <td>{{ $key + 1 }}</td>

                    <td class="prova">
                        <div class="box" style="display:ruby-text;">
                            <div class="cross-shadow-ribbon"
                                onclick="getcallhistory('{{ $list->mobile_number ?? 0 }}')"
                                type="button" data-bs-toggle="offcanvas"
                                data-bs-target="#offcanvasRight2" aria-controls="offcanvasRight2"
                                class="btn btn-sm btn-info">Call Recording !</div>
                                @if(getlogindetail('role') == 'admin' || getlogindetail('role') == 'subadmin' || getlogindetail('role') == 'Manager')
                                    <div class="alert border-0 alert-{{ $list->assign_to == null ? 'danger' : 'success' }} p-1"
                                        role="alert">
                                        @php
                                            $userData = DB::table("users")->where('id', $list->assign_to)->first();
                                        @endphp
                                        <strong>
                                                @if(!empty($userData->name))
                                                Assign to : {{ $userData->name ??'' }}
                                                @else
                                                    Not assign
                                                @endif
                                            
                                        </strong>
                                    </div>
                                    @else
                                @endif
                                <div class="alert border-0 alert-{{ $list->status == 0 ? 'danger' : 'success' }} p-1"
                                    role="alert">
                                    <strong>
                                        <div class="showwebstatus{{ $list->id }}">
                                            @if ($list->status == 0)
                                                No Status
                                            @elseif($list->status == 1)
                                                Current Status : Inspection
                                            @elseif($list->status == 2)
                                                Current Status : Pending / Not connected
                                            @elseif($list->status == 3)
                                                Current Status : Buy
                                            @elseif($list->status == 4)
                                                Current Status : Not interested
                                            @elseif($list->status == 5)
                                                Current Status : Out of location
                                            @endif
                                        </div>
                                        <div class="showwebstatus2{{ $list->id }}" style="display:none;">

                                        </div>
                                    </strong>
                                </div>
                        </div>

                        <button class="ribbon-button" data-bs-toggle="offcanvas"
                            data-bs-target="#offcanvasRight" aria-controls="offcanvasRight"
                            onclick="checkremarks({{ $list->id }})">★</button>
                        {{ $list->model ?? '' }} {{ $list->variant ?? '' }}
                        {{ $list->location ?? '' }}
                    </td>
                    <td>{{ $list->year ?? '' }}</td>
                    <td>{{ $list->km_driven }}</td>
                    <td>{{ $list->ownership }}</td>
                    <td>{{ $list->fueltype }}</td>
                    <td>
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                            data-bs-target="#RemarkModel"
                            onclick="Remarkit({{ $list->id }})">Add</button>
                        <!-- Dropdown Options -->

                        <div class="dropdown">
                            <button class="dropbtn btn btn-sm btn-secondary">Update status</button>
                            <div class="dropdown-content">
                                <p
                                    onclick="statusupdate({{ $list->id }},'1')">Inspection</p>
                                <p 
                                    onclick="statusupdate({{ $list->id }},'2')">Pending / Not
                                    connected</p>
                                <p
                                    onclick="statusupdate({{ $list->id }},'3')">Buy</p>
                                <p onclick="statusupdate({{ $list->id }},'4')">Not
                                    interested</p>
                                <p onclick="statusupdate({{ $list->id }},'5')">Out
                                    of location</p>
                            </div>
                        </div>

                        @if(getlogindetail('role') == 'admin' || getlogindetail('role') == 'subadmin' || getlogindetail('role') == 'Manager')
                        <div class="dropdown">
                            <button class="dropbtn btn btn-sm btn-secondary">Assign to</button>
                            <div class="dropdown-content">
                                @foreach ($customerexc as $ce)
                                    <p onclick="assigntoce({{ $ce->id }},{{ $list->id }})">{{ $ce->name }}</p>
                                @endforeach
                            </div>
                        </div>
                        @else
                        @endif
                    </td>
                    <td>
                        @if (getlogindetail('role') == 'admin' || getlogindetail('role') == 'subadmin')
                            {{ $list->mobile_number }}
                        @else
                            <button
                                onclick="callnow('{{ $list->mobile_number ?? 0 }}' ,'{{ $list->id }}')"
                                class="btn btn-primary btn-sm hstackloader{{ $list->id }}">Call
                                Now</button><span id="error{{ $list->id }}"></span>
                            <br>{{ maskingNumber($list->mobile_number) }}
                        @endif
                    </td>

                    <td>{{ $list->otp }}
                        @if ($list->is_verified == '1')
                            <span class="text-success"> verified</span>
                        @else
                            <span class="text-info">Not Verified</span>
                        @endif()
                    </td>

                    <td>
                        {{ $list->inspection_type ?? '' }}
                    </td>
                    <td>
                        {{ $list->name ?? '' }}
                    </td>

                    <td>
                        {{ $list->address ?? '' }}
                    </td>
                    <td>
                        {{ $list->date ?? '' }} || {{ $list->time ?? '' }}
                    </td>

                    <td>{{ date('d-m-Y h:i:s a', strtotime($list->created_at)) }}</td>

                    <!-- <td>
                    <button class="btn btn-sm btn-success" data-bs-target="#change_password" data-bs-toggle="modal" onclick="showchangepasswordpopup('{{ $list->id }}', 'users')"><i class="ri-key-fill"></i></button>

                        <div class="dropdown d-inline-block">
                            <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="ri-more-fill align-middle"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a href="{{ route('users.edit', $list->id) }}" class="dropdown-item edit-item-btn"><i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Edit</a></li>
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