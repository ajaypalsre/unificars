@extends('admin.layout')

@section('leads', 'active')

@section('content')

<div class="chat-wrapper d-lg-flex gap-1 mx-n4 mt-n4 p-1">
    <div class="chat-leftsidebar minimal-border">
        <div class="px-4 pt-4 mb-3">
            <div class="d-flex align-items-start">
                <div class="flex-grow-1">
                    <h5 class="mb-4">Initialize Chat With <br><b>{{ strtoupper($leadinfo->cli_name ?? '') }}</b></h5>
                </div>






            </div>
            <div class="alert alert-info">
                if you are unable to see the proper chat then select dropdown
            </div>
            <form class="mt-2" method="get">
                <div class="" >
                    <select class="form-control" name="withcode">
                            <option value="">Select Number code </option>
                            <option value="91">With 91 code</option>
                            <option value="">Without 91 code</option>

                    </select>
                    <button class="btn btn-primary" type="submit" >Submit</button>
                </div>
            </form>
        </div>
    </div>
    <div class="user-chat w-100 overflow-hidden minimal-border">
        <div class="chat-content d-lg-flex">
            <div class="w-100 overflow-hidden position-relative">
                <div class="position-relative">
                    <div class="position-relative" id="users-chat">
                        <div class="p-3 user-chat-topbar">
                            <div class="row align-items-center">
                                <div class="col-sm-4 col-8">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 d-block d-lg-none me-3">
                                            <a href="javascript:void(0);" class="user-chat-remove fs-18 p-1"><i class="ri-arrow-left-s-line align-bottom"></i></a>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0 chat-user-img online user-own-img align-self-center me-3 ms-0"></div>
                                                <div class="flex-grow-1 overflow-hidden">
                                                    <h5 class="text-truncate mb-0 fs-16"><a class="text-reset username" data-bs-toggle="offcanvas" href="#userProfileCanvasExample" aria-controls="userProfileCanvasExample">{{ $leadinfo->cli_name ?? '' }}</a></h5>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="chat-conversation p-3 p-lg-4" id="chat-conversation" data-simplebar>
                            <ul class="list-unstyled chat-conversation-list" id="users-conversation">
                                @if(!empty($conversation))
                                @foreach($conversation as $key => $item)
                                @if($item['eventType'] != 'ticket')
                                @php
                                $class = ($item['eventType'] != 'message' || (isset($item['owner']) && $item['owner'] == true)) ? 'right' : 'left';
                                @endphp
                                <li class="chat-list {{ $class }}" id="{{ $key }}">
                                    @if($class == 'right')
                                    <div class="chat-avatar">
                                        <img style="background: black; width: 69px; height: 47px;" src="https://crm.unificars.com/admin/images/Taca-logo.png" alt="">
                                    </div>
                                    @endif
                                    <div class="conversation-list">
                                        <div class="user-chat-content">
                                            <div class="ctext-wrap">
                                                <div class="ctext-wrap-content" id="1">
                                                    <p class="mb-0 ctext-content">

                                                        @if(isset($item['type']) && $item['type'] == 'image')
                                                        <button onclick="showimage('{{$item['data']}}' ,{{$key}})" id="btnid_{{$key}}" class="btn btn-primary">View

                                                            Image</button>
                                                        <a href="" target="__blank" id="showimage1_{{$key}}"><img id="showimage_{{$key}}" style="display:none;" width="100" height="100"> </a>



                                                        @else





                                                        {{ $item['finalText'] ?? ($item['text'] ?? 'no Message') }}

                                                        @endif()
                                                    </p>
                                                </div>
                                                <div class="dropdown align-self-start message-box-drop">
                                                    <a class="dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <i class="ri-more-2-fill"></i>
                                                    </a>
                                                    <div class="dropdown-menu">
                                                        <a class="dropdown-item reply-message" href="#"><i class="ri-reply-line me-2 text-muted align-bottom"></i>Reply</a>
                                                        <a class="dropdown-item" href="#"><i class="ri-share-line me-2 text-muted align-bottom"></i>Forward</a>
                                                        <a class="dropdown-item copy-message" href="#"><i class="ri-file-copy-line me-2 text-muted align-bottom"></i>Copy</a>
                                                        <a class="dropdown-item" href="#"><i class="ri-bookmark-line me-2 text-muted align-bottom"></i>Bookmark</a>
                                                        <a class="dropdown-item delete-item" href="#"><i class="ri-delete-bin-5-line me-2 text-muted align-bottom"></i>Delete</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="conversation-name">
                                                <span class="d-none name">Lisa Parker</span>
                                                <small class="text-muted time">{{ $item['created'] }}</small>
                                                <span class="text-success check-message-icon"><i class="bx bx-check-double"></i></span>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                @endif
                                @endforeach
                                @endif
                            </ul>
                        </div>
                    </div>
                    <div class="row mb-4 ml-2 mt-2">
                        <div class="col-md-2 bg-warning" onclick="hitlocationmessage()" id="request" style="padding: 9px; font-size: 14px; color: white; font-weight: 800; margin-left: 36px; cursor: pointer; border-radius: 20px;">
                            Request For Customer Location?
                        </div>
                        <div class="col-md-2 bg-info" onclick="hitdocumdntmessage()" id="request1" style="padding: 9px; font-size: 14px; color: white; font-weight: 800; margin-left: 36px; cursor: pointer; border-radius: 20px;">
                            Request For Customer Documents?
                        </div>
                        <div class="col-md-2 bg-dark" onclick="hitclientAvailibility()" id="request2" style="padding: 9px; font-size: 14px; color: white; font-weight: 800; margin-left: 36px; cursor: pointer; border-radius: 20px;">
                            Request for Client Availibility
                        </div>
                    </div>

                    <div class="chat-input-section p-3 p-lg-4">
                        <form id="chatinput-form" enctype="multipart/form-data">
                            <div class="row g-0 align-items-center">
                                <div class="col-auto">
                                    <div class="chat-input-links me-2">
                                        <div class="links-list-item">
                                            <button type="button" class="btn btn-link text-decoration-none emoji-btn" id="emoji-btn">
                                                <i class="bx bx-smile align-middle"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="chat-input-feedback">Please Enter a Message</div>
                                    <input type="text" class="form-control chat-input bg-light border-light" id="chat-input" placeholder="Type your message..." autocomplete="off">
                                </div>
                                <div class="col-auto">
                                    <div class="chat-input-links ms-2">
                                        <div class="links-list-item">
                                            <button type="button" class="btn btn-success chat-send waves-effect waves-light">
                                                <i class="ri-send-plane-2-fill align-bottom"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="replyCard">
                        <div class="card mb-0">
                            <div class="card-body py-3">
                                <div class="replymessage-block mb-0 d-flex align-items-start">
                                    <div class="flex-grow-1">
                                        <h5 class="conversation-name"></h5>
                                        <p class="mb-0"></p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <button type="button" id="close_toggle" class="btn btn-sm btn-link mt-n2 me-n3 fs-18">
                                            <i class="bx bx-x align-middle"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('assets/js/pages/chat.init.js') }}"></script>
