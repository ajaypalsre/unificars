@extends('admin.layout')

@section('content')

<div class="row">
<style>
        table>thead>tr>th {
            padding: 8px; 
        }
    </style>
<!-- end col -->

<div class="col-xl-8">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title mb-0">Inspection List</h4>
        </div><!-- end card header -->
        <div class="card-body form-steps">
            <form action="#">
                <!-- <div class="text-center pt-3 pb-4 mb-1">
                    <img src="assets/logo/logo.png" alt="" width="200" height="">
                </div> -->
                <div class="step-arrow-nav mb-4">

                    <ul class="nav nav-pills custom-nav nav-justified" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="steparrow-gen-info-tab"
                                data-bs-toggle="pill" data-bs-target="#steparrow-gen-info"
                                type="button" role="tab" aria-controls="steparrow-gen-info"
                                aria-selected="true">Fluid Level</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link " id="steparrow-description-info-tab"
                                data-bs-toggle="pill"
                                data-bs-target="#steparrow-description-info" type="button"
                                role="tab" aria-controls="steparrow-description-info"
                                aria-selected="false">Lights</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-experience-tab"
                                data-bs-toggle="pill" data-bs-target="#pills-experience"
                                type="button" role="tab" aria-controls="pills-experience"
                                aria-selected="false">Adjustments</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pedals-tab" data-bs-toggle="pill"
                                data-bs-target="#pedals" type="button" role="tab"
                                aria-controls="pedals" aria-selected="false">Pedals</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tyers-tab" data-bs-toggle="pill"
                                data-bs-target="#tyers" type="button" role="tab"
                                aria-controls="tyers" aria-selected="false">Tyres</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="others-tab" data-bs-toggle="pill"
                                data-bs-target="#others" type="button" role="tab"
                                aria-controls="others" aria-selected="false">others</button>
                        </li>
                    </ul>
                </div>


                <div class="tab-content">
                    <!-- Fuild -->
                    <div class="tab-pane fade  show active" id="steparrow-gen-info"
                        role="tabpanel" aria-labelledby="steparrow-gen-info-tab">
                        <div>
                            <p class="text-muted">
                                <b>The following fluid level is within manufacturers'
                                    specifications:</b>
                            </p>
                            <hr>

                            <div class="row ">
                                <table class="pl-3">
                                    <thead>
                                        <tr>
                                            <th> (a) Engine oil level</th>
                                            <th> <input type="checkbox" name="engine_oil_level"
                                                    id="">&nbsp;Yes&nbsp;&nbsp;
                                                <input type="checkbox" name="engine_oil_level"
                                                    id="">&nbsp;No
                                            </th>
                                        </tr>
                                    </thead>
                                    <thead>

                                        <tr class="mt-2">
                                            <th> (b) Brake fluid level</th>
                                            <th> <input type="checkbox" name="brake_fluid_level"
                                                    id="">&nbsp;Yes&nbsp;&nbsp;
                                                <input type="checkbox" name="brake_fluid_level"
                                                    id="">&nbsp;No
                                            </th>
                                        </tr>
                                    </thead>
                                    <thead>

                                        <tr class="mt-2">
                                            <th>(c) Radiator fluid level</th>
                                            <th> <input type="checkbox"
                                                    name="radiator_fluid_level"
                                                    id="">&nbsp;Yes&nbsp;&nbsp;
                                                <input type="checkbox"
                                                    name="radiator_fluid_level" id="">&nbsp;No
                                            </th>
                                        </tr>
                                    </thead>
                                    <thead>

                                        <tr class="mt-2">
                                            <th>(d) Battery water level</th>
                                            <th> <input type="checkbox"
                                                    name="battery_water_level"
                                                    id="">&nbsp;Yes&nbsp;&nbsp;
                                                <input type="checkbox"
                                                    name="battery_water_level" id="">&nbsp;No
                                            </th>
                                        </tr>
                                    </thead>
                                    <thead>

                                        <tr class="mt-2">
                                            <th>(e) Window washer water level</th>
                                            <th> <input type="checkbox"
                                                    name="window_water_level"
                                                    id="">&nbsp;Yes&nbsp;&nbsp;
                                                <input type="checkbox" name="window_water_level"
                                                    id="">&nbsp;No
                                            </th>
                                        </tr>
                                    </thead>
                                    <thead>

                                        <tr class="mt-2">
                                            <th>(f) Fuel level</th>
                                            <th> <input type="checkbox" name="fuel_level"
                                                    id="">&nbsp;Yes&nbsp;&nbsp;
                                                <input type="checkbox" name="fuel_level"
                                                    id="">&nbsp;No
                                            </th>
                                        </tr>
                                    </thead>
                                    <thead>

                                        <tr class="mt-2">
                                            <th>(g) Windscreen washer level</th>
                                            <th> <input type="checkbox"
                                                    name="winscreen_washer_level"
                                                    id="">&nbsp;Yes&nbsp;&nbsp;
                                                <input type="checkbox"
                                                    name="winscreen_washer_level" id="">&nbsp;No
                                            </th>
                                        </tr>
                                    </thead>
                                </table>








                            </div>

                        </div>
                        <div class="d-flex align-items-start gap-3 mt-4">
                            <button type="button"
                                class="btn btn-success btn-label right ms-auto nexttab nexttab"
                                data-nexttab="steparrow-description-info-tab">➡</button>
                        </div>
                    </div>
                    <!-- end tab pane -->
                    <!-- Light -->
                    <div class="tab-pane fade" id="steparrow-description-info" role="tabpanel"
                        aria-labelledby="steparrow-description-info-tab">
                        <p class="text-muted">
                            <b>The following lights are in good working condition:</b>
                        </p>
                        <hr>

                        <div class="row">
                            <table class="pl-3">
                                <thead>
                                    <tr>
                                        <th> (a) Headlights (high beam)</th>
                                        <th> <input type="checkbox" name="headlight_high_beam"
                                                id="">&nbsp;Yes&nbsp;&nbsp;
                                            <input type="checkbox" name="headlight_high_beam"
                                                id="">&nbsp;No
                                        </th>
                                    </tr>
                                </thead>
                                <thead>

                                    <tr class="mt-2">
                                        <th> (b) Headlights (low beam)l</th>
                                        <th> <input type="checkbox" name="headlight_low_beam"
                                                id="">&nbsp;Yes&nbsp;&nbsp;
                                            <input type="checkbox" name="headlight_low_beam"
                                                id="">&nbsp;No
                                        </th>
                                    </tr>
                                </thead>
                                <thead>

                                    <tr class="mt-2">
                                        <th>(c) Licence plate</th>
                                        <th> <input type="checkbox" name="licence_plate"
                                                id="">&nbsp;Yes&nbsp;&nbsp;
                                            <input type="checkbox" name="licence_plate"
                                                id="">&nbsp;No
                                        </th>
                                    </tr>
                                </thead>
                                <thead>

                                    <tr class="mt-2">
                                        <th>(d) Reverse</th>
                                        <th> <input type="checkbox" name="reverse"
                                                id="">&nbsp;Yes&nbsp;&nbsp;
                                            <input type="checkbox" name="reverse" id="">&nbsp;No
                                        </th>
                                    </tr>
                                </thead>
                                <thead>

                                    <tr class="mt-2">
                                        <th>(e) Cabin interior</th>
                                        <th> <input type="checkbox" name="cabin_interiors"
                                                id="">&nbsp;Yes&nbsp;&nbsp;
                                            <input type="checkbox" name="cabin_interiors"
                                                id="">&nbsp;No
                                        </th>
                                    </tr>
                                </thead>
                                <thead>

                                    <tr class="mt-2">
                                        <th>(f) Brake indicator</th>
                                        <th> <input type="checkbox" name="brake_indicator"
                                                id="">&nbsp;Yes&nbsp;&nbsp;
                                            <input type="checkbox" name="brake_indicator"
                                                id="">&nbsp;No
                                        </th>
                                    </tr>
                                </thead>
                                <thead>

                                    <tr class="mt-2">
                                        <th>(g) Hazard lights</th>
                                        <th> <input type="checkbox" name="hazard_lights"
                                                id="">&nbsp;Yes&nbsp;&nbsp;
                                            <input type="checkbox" name="hazard_lights"
                                                id="">&nbsp;No
                                        </th>
                                    </tr>
                                </thead>
                                <thead>

                                    <tr class="mt-2">
                                        <th>(h) Indicator turn signals</th>
                                        <th> <input type="checkbox"
                                                name="indiactor_turn_signals"
                                                id="">&nbsp;Yes&nbsp;&nbsp;
                                            <input type="checkbox" name="indiactor_turn_signals"
                                                id="">&nbsp;No
                                        </th>
                                    </tr>
                                </thead>
                            </table>

                        </div>
                        <div class="d-flex align-items-start gap-3 mt-4">
                            <button type="button" class="btn btn-light btn-label previestab"
                                data-previous="steparrow-gen-info-tab"><i
                                    class="ri-arrow-left-line label-icon align-middle fs-16 me-2"></i>
                                Back </button>
                            <button type="button"
                                class="btn btn-success btn-label right ms-auto nexttab nexttab"
                                data-nexttab="pills-experience-tab">➡</button>
                        </div>
                    </div>
                    <!-- end tab pane -->
                    <!-- Adjustment -->

                    <div class="tab-pane fade" id="pills-experience" role="tabpanel">
                        <p class="text-muted">
                            <b>Adjustments to suit driver's view</b>
                        </p>
                        <hr>
                        

                        <div class="row">
                            <table class="pl-3">
                                <thead>
                                    <tr>
                                        <th> (a)  Driver seat</th>
                                        <th> <input type="checkbox" name="driver_seat"
                                                id="">&nbsp;Yes&nbsp;&nbsp;
                                            <input type="checkbox" name="driver_seat" id="">&nbsp;No
                                        </th>
                                    </tr>
                                </thead>
                                <thead>

                                    <tr class="mt-2">
                                        <th> (b) Rear view mirror </th>
                                        <th> <input type="checkbox" name="rear_view_mirror"
                                                id="">&nbsp;Yes&nbsp;&nbsp;
                                            <input type="checkbox" name="rear_view_mirror" id="">&nbsp;No
                                        </th>
                                    </tr>
                                </thead>
                                <thead>

                                    <tr class="mt-2">
                                        <th>(c) Side mirrors</th>
                                        <th> <input type="checkbox" value="1" name="side_mirror"
                                                id="">&nbsp;Yes&nbsp;&nbsp;
                                            <input type="checkbox" value="0"  name="side_mirror" id="">&nbsp;No
                                        </th>
                                    </tr>
                                </thead>
                               
                            </table>

                           
                           

                            <div class="d-flex align-items-start gap-3 mt-4">
                                <button type="button" class="btn btn-light btn-label previestab"
                                    data-previous="steparrow-description-info-tab"><i
                                        class="ri-arrow-left-line label-icon align-middle fs-16 me-2"></i>
                                    Back </button>
                                <button type="button"
                                    class="btn btn-success btn-label right ms-auto nexttab nexttab"
                                    data-nexttab="pedals-tab">➡</button>
                            </div>








                            <!-- <div class="avatar-md mt-5 mb-4 mx-auto">
                                <div
                                    class="avatar-title bg-light text-success display-4 rounded-circle">
                                    <i class="ri-checkbox-circle-fill"></i>
                                </div>
                            </div>
                            <h5>Well Done !</h5>
                            <p class="text-muted">You have Successfully Signed Up</p> -->
                        </div>
                    </div>
                    <!-- Pedals -->
                    <div class="tab-pane fade" id="pedals" role="tabpanel"
                        aria-labelledby="pedals-tab">
                        <p class="text-muted">
                            <!-- <b>The following lights are in good working condition:</b> -->
                        </p>
                        <hr>

                        <div class="row">
                            <table class="pl-3">
                                <thead>
                                    <tr>
                                        <th> (a) Foot brake is able to hold and stop the vehicle smoothly.</th>
                                        <th> <input type="checkbox" name="foot_break_smooth"
                                                id="">&nbsp;Yes&nbsp;&nbsp;
                                            <input type="checkbox" name="foot_break_smooth" id="">&nbsp;No
                                        </th>
                                    </tr>
                                </thead>
                                <thead>

                                    <tr class="mt-2">
                                        <th> (b)Parking brake is able to hold vehicle when parked </th>
                                        <th> <input type="checkbox" name="parking_brake"
                                                id="">&nbsp;Yes&nbsp;&nbsp;
                                            <input type="checkbox" name="parking_brake" id="">&nbsp;No
                                        </th>
                                    </tr>
                                </thead>
                                <thead>

                                    <tr class="mt-2">
                                        <th>(c) Clutch and gearshift shift smoothly without jerking</th>
                                        <th> <input type="checkbox" value="1" name="clutch_gearshift"
                                                id="">&nbsp;Yes&nbsp;&nbsp;
                                            <input type="checkbox" value="0"  name="clutch_gearshift" id="">&nbsp;No
                                        </th>
                                    </tr>
                                </thead>
                               
                            </table>
                            
                            
                        





                        </div>
                        <div class="d-flex align-items-start gap-3 mt-4">
                            <button type="button" class="btn btn-light btn-label previestab"
                                data-previous="pills-experience-tab"><i
                                    class="ri-arrow-left-line label-icon align-middle fs-16 me-2"></i>
                                Back </button>
                            <button type="button"
                                class="btn btn-success btn-label right ms-auto nexttab nexttab"
                                data-nexttab="tyers-tab">➡</button>
                        </div>
                    </div>
                    <!-- Tyres -->
                    <div class="tab-pane fade" id="tyers" role="tabpanel"
                        aria-labelledby="tyres-tab">
                        <p class="text-muted">
                            <!-- <b>The following lights are in good working condition:</b> -->
                        </p>
                        <hr>

                        <div class="row">
                            <table class="pl-3">
                                <thead>
                                    <tr>
                                        <th> (a) Tyres are inflated and free of excessive wear or damage.</th>
                                        <th> <input type="checkbox"  value="1"  name="inflated_tyers"
                                                id="">&nbsp;Yes&nbsp;&nbsp;
                                            <input type="checkbox"  value="0"  name="inflated_tyers" id="">&nbsp;No
                                        </th>
                                    </tr>
                                </thead>
                                <thead>

                                    <tr class="mt-2">
                                        <th>(b)Tyre nuts are tight. </th>
                                        <th> <input type="checkbox" name="tight_nuts"
                                                id="">&nbsp;Yes&nbsp;&nbsp;
                                            <input type="checkbox" name="tight_nuts" id="">&nbsp;No
                                        </th>
                                    </tr>
                                </thead>
                                <thead>

                                    <tr class="mt-2">
                                        <th>(c)  Tyres have adequate thread.</th>
                                        <th> <input type="checkbox" value="1" name="tyers_thread"
                                                id="">&nbsp;Yes&nbsp;&nbsp;
                                            <input type="checkbox" value="0"  name="tyers_thread" id="">&nbsp;No
                                        </th>
                                    </tr>
                                </thead>
                                <thead>

                                    <tr class="mt-2">
                                        <th>(d) Ensure spare tyre is inflated and has no visible cracks.</th>
                                        <th> <input type="checkbox" value="1" name="no_visible_cracks"
                                                id="">&nbsp;Yes&nbsp;&nbsp;
                                            <input type="checkbox" value="0"  name="no_visible_cracks" id="">&nbsp;No
                                        </th>
                                    </tr>
                                </thead>
                               
                            </table>
                            
                           

                          




                        </div>
                        <div class="d-flex align-items-start gap-3 mt-4">
                            <button type="button" class="btn btn-light btn-label previestab"
                                data-previous="pedals-tab"><i
                                    class="ri-arrow-left-line label-icon align-middle fs-16 me-2"></i>
                                Back </button>
                            <button type="button"
                                class="btn btn-success btn-label right ms-auto nexttab nexttab"
                                data-nexttab="others-tab">➡</button>
                        </div>
                    </div>

                    <!-- Others -->
                    <div class="tab-pane fade" id="others" role="tabpanel"
                        aria-labelledby="others-tab">
                        <p class="text-muted">
                            <!-- <b>The following lights are in good working condition:</b> -->
                        </p>
                        <hr>

                        <div class="row">
                            <table class="pl-3">

                            <thead>
                                <tr>
                                    <th> (a) Seat belts are working and free of damage.</th>
                                    <th> <input type="checkbox"  value="1"  name="seats_belts"
                                            id="">&nbsp;Yes&nbsp;&nbsp;
                                        <input type="checkbox"  value="0"  name="seats_belts" id="">&nbsp;No
                                    </th>
                                </tr>
                            </thead>
                            <thead>

                                <tr class="mt-2">
                                    <th>(b)Mirrors are clean and no visible damages.</th>
                                    <th> <input type="checkbox" name="clear_mirros"
                                            id="">&nbsp;Yes&nbsp;&nbsp;
                                        <input type="checkbox" name="clear_mirros" id="">&nbsp;No
                                    </th>
                                </tr>
                            </thead>
                            <thead>

                                <tr class="mt-2">
                                    <th>(c) Doors and door locks operate correctly.</th>
                                    <th> <input type="checkbox" value="1" name="door_locks"
                                            id="">&nbsp;Yes&nbsp;&nbsp;
                                        <input type="checkbox" value="0"  name="door_locks" id="">&nbsp;No
                                    </th>
                                </tr>
                            </thead>
                            <thead>

                                <tr class="mt-2">
                                    <th>(d) Dash control panel are fully operational (i.e., all
                                        lights and dashes).</th>
                                    <th> <input type="checkbox" value="1" name="dash_control_pannel"
                                            id="">&nbsp;Yes&nbsp;&nbsp;
                                        <input type="checkbox" value="0"  name="dash_control_pannel" id="">&nbsp;No
                                    </th>
                                </tr>
                            </thead>
                            <thead>

                                <tr class="mt-2">
                                    <th>(e) Steering wheel moves smoothly</th>
                                    <th> <input type="checkbox" value="1" name="steer_wheels"
                                            id="">&nbsp;Yes&nbsp;&nbsp;
                                        <input type="checkbox" value="0"  name="steer_wheels" id="">&nbsp;No
                                    </th>
                                </tr>
                            </thead>
                            <thead>

                                <tr class="mt-2">
                                    <th>(f) Horn is loud and clear.</th>
                                    <th> <input type="checkbox" value="1" name="horn"
                                            id="">&nbsp;Yes&nbsp;&nbsp;
                                        <input type="checkbox" value="0"  name="horn" id="">&nbsp;No
                                    </th>
                                </tr>
                            </thead>
                            <thead>

                                <tr class="mt-2">
                                    <th>(f) Horn is loud and clear.</th>
                                    <th> <input type="checkbox" value="1" name="horn"
                                            id="">&nbsp;Yes&nbsp;&nbsp;
                                        <input type="checkbox" value="0"  name="horn" id="">&nbsp;No
                                    </th>
                                </tr>
                            </thead>
                            <thead>

                                <tr class="mt-2">
                                    <th>(g)  Hydraulic systems are operating smoothly (i.e., no
                                        visible leaks and systems).</th>
                                    <th> <input type="checkbox" value="1" name="hydraulic"
                                            id="">&nbsp;Yes&nbsp;&nbsp;
                                        <input type="checkbox" value="0"  name="hydraulic" id="">&nbsp;No
                                    </th>
                                </tr>
                            </thead>
                            <thead>

                                <tr class="mt-2">
                                    <th>(h) All loads (if any) are secured.</th>
                                    <th> <input type="checkbox" value="1" name="all_loads"
                                            id="">&nbsp;Yes&nbsp;&nbsp;
                                        <input type="checkbox" value="0"  name="all_loads" id="">&nbsp;No
                                    </th>
                                </tr>
                            </thead>
                            <thead>

                                <tr class="mt-2">
                                    <th>(i) Reverse warning buzzer is working.</th>
                                    <th> <input type="checkbox" value="1" name="reverse_warning"
                                            id="">&nbsp;Yes&nbsp;&nbsp;
                                        <input type="checkbox" value="0"  name="reverse_warning" id="">&nbsp;No
                                    </th>
                                </tr>
                            </thead>
                           
                        </table>
                           
                           
                         
                           
                            
                            
                         





                        </div>
                        <div class="d-flex align-items-start gap-3 mt-4">
                            <button type="button" class="btn btn-light btn-label previestab"
                                data-previous="tyers-tab"><i
                                    class="ri-arrow-left-line label-icon align-middle fs-16 me-2"></i>
                                Back </button>
                            <button type="button"
                                class="btn btn-success btn-label right ms-auto nexttab nexttab"
                                data-nexttab="pills-experience-tab">Submit</button>
                        </div>
                    </div>
                </div>
                <!-- end tab pane -->
        </div>
        <!-- end tab content -->
        </form>
    </div>
    <!-- end card body -->
</div>
<!-- end card -->
</div>
@endsection()