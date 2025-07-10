@extends('admin.layout')

@section('leads', 'active')
@section('content')

    <div class="row row-cols-xxl-12 row-cols-lg-12 row-cols-md-12 row-cols-1">
        <div class="col">
            <div class="card">
                <a class="card-body bg-danger-subtle" data-bs-toggle="collapse" href="#leadDiscovered" role="button"
                    aria-expanded="true" aria-controls="leadDiscovered">
                    <h5 class="card-title text-uppercase fw-semibold mb-1 fs-15"> Features</h5>
                    {{-- <p class="text-muted mb-0">$265,200 <span class="fw-medium">4 Deals</span></p> --}}
                </a>
            </div>
            <!--end card-->
            <div class="collapse " id="leadDiscovered" style="">
                <div class="card mb-1 ribbon-box ribbon-fill ribbon-sm">
                    <div class="ribbon ribbon-info"><i class="ri-flashlight-fill"></i></div>

                    <div class="card-body">
                        <a class="d-flex align-items-center" data-bs-toggle="collapse" href="#leadDiscovered1"
                            role="button" aria-expanded="false" aria-controls="leadDiscovered1">

                            <div class="flex-grow-1 ms-3">
                                <h6 class="fs-14 mb-1 text-info">1 &nbsp; Comfort & Convenience </h6>
                                {{-- <p class="text-muted mb-0">$87k - 01 Jan, 2022</p> --}}
                            </div>
                        </a>
                    </div>
                    <form name="comfort" action="url('admin/submitcomfort')" id="comfortform">
                        @csrf()
                        <div class="collapse border-top border-top-dashed" id="leadDiscovered1">
                            <div class="card-body">

                                <input type="hidden" name="lead_id" value="{{ $lead_id }}">

                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th scope="col">1 </th>
                                            <th scope="col">Power Steering</th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <select class="form-select" name="power_streeing"
                                                        id="inputGroupSelect01" required>
                                                        <option value=''>Select Status</option>
                                                        <option value="1"
                                                            @if (!empty($features)) {{ $features->power_streeing == 1 ? 'selected' : '' }} @endif>
                                                            Ok</option>
                                                        <option value="2"
                                                            @if (!empty($features)) {{ $features->power_streeing == 2 ? 'selected' : '' }} @endif>
                                                            Not Ok</option>
                                                    </select>
                                                </div>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th scope="col">2 </th>
                                            <th scope="col">Power Windows Front</th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <select class="form-select" name="power_window_front"
                                                        id="inputGroupSelect01" required>
                                                        <option value=''>Select Status</option>
                                                        <option value="1"
                                                            @if (!empty($features)) {{ $features->power_window_front == 1 ? 'selected' : '' }} @endif>
                                                            Ok</option>
                                                        <option value="2"
                                                            @if (!empty($features)) {{ $features->power_window_front == 2 ? 'selected' : '' }} @endif>
                                                            Not Ok</option>
                                                    </select>
                                                </div>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th scope="col">3</th>
                                            <th scope="col">Remote Trunk Opener</th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <select class="form-select" name="remote_trunk_opener"
                                                        id="inputGroupSelect01" required>
                                                        <option value=''>Select Status</option>
                                                        <option value="1"
                                                            @if (!empty($features)) {{ $features->remote_trunk_opener == 1 ? 'selected' : '' }} @endif>
                                                            Ok</option>
                                                        <option value="2"
                                                            @if (!empty($features)) {{ $features->remote_trunk_opener == 2 ? 'selected' : '' }} @endif>
                                                            Not Ok</option>
                                                    </select>
                                                </div>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th scope="col">4 </th>
                                            <th scope="col">Remote Fuel Lid Opener</th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <select class="form-select" name="remote_fuel_lid_opener"
                                                        id="inputGroupSelect01" required>
                                                        <option value=''>Select Status</option>
                                                        <option value="1"
                                                            @if (!empty($features)) {{ $features->remote_fuel_lid_opener == 1 ? 'selected' : '' }} @endif>
                                                            Ok</option>
                                                        <option value="2"
                                                            @if (!empty($features)) {{ $features->remote_fuel_lid_opener == 2 ? 'selected' : '' }} @endif>
                                                            Not Ok</option>
                                                    </select>
                                                </div>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th scope="col">5 </th>
                                            <th scope="col">Rear Seat Headrest
                                            </th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <select class="form-select" name="rear_seat_headrest"
                                                        id="inputGroupSelect01" required>
                                                        <option value=''>Select Status</option>
                                                        <option value="1"
                                                            @if (!empty($features)) {{ $features->rear_seat_headrest == 1 ? 'selected' : '' }} @endif>
                                                            Ok</option>
                                                        <option value="2"
                                                            @if (!empty($features)) {{ $features->rear_seat_headrest == 2 ? 'selected' : '' }} @endif>
                                                            Not Ok</option>
                                                    </select>
                                                </div>
                                            </th>
                                        </tr>

                                    </thead>

                                </table>
                            </div>
                            <div class="card-footer hstack gap-2">

                                <button type="submit" class="btn btn-success btn-sm w-100"> + Submit Comfort & Convenience
                                </button>

                            </div>
                            <br>

                            <div id="comfort_status" class="text-center fs-2">
                            </div>
                        </div>
                    </form>
                </div>
                <!--end card-->
                <div class="card mb-1 ribbon-box ribbon-fill ribbon-sm">
                    <div class="ribbon ribbon-info"><i class="ri-flashlight-fill"></i></div>

                    <div class="card-body">
                        <a class="d-flex align-items-center" data-bs-toggle="collapse" href="#leadDiscovered2"
                            role="button" aria-expanded="false" aria-controls="leadDiscovered2">

                            <div class="flex-grow-1 ms-3">
                                <h6 class="fs-14 mb-1 text-info">2 &nbsp; Interior </h6>
                            </div>
                        </a>
                    </div>
                    <form name="comfort" action="url('admin/submitcomfort')" id="interior_fomr">
                        @csrf()
                        <input type="hidden" name="lead_id" value="{{ $lead_id }}">


                        <div class="collapse border-top border-top-dashed" id="leadDiscovered2">
                            <div class="card-body">
                                <table class="table table-striped">
                                    <thead>

                                        <tr>
                                            <th scope="col">1 </th>
                                            <th scope="col">Air Conditioner

                                            </th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <select class="form-select" required name="air_conditioner"
                                                        id="inputGroupSelect01">
                                                        <option value="">Select Status</option>
                                                        <option value="1"
                                                            @if (!empty($features)) {{ $features->air_conditioner == 1 ? 'selected' : '' }} @endif>
                                                            Ok</option>
                                                        <option value="2"
                                                            @if (!empty($features)) {{ $features->air_conditioner == 2 ? 'selected' : '' }} @endif>
                                                            Not Ok</option>
                                                    </select>
                                                </div>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th scope="col">2</th>
                                            <th scope="col">Heater

                                            </th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <select class="form-select" required name="heater"
                                                        id="inputGroupSelect01">
                                                        <option value="">Select Status</option>
                                                        <option value="1"
                                                            @if (!empty($features)) {{ $features->heater == 1 ? 'selected' : '' }} @endif>
                                                            Ok</option>
                                                        <option value="2"
                                                            @if (!empty($features)) {{ $features->heater == 2 ? 'selected' : '' }} @endif>
                                                            Not Ok</option>
                                                    </select>
                                                </div>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th scope="col">3 </th>
                                            <th scope="col">Fabric Upholstery


                                            </th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <select class="form-select" required name="fabric_upholstery"
                                                        id="inputGroupSelect01">
                                                        <option value="">Select Status</option>
                                                        <option value="1"
                                                            @if (!empty($features)) {{ $features->fabric_upholstery == 1 ? 'selected' : '' }} @endif>
                                                            Ok</option>
                                                        <option value="2"
                                                            @if (!empty($features)) {{ $features->fabric_upholstery == 2 ? 'selected' : '' }} @endif>
                                                            Not Ok</option>
                                                    </select>
                                                </div>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th scope="col">4 </th>
                                            <th scope="col">Glove Compartment


                                            </th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <select class="form-select" required name="glove_compartment"
                                                        id="inputGroupSelect01">
                                                        <option value="">Select Status</option>
                                                        <option value="1"
                                                            @if (!empty($features)) {{ $features->glove_compartment == 1 ? 'selected' : '' }} @endif>
                                                            Ok</option>
                                                        <option value="2"
                                                            @if (!empty($features)) {{ $features->glove_compartment == 2 ? 'selected' : '' }} @endif>
                                                            Not Ok</option>
                                                    </select>
                                                </div>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th scope="col">5 </th>
                                            <th scope="col">Digital Clock


                                            </th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <select class="form-select" required name="digital_clock"
                                                        id="inputGroupSelect01">
                                                        <option value="">Select Status</option>
                                                        <option value="1"
                                                            @if (!empty($features)) {{ $features->digital_clock == 1 ? 'selected' : '' }} @endif>
                                                            Ok</option>
                                                        <option value="2"
                                                            @if (!empty($features)) {{ $features->digital_clock == 2 ? 'selected' : '' }} @endif>
                                                            Not Ok</option>
                                                    </select>
                                                </div>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th scope="col">6 </th>
                                            <th scope="col">Dual Tone Dashboard


                                            </th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <select class="form-select" required name="dual_tone_dashboard"
                                                        id="inputGroupSelect01">
                                                        <option value="">Select Status</option>
                                                        <option value="1"
                                                            @if (!empty($features)) {{ $features->dual_tone_dashboard == 1 ? 'selected' : '' }} @endif>
                                                            Ok</option>
                                                        <option value="2"
                                                            @if (!empty($features)) {{ $features->dual_tone_dashboard == 2 ? 'selected' : '' }} @endif>
                                                            Not Ok</option>
                                                    </select>
                                                </div>
                                            </th>
                                        </tr>
                                    </thead>
                                </table>

                            </div>
                            <div class="card-footer hstack gap-2">


                                <button class="btn btn-success btn-sm w-100"> + Submit Interior </button>

                            </div>
                            <br>
                            <div id="interior_status" class="text-center fs-2">
                            </div>
                        </div>
                    </form>
                </div>
                <!--end card-->
                <div class="card mb-1 ribbon-box ribbon-fill ribbon-sm">
                    <div class="ribbon ribbon-info"><i class="ri-flashlight-fill"></i></div>
                    <div class="card-body">
                        <a class="d-flex align-items-center" data-bs-toggle="collapse" href="#leadDiscovered3"
                            role="button" aria-expanded="false" aria-controls="leadDiscovered3">

                            <div class="flex-grow-1 ms-3">
                                <h6 class="fs-14 mb-1 text-info">3 &nbsp; Exterior </h6>
                            </div>
                        </a>
                    </div>
                    <div class="collapse border-top border-top-dashed " id="leadDiscovered3">
                        <div class="card-body">

                            <form name="comfort" action="url('admin/submitexterior')" id="exterior_form">
                                @csrf()
                                <input type="hidden" name="lead_id" value="{{ $lead_id }}">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th scope="col">1 </th>
                                            <th scope="col">Adjustable Head Lights</th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <select name="adjustable_head_lights" class="form-select" required
                                                        id="inputGroupSelect01">
                                                        <option value="">Select Status</option>
                                                        <option value="1"
                                                            @if (!empty($features)) {{ $features->adjustable_head_lights == 1 ? 'selected' : '' }} @endif>
                                                            Ok</option>
                                                        <option value="2"
                                                            @if (!empty($features)) {{ $features->adjustable_head_lights == 2 ? 'selected' : '' }} @endif>
                                                            Not Ok</option>
                                                    </select>
                                                </div>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th scope="col">2 </th>
                                            <th scope="col">Manually Adjustable Exterior Rear View Mirror</th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <select class="form-select" id="inputGroupSelect01" required
                                                        name="manually_adjustable_exterior_rear_view">
                                                        <option value="">Select Status</option>
                                                        <option value="1"
                                                            @if (!empty($features)) {{ $features->manually_adjustable_exterior_rear_view == 1 ? 'selected' : '' }} @endif>
                                                            Ok</option>
                                                        <option value="2"
                                                            @if (!empty($features)) {{ $features->manually_adjustable_exterior_rear_view == 2 ? 'selected' : '' }} @endif>
                                                            Not Ok</option>
                                                    </select>
                                                </div>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th scope="col">3</th>
                                            <th scope="col">Wheel Covers</th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <select class="form-select" id="inputGroupSelect01" required
                                                        name="wheel_covers">
                                                        <option value="">Select Status</option>
                                                        <option value="1"
                                                            @if (!empty($features)) {{ $features->wheel_covers == 1 ? 'selected' : '' }} @endif>
                                                            Ok</option>
                                                        <option value="2"
                                                            @if (!empty($features)) {{ $features->wheel_covers == 2 ? 'selected' : '' }} @endif>
                                                            Not Ok</option>
                                                    </select>
                                                </div>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th scope="col">4 </th>
                                            <th scope="col">Halogen Headlamps</th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <select class="form-select" id="inputGroupSelect01" required
                                                        name="halogen_headlamps">
                                                        <option value="">Select Status</option>
                                                        <option value="1"
                                                            @if (!empty($features)) {{ $features->halogen_headlamps == 1 ? 'selected' : '' }} @endif>
                                                            Ok</option>
                                                        <option value="2"
                                                            @if (!empty($features)) {{ $features->halogen_headlamps == 2 ? 'selected' : '' }} @endif>
                                                            Not Ok</option>
                                                    </select>
                                                </div>
                                            </th>
                                        </tr>


                                    </thead>

                                </table>
                        </div>
                        <div class="card-footer hstack gap-2">

                            <button class="btn btn-success btn-sm w-100"> + Submit Exterior </button>
                        </div>
                        <div id="exterior_status" class="text-center fs-2">
                        </div>
                    </div>
                </div>
                </form>
                <!--end card-->
                <div class="card mb-1 ribbon-box ribbon-fill ribbon-sm">
                    <div class="ribbon ribbon-info"><i class="ri-flashlight-fill"></i></div>

                    <div class="card-body ">
                        <a class="d-flex align-items-center" data-bs-toggle="collapse" href="#leadDiscovered4"
                            role="button" aria-expanded="false" aria-controls="leadDiscovered4">

                            <div class="flex-grow-1 ms-3">
                                <h6 class="fs-14 mb-1 text-info">4 &nbsp; Safety </h6>
                            </div>
                        </a>
                    </div>
                    <div class="collapse border-top border-top-dashed" id="leadDiscovered4">
                        <div class="card-body">
                            <form name="comfort" action="url('admin/submitsafety')" id="safety_form">
                                @csrf()
                                <input type="hidden" name="lead_id" value="{{ $lead_id }}">



                                <table class="table table-striped">
                                    <thead>

                                        <tr>
                                            <th scope="col">1 </th>
                                            <th scope="col">Child Safety Locks</th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <select class="form-select" name="child_safety_locks" required
                                                        id="inputGroupSelect01">
                                                        <option value="">Select Status</option>
                                                        <option value="1"
                                                            @if (!empty($features)) {{ $features->child_safety_locks == 1 ? 'selected' : '' }} @endif>
                                                            Ok</option>
                                                        <option value="2"
                                                            @if (!empty($features)) {{ $features->child_safety_locks == 2 ? 'selected' : '' }} @endif>
                                                            Not Ok</option>
                                                    </select>
                                                </div>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th scope="col">2</th>
                                            <th scope="col">Driver Air Bag</th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <select class="form-select" name="driver_air_bag" required
                                                        id="inputGroupSelect01">
                                                        <option value="">Select Status</option>
                                                        <option value="1"
                                                            @if (!empty($features)) {{ $features->driver_air_bag == 1 ? 'selected' : '' }} @endif>
                                                            Ok</option>
                                                        <option value="2"
                                                            @if (!empty($features)) {{ $features->driver_air_bag == 2 ? 'selected' : '' }} @endif>
                                                            Not Ok</option>
                                                    </select>
                                                </div>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th scope="col">3 </th>
                                            <th scope="col">Passenger Side Rear View Mirror</th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <select class="form-select" name="passenger_side_rear_view_mirror"
                                                        required id="inputGroupSelect01">
                                                        <option value="">Select Status</option>
                                                        <option value="1"
                                                            @if (!empty($features)) {{ $features->passenger_side_rear_view_mirror == 1 ? 'selected' : '' }} @endif>
                                                            Ok</option>
                                                        <option value="2"
                                                            @if (!empty($features)) {{ $features->passenger_side_rear_view_mirror == 2 ? 'selected' : '' }} @endif>
                                                            Not Ok</option>
                                                    </select>
                                                </div>
                                            </th>
                                        </tr>

                                        <tr>
                                            <th scope="col">4 </th>
                                            <th scope="col">Rear Seat Belts
                                            </th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <select class="form-select" name="rear_seat_belts" required
                                                        id="inputGroupSelect01">
                                                        <option value="">Select Status</option>
                                                        <option value="1"
                                                            @if (!empty($features)) {{ $features->passenger_side_rear_view_mirror == 1 ? 'selected' : '' }} @endif>
                                                            Ok</option>
                                                        <option value="2"
                                                            @if (!empty($features)) {{ $features->passenger_side_rear_view_mirror == 2 ? 'selected' : '' }} @endif>
                                                            Not Ok</option>
                                                    </select>
                                                </div>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th scope="col">5 </th>
                                            <th scope="col">Seat Belt Warning
                                            </th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <select class="form-select" name="seat_belt_warning" required
                                                        id="inputGroupSelect01">
                                                        <option value="">Select Status</option>
                                                        <option value="1"
                                                            @if (!empty($features)) {{ $features->seat_belt_warning == 1 ? 'selected' : '' }} @endif>
                                                            Ok</option>
                                                        <option value="2"
                                                            @if (!empty($features)) {{ $features->seat_belt_warning == 2 ? 'selected' : '' }} @endif>
                                                            Not Ok</option>
                                                    </select>
                                                </div>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th scope="col">6 </th>
                                            <th scope="col">Adjustable Seats
                                            </th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <select class="form-select" name="adjustable_seats" required
                                                        id="inputGroupSelect01">
                                                        <option value="">Select Status</option>
                                                        <option value="1"
                                                            @if (!empty($features)) {{ $features->adjustable_seats == 1 ? 'selected' : '' }} @endif>
                                                            Ok</option>
                                                        <option value="2"
                                                            @if (!empty($features)) {{ $features->adjustable_seats == 2 ? 'selected' : '' }} @endif>
                                                            Not Ok</option>
                                                    </select>
                                                </div>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th scope="col">7 </th>
                                            <th scope="col">Engine Immobilizer
                                            </th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <select class="form-select" name="engine_immobilzer" required
                                                        id="inputGroupSelect01">
                                                        <option value="">Select Status</option>
                                                        <option value="1"
                                                            @if (!empty($features)) {{ $features->engine_immobilzer == 1 ? 'selected' : '' }} @endif>
                                                            Ok</option>
                                                        <option value="2"
                                                            @if (!empty($features)) {{ $features->engine_immobilzer == 2 ? 'selected' : '' }} @endif>
                                                            Not Ok</option>
                                                    </select>
                                                </div>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th scope="col">8</th>
                                            <th scope="col">Crash Sensor
                                            </th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <select class="form-select" name="crash_sensor" required
                                                        id="inputGroupSelect01">
                                                        <option value="">Select Status</option>
                                                        <option value="1"
                                                            @if (!empty($features)) {{ $features->crash_sensor == 1 ? 'selected' : '' }} @endif>
                                                            Ok</option>
                                                        <option value="2"
                                                            @if (!empty($features)) {{ $features->crash_sensor == 2 ? 'selected' : '' }} @endif>
                                                            Not Ok</option>
                                                    </select>
                                                </div>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th scope="col">9</th>
                                            <th scope="col">Ebd
                                            </th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <select class="form-select" name="ebd" required
                                                        id="inputGroupSelect01">
                                                        <option value="">Select Status</option>
                                                        <option value="1"
                                                            @if (!empty($features)) {{ $features->ebd == 1 ? 'selected' : '' }} @endif>
                                                            Ok</option>
                                                        <option value="2"
                                                            @if (!empty($features)) {{ $features->ebd == 2 ? 'selected' : '' }} @endif>
                                                            Not Ok</option>
                                                    </select>
                                                </div>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th scope="col">10</th>
                                            <th scope="col">Speed Alert
                                            </th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <select class="form-select" name="speed_alert" required
                                                        id="inputGroupSelect01">
                                                        <option value="">Select Status</option>
                                                        <option value="1"
                                                            @if (!empty($features)) {{ $features->speed_alert == 1 ? 'selected' : '' }} @endif>
                                                            Ok</option>
                                                        <option value="2"
                                                            @if (!empty($features)) {{ $features->speed_alert == 2 ? 'selected' : '' }} @endif>
                                                            Not Ok</option>
                                                    </select>
                                                </div>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th scope="col">13</th>
                                            <th scope="col">No Of Airbags
                                            </th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <select class="form-select" name="no_of_airbags" required
                                                        id="inputGroupSelect01">
                                                        <option value="">Select Status</option>
                                                        <option value="1"
                                                            @if (!empty($features)) {{ $features->no_of_airbags == 1 ? 'selected' : '' }} @endif>
                                                            Ok</option>
                                                        <option value="2"
                                                            @if (!empty($features)) {{ $features->no_of_airbags == 2 ? 'selected' : '' }} @endif>
                                                            Not Ok</option>
                                                    </select>
                                                </div>
                                            </th>
                                        </tr>

                                    </thead>

                                </table>



                        </div>
                        <div class="card-footer hstack gap-2">
                            <button type="submit" class="btn btn-success btn-sm w-100">
                                Submit Safety</button>



                        </div>
                        <div id="safety_status" class="text-center fs-2">
                        </div>
                    </div>
                </div>
                </form>
                <!--end card-->
            </div>
        </div>
        <!--end col-->

        <div class="col">
            <div class="card">
                <a class="card-body bg-success-subtle" data-bs-toggle="collapse" href="#contactInitiated" role="button"
                    aria-expanded="true" aria-controls="contactInitiated">
                    <h5 class="card-title text-uppercase fw-semibold mb-1 fs-15">Specifications</h5>
                </a>
            </div>
            <!--end card-->
            <div class="collapse " id="contactInitiated" style="">
                <div class="card mb-1 ribbon-box ribbon-fill ribbon-sm">
                    <div class="ribbon ribbon-info"><i class="ri-flashlight-fill"></i></div>
                    <div class="card-body">
                        <a class="d-flex align-items-center" data-bs-toggle="collapse" href="#contactInitiated1"
                            role="button" aria-expanded="false" aria-controls="contactInitiated1">

                            <div class="flex-grow-1 ms-3">
                                <h6 class="fs-14 mb-1">Engine and Transmission </h6>
                            </div>
                        </a>
                    </div>
                    <div class="collapse border-top border-top-dashed" id="contactInitiated1">
                        <div class="card-body">
                            <form name="engineandtransmission" action="url('admin/submitengineandtransmission')"
                                id="enginesubmit">
                                @csrf()
                                <input type="hidden" name="lead_id" value="{{ $lead_id }}">



                                <table class="table table-striped">
                                    <thead>

                                        <tr>
                                            <th scope="col">1 </th>
                                            <th scope="col">Engine Type</th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <input type="text"class="form-control" name="engine_type"  value="@if (!empty($specification)) {{$specification->engine_type }}@endif" required
                                                        placeholder="Kappa VTVT Petrol Engin">
                                                </div>
                                            </th>
                                        </tr>

                                        <tr>
                                            <th scope="col">2 </th>
                                            <th scope="col">Displacement</th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <input type="text"class="form-control" name="displacement" value="@if (!empty($specification)) {{$specification->displacement }}@endif"
                                                        required
                                                        placeholder="1197">
                                                </div>
                                            </th>
                                        </tr>

                                        <tr>
                                            <th scope="col">3 </th>
                                            <th scope="col">No of Cylinder
                                            </th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <input type="text" value="@if (!empty($specification)) {{$specification->cylinder }}@endif"class="form-control" name="cylinder" required
                                                        placeholder="4">
                                                </div>
                                            </th>
                                        </tr>






                                        <tr>
                                            <th scope="col">4 </th>
                                            <th scope="col">Turbo Charger



                                            </th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <input type="text" value="@if (!empty($specification)) {{$specification->turbo_charger }}@endif"class="form-control" name="turbo_charger"
                                                        required placeholder="yes or no">
                                                </div>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th scope="col">5 </th>
                                            <th scope="col">Super Charger



                                            </th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <input type="text" value="@if (!empty($specification)) {{$specification->super_charger }}@endif"class="form-control" name="super_charger"
                                                        required placeholder="yes or no">
                                                </div>
                                            </th>
                                        </tr>



                                    </thead>

                                </table>




                        </div>
                        <div class="card-footer hstack gap-2">
                            <button type="submit" class="btn btn-success btn-sm w-100"> + &nbsp;
                                Submit Engine and Transmission</button>

                        </div>
                        <div id="engine_status" class="text-center fs-2">
                        </div>
                    </div>
                    </form>
                </div>
                <!--end card-->
                <div class="card mb-1 ribbon-box ribbon-fill ribbon-sm">
                    <div class="ribbon ribbon-info"><i class="ri-flashlight-fill"></i></div>

                    <div class="card-body">
                        <a class="d-flex align-items-center" data-bs-toggle="collapse" href="#contactInitiated2"
                            role="button" aria-expanded="false" aria-controls="contactInitiated2">

                            <div class="flex-grow-1 ms-3">
                                <h6 class="fs-14 mb-1">Dimensions & Capacity </h6>
                            </div>
                        </a>
                    </div>
                    <div class="collapse border-top border-top-dashed" id="contactInitiated2">
                        <div class="card-body">


                            <form name="comfort" action="url('admin/submitdimension')" id="submit_dimension">
                                @csrf()
                                <input type="hidden" name="lead_id" value="{{ $lead_id }}">



                                <table class="table table-striped">
                                    <thead>

                                        <tr>
                                            <th scope="col">1 </th>
                                            <th scope="col">length</th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <input type="text" value="@if (!empty($specification)) {{$specification->length }}@endif" class="form-control" required name="length"
                                                        placeholder="2425mm">
                                                </div>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th scope="col">2 </th>
                                            <th scope="col">Width</th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <input type="text" value="@if (!empty($specification)) {{$specification->width }}@endif"class="form-control" required name="width"
                                                        placeholder="2425mm">
                                                </div>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th scope="col">3 </th>
                                            <th scope="col">Height</th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <input type="text" value="@if (!empty($specification)) {{$specification->height }}@endif"class="form-control" required name="height"
                                                        placeholder="1520mm">
                                                </div>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th scope="col">4</th>
                                            <th scope="col">Wheel Base
                                            </th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <input type="text" value="@if (!empty($specification)) {{$specification->wheel_base }}@endif"class="form-control" required name="wheel_base"
                                                        placeholder="2425mm">
                                                </div>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th scope="col">5 </th>
                                            <th scope="col">Front Tread
                                            </th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <input type="text" value="@if (!empty($specification)) {{$specification->front_tread }}@endif"class="form-control" required name="front_tread"
                                                        placeholder="1479mm">
                                                </div>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th scope="col">6 </th>
                                            <th scope="col">Rear Tread

                                            </th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <input type="text" value="@if (!empty($specification)) {{$specification->rear_tread }}@endif"class="form-control" required name="rear_tread"
                                                        placeholder="1493mm">
                                                </div>
                                            </th>
                                        </tr>

                                        <tr>
                                            <th scope="col">7 </th>
                                            <th scope="col">Kerb Weight


                                            </th>
                                            <th scope="col">
                                                <div class="input-group">
                                                    <input type="text" value="@if (!empty($specification)) {{$specification->kerb_weight }}@endif" required class="form-control"  required name="kerb_weight"
                                                        placeholder="935kg">
                                                </div>
                                            </th>
                                        </tr>
                                        





                                    </thead>

                                </table>

                                <div class="card-footer hstack gap-2">
                                    <button class="btn btn-success btn-sm w-100">+
                                        Submit</button>

                                </div>
                                <div id="dimensionstatus" class="text-center fs-2">
                                </div>
                        </div>
                        </form
                    </div>
                    <!--end card-->
                    <div class="card mb-1">
                        <div class="card-body">
                            <a class="d-flex align-items-center" data-bs-toggle="collapse" href="#contactInitiated3"
                                role="button" aria-expanded="false" aria-controls="contactInitiated3">
                              
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="fs-14 mb-1">Miscellaneous</h6>
                                </div>
                            </a>
                        </div>
                        <div class="collapse border-top border-top-dashed" id="contactInitiated3">
                            <div class="card-body">
                               
                                <form name="comfort" action="url('admin/submitdimension')" id="misinieus">
                                    @csrf()
                                    <input type="hidden" name="lead_id" value="{{ $lead_id }}">
    
    
    
                                    <table class="table table-striped">
                                        <thead>
    
                                            <tr>
                                                <th scope="col">1 </th>
                                                <th scope="col">Gear Box</th>
                                                <th scope="col">
                                                    <div class="input-group">
                                                        <input type="text" value="@if(!empty($specification)) {{$specification->gear_box}}@endif"class="form-control" required name="gear_box"
                                                            placeholder="5 Speed">
                                                    </div>
                                                </th>
                                            </tr>
                                            <tr>
                                                <th scope="col">2 </th>
                                                <th scope="col">Seating Capacity
                                                </th>
                                                <th scope="col">
                                                    <div class="input-group">
                                                        <input type="text" value="@if (!empty($specification)) {{$specification->seatin_capacity }}@endif"class="form-control" required name="seatin_capacity"
                                                            placeholder="5">
                                                    </div>
                                                </th>
                                            </tr>
                                            <tr>
                                                <th scope="col">3 </th>
                                                <th scope="col">Front Brake Type
                                                </th>
                                                <th scope="col">
                                                    <div class="input-group">
                                                        <input type="text" value="@if(!empty($specification)) {{$specification->front_break_type }}@endif"class="form-control" required name="front_break_type"
                                                            placeholder="Disc">
                                                    </div>
                                                </th>
                                            </tr>
                                            <tr>
                                                <th scope="col">4</th>
                                                <th scope="col">Doors
                                                </th>
                                                <th scope="col">
                                                    <div class="input-group">
                                                        <input type="text" value="@if (!empty($specification)) {{$specification->doors }}@endif" class="form-control" required name="doors"
                                                            placeholder="5">
                                                    </div>
                                                </th>
                                            </tr>
                                            
                                            
    
    
    
    
    
                                        </thead>
    
                                    </table>
    
                                  
                            </div>
                            <div class="card-footer hstack gap-2">
                                <button class="btn btn-success btn-sm w-100">+
                                    Submit Miscellaneous </button>

                            </div>
                            <div id="misinieusstatus" class="text-center fs-2">
                            </div>
                        </div>
                    </div>
                   
                </div>
            </div>
            <!--end col-->

          
        </div>
        <script>
            $(document).on('submit', '#comfortform', function(ev) {
                $('.error').html('');

                ev.preventDefault(); // Prevent browers default submit.
                var formData = new FormData(this);
                var error = false;

                if (error == false) {
                    $.ajax({
                        url: "{{ url('admin/submitcomfort') }} ",
                        type: 'post',
                        data: formData,
                        cache: false,
                        contentType: false,
                        processData: false,

                        success: function(result) {
                            if (result.code == 200) {
                                $('#comfort_status').css('color', 'green');
                                $('#comfort_status').html(result.message);
                            } else {

                                $('#comfort_status').css('color', 'red');
                                $('#comfort_status').html(result.message);
                            }
                        },

                    })
                }
            })
            $(document).on('submit', '#interior_fomr', function(ev) {
                $('.error').html('');

                ev.preventDefault(); // Prevent browers default submit.
                var formData = new FormData(this);
                var error = false;

                if (error == false) {
                    $.ajax({
                        url: "{{ url('admin/submitinterior') }} ",
                        type: 'post',
                        data: formData,
                        cache: false,
                        contentType: false,
                        processData: false,

                        success: function(result) {
                            if (result.code == 200) {
                                $('#interior_status').css('color', 'green');
                                $('#interior_status').html(result.message);
                            } else {

                                $('#interior_status').css('color', 'red');
                                $('#interior_status').html(result.message);
                            }
                        },

                    })
                }
            })
            $(document).on('submit', '#exterior_form', function(ev) {
                $('.error').html('');

                ev.preventDefault(); // Prevent browers default submit.
                var formData = new FormData(this);
                var error = false;

                if (error == false) {
                    $.ajax({
                        url: "{{ url('admin/submitexterior') }} ",
                        type: 'post',
                        data: formData,
                        cache: false,
                        contentType: false,
                        processData: false,

                        success: function(result) {
                            if (result.code == 200) {
                                $('#exterior_status').css('color', 'green');
                                $('#exterior_status').html(result.message);
                            } else {

                                $('#exterior_status').css('color', 'red');
                                $('#exterior_status').html(result.message);
                            }
                        },

                    })
                }
            })
            $(document).on('submit', '#safety_form', function(ev) {
                $('.error').html('');

                ev.preventDefault(); // Prevent browers default submit.
                var formData = new FormData(this);
                var error = false;

                if (error == false) {
                    $.ajax({
                        url: "{{ url('admin/submitsafety') }} ",
                        type: 'post',
                        data: formData,
                        cache: false,
                        contentType: false,
                        processData: false,

                        success: function(result) {
                            if (result.code == 200) {
                                $('#safety_status').css('color', 'green');
                                $('#safety_status').html(result.message);
                            } else {

                                $('#safety_status').css('color', 'red');
                                $('#safety_status').html(result.message);
                            }
                        },

                    })
                }
            })
            $(document).on('submit', '#enginesubmit', function(ev) {
                $('.error').html('');

                ev.preventDefault(); // Prevent browers default submit.
                var formData = new FormData(this);
                var error = false;

                if (error == false) {
                    $.ajax({
                        url: "{{ url('admin/submitengineandtransmission') }} ",
                        type: 'post',
                        data: formData,
                        cache: false,
                        contentType: false,
                        processData: false,

                        success: function(result) {
                            if (result.code == 200) {
                                $('#engine_status').css('color', 'green');
                                $('#engine_status').html(result.message);
                            } else {

                                $('#engine_status').css('color', 'red');
                                $('#engine_status').html(result.message);
                            }
                        },

                    })
                }
            })
            $(document).on('submit', '#submit_dimension', function(ev) {
                $('.error').html('');

                ev.preventDefault(); // Prevent browers default submit.
                var formData = new FormData(this);
                var error = false;

                if (error == false) {
                    $.ajax({
                        url: "{{ url('admin/submit-dimension') }} ",
                        type: 'post',
                        data: formData,
                        cache: false,
                        contentType: false,
                        processData: false,

                        success: function(result) {
                            if (result.code == 200) {
                                $('#dimensionstatus').css('color', 'green');
                                $('#dimensionstatus').html(result.message);
                            } else {

                                $('#dimensionstatus').css('color', 'red');
                                $('#dimensionstatus').html(result.message);
                            }
                        },

                    })
                }
            })
            $(document).on('submit', '#misinieus', function(ev) {
                $('.error').html('');

                ev.preventDefault(); // Prevent browers default submit.
                var formData = new FormData(this);
                var error = false;

                if (error == false) {
                    $.ajax({
                        url: "{{ url('admin/misinieus') }} ",
                        type: 'post',
                        data: formData,
                        cache: false,
                        contentType: false,
                        processData: false,

                        success: function(result) {
                            if (result.code == 200) {
                                $('#misinieusstatus').css('color', 'green');
                                $('#misinieusstatus').html(result.message);
                            } else {

                                $('#misinieusstatus').css('color', 'red');
                                $('#misinieusstatus').html(result.message);
                            }
                        },

                    })
                }
            })
        </script>



    @endsection()