<script>
    function hitlocationmessage() {
        $('#request').html('Please wait...');

        $.ajax({
            url: '{{ url("admin/requestlocation") }}',
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            data: {
                id: '{{$leadinfo->id}}'
            },
            success: function(result) {
                setTimeout(function() {
                    window.location.reload();
                }, 2000);

                $('#request').html('Request for location has been sent to the customer');

            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                $('#request').html('An error occurred. Please try again.');
            }
        });
    }

    function showimage(imagepath, key) {
        $('#showimage_' + key).html('Please Wait ...'); // Set the image src with the data URL

        $.ajax({
            url: '{{ url("admin/requestfile") }}',
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            data: {
                id: imagepath
            },
            xhrFields: {
                responseType: 'blob' // Set the expected response type to blob
            },
            success: function(blob) {
                $('#showimage_' + key).html('View'); // Set the image src with the data URL

                var reader = new FileReader();
                reader.onload = function() {
                    $('#showimage_' + key).attr('src', reader.result); // Set the image src with the data URL
                    $('#showimage_' + key).show();
                };
                reader.readAsDataURL(blob); // Convert blob to data URL
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                $('#request').html('An error occurred. Please try again.');
            }
        });
    }

    function hitdocumdntmessage() {
        $('#request1').html('Please wait...');

        $.ajax({
            url: '{{ url("admin/requestdocuments") }}',
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            data: {
                id: '{{$leadinfo->id}}'
            },
            success: function(result) {
                // setTimeout(function() {
                //     window.location.reload();
                // }, 2000);

                $('#request1').html('Request for location has been sent to the customer');

            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                $('#request1').html('An error occurred. Please try again.');
            }
        });
    }

    function hitclientAvailibility() {
        $('#request2').html('Please wait...');

        $.ajax({
            url: '{{ url("admin/requestavailibility") }}',
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            data: {
                id: '{{$leadinfo->id}}'
            },
            success: function(result) {
                // setTimeout(function() {
                //     window.location.reload();
                // }, 2000);

                $('#request2').html('Request for location has been sent to the customer');

            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                $('#request2').html('An error occurred. Please try again.');
            }
        });
    }
</script>

@include('admin.deactivate')

@endsection