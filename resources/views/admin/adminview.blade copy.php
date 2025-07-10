<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg">

<head>
    <meta charset="utf-8" />
    <title> Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="" name="description" />
    <meta content="" name="author" />
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
        crossorigin="anonymous"></script>
    <link href="{{ asset('admin/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin/css/app.min.css') }}" rel="stylesheet" type="text/css" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

</head>

<body>
    

    <div class="auth-page-wrapper pt-5">

        <div class="auth-one-bg-position auth-one-bg" id="auth-particles">
            <div class="bg-overlay"></div>

            <div class="shape">
                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink"
                    viewBox="0 0 1440 120">
                    <path d="M 0,36 C 144,53.6 432,123.2 720,124 C 1008,124.8 1296,56.8 1440,40L1440 140L0 140z"></path>
                </svg>
            </div>
        </div>

        <div class="auth-page-content" style="margin-top:-50px;">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">

                        <div class="text-center mt-sm-5 mb-4 text-white-50">

                            <img src="{{ asset('admin/images/Taca-logo.png') }}" alt="" height=""
                                width="200">
                        </div>
                    </div>
                </div>

                <div class="row justify-content-center" style="margin-top:-40px;">
                    <div class="col-md-8 col-lg-6 col-xl-5">
                        <div class="card mt-4">

                            <div class="card-body p-4">
                                <div class="text-center mt-2">

                                    <h5 class="text-primary">Welcome Back !</h5>
                                    <p class="text-muted">Sign in to UnifiCar CRM.</p>
                                    {{-- {{ gethostbyaddr($_SERVER['REMOTE_ADDR']) }} --}}

                                </div>
                                <div class="p-2 mt-4">
                                    <form method="post" id="adminauth">
                                        @csrf()
                                        <div class="mb-3">
                                            <label for="email" class="form-label">Email</label>
                                            <input type="email" class="form-control" id="email"
                                                value="{{ old('email') }}" name="email" placeholder="Enter Email">

                                            <span class="error text-danger " id="email_error"> </span>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label" for="password-input">Password</label>
                                            <div class="position-relative auth-pass-inputgroup mb-3">
                                                <input type="password" class="form-control pe-5"
                                                    placeholder="Enter password" value="" name="password"
                                                    id="password-input">
                                                <span class="error text-danger" id="password_error"></span>
                                                <button
                                                    class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted"
                                                    type="button" id="password-addon"><i
                                                        class="ri-eye-fill align-middle"></i></button>
                                            </div>

                                        </div>
                                        <div class="mb-3 " id="otpsection" style="display: none;">
                                            <label for="email" class="form-label">OTP</label>
                                            <input type="number" class="form-control" id="otp" name="otp"
                                                placeholder="Enter OTP">

                                            <span class="error text-danger " id="otp_error"> </span>
                                        </div>


                                        <div class="mt-4" id="signinid">
                                            <button class="btn btn-success w-100" type="submit">Sign In</button>
                                        </div>
                                        <div class="mt-4" style="display: none;" id="otpbutton">
                                            <button class="btn btn-success w-100" type="button"
                                                onclick="verifyotp()">Verify Otp</button>
                                        </div>

                                        <span class="error text-success " id="success"> </span>



                                    </form>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>

            </div>

        </div>



        <footer class="footer">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="text-center">
                            <p class="mb-0 text-muted">&copy;
                                <script>
                                    if (new Date().getFullYear() == 2022) {
                                        document.write(new Date().getFullYear());
                                    } else {
                                        document.write(new Date().getFullYear()) + document.write('-') + document.write(new Date().getFullYear() + 1);
                                    }
                                </script> {{ getwebdetail('title') ?? '' }}. Developed by UNIFICARS PVT
                                LTD
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </footer>

    </div>




    <script src="{{ asset('admin/js/pages/password-addon.init.js') }}"></script>

    <script>
        $(document).on('submit', '#adminauth', function(ev) {
            $('.error').html('');

            ev.preventDefault(); // Prevent browers default submit.
            var formData = new FormData(this);
            var error = false;

            if (error == false) {
                $.ajax({
                    url: "{{ url('personalauthcheck') }}",
                    type: 'post',
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,

                    success: function(result) {
                        if (result.code == 200) {
                            $('#otpsection').show();
                            $('#otpbutton').show();
                            $('#signinid').hide();
                            $('#success').html(result.message);
                        } else if (result.code == 402) {
                            $('#password_error').html(result.message);
                        } else if (result.code == 403) {
                            $('#email_error').html(result.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        var errorResponse = xhr.responseJSON;
                        if (errorResponse && errorResponse.errors) {
                            $.each(errorResponse.errors, function(key, value) {
                                $('#' + key + '_error').text(value[0]);
                            });
                        } else {
                            alert('An unexpected error occurred.');
                        }
                    },
                    complete: function() {
                        $(".hstack").css('display', 'flex');
                        $(".hstackloader").text('');
                    },
                })
            }
        })
        public
        function verifyotp() {
            $.ajax({
                url: "{{ url('adminveriifyotp') }}",
                type: 'post',
                data: {
                    email: $('#email').val(),
                    otp: $('#otp').val(),
                    "_token": "{{ csrf_token() }}",

                },


                success: function(result) {
                    if (result.code == 200) {
                      
                        $('#success').html(result.message);

                        setTimeout(() => {
                            window.location.href    =window.location.href;
                            
                        }, 1000);
                    } else if (result.code == 405) {
                        $('#otp_error').html(result.message);
                        } else if (result.code == 403) {
                            $('#email_error').html(result.message);
                        }
                },
                error: function(xhr, status, error) {
                    var errorResponse = xhr.responseJSON;
                    if (errorResponse && errorResponse.errors) {
                        $.each(errorResponse.errors, function(key, value) {
                            $('#' + key + '_error').text(value[0]);
                        });
                    } else {
                        alert('An unexpected error occurred.');
                    }
                },
                complete: function() {
                    $(".hstack").css('display', 'flex');
                    $(".hstackloader").text('');
                },
            })
        }
    </script>

</body>

</html>
