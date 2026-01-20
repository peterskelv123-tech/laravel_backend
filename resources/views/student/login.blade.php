@include('inc.head')
<div class="container-fluid custom-page">
    <div class="row bg-white">
        <!-- The image half -->
        <div class="col-md-6 col-lg-6 col-xl-7 d-none d-md-flex bg-primary-transparent-3">
            <div class="row w-100 mx-auto text-center">
                <div class="col-md-12 col-lg-12 col-xl-12 my-auto mx-auto w-100">
                    <img src="{{ asset('assets/images/media/pngs/login2.jpg') }}" alt="logo"
                        class="my-auto ht-xl-80p wd-md-100p wd-xl-80p mx-auto" alt="logo">
                </div>
            </div>
        </div>
        <!-- The content half -->
        <div class="col-md-6 col-lg-6 col-xl-5 bg-white py-4">
            <div class="login d-flex align-items-center py-2">
                <!-- Demo content-->
                <div class="container p-0">
                    <div class="row">
                        <div class="col-md-10 col-lg-10 col-xl-9 mx-auto">
                            <div class="card-sigin">
                                <div class="mb-5 d-flex">
                                    <a href="/student/login" class="header-logo"><img src="{{ asset('assets/images/lawalx_logo_black.png')}}"
                                        class="desktop-logo hst-40" style="height: 100px" alt="logo">
                                        <img src="{{ asset('assets/images/lawalx_logo_black.png')}}"
                                        class="desktop-white ht-40" alt="logo">
                                    </a>
                                </div>
                                <div class="card-sigin">
                                    <div class="main-signup-header">
                                        <h3>Welcome back!</h3>
                                        <h6 class="fw-medium mb-4 fs-17">Please sign in to continue.</h6>
                                        @if (session('error'))
                                        <div class="alert alert-danger">
                                            {{ session('error') }}
                                        </div>
                                        @endif
                                        <form method="POST" action="{{ route('student.login') }}">
                                            @csrf
                                            <div class="form-group mb-3">
                                                <label class="form-label">Admission No</label> <input class="form-control"
                                                    placeholder="Enter your admission number" value="{{ 'LAWALX2533' }}" type="text" name="admissionNo" required>
                                            </div>
                                            <div class="form-group mb-3">
                                                <label class="form-label">Password</label> <input class="form-control"
                                                    placeholder="Enter your password" value="{{ '1234' }}" required name="password" type="password">
                                            </div>
                                            <button  type="submit"  class="btn btn-primary btn-block w-100">Sign In</button>
                                            <div class="row mt-3">
                                                <div class="col-sm-6 mt-2 mt-sm-0">
                                                     <a href="/staff/login" type="button" class="btn btn-block w-100 btn-facebook"><i
                                                            class="fab fa-fsacebook-f me-2"></i> Sign in as
                                                        Staff</a>
                                                </div>
                                                <div class="col-sm-6">
                                                    <a href="/student/login" type="button" class="btn btn-block w-100 btn-success"><i
                                                            class="fab fa-facebsook-f me-2"></i> Sign in as
                                                        Student</a>
                                                </div>
                                                
                                            </div>
                                        </form>
                                        {{-- <div class="main-signin-footer mt-5">
                                            <p class="mb-1"><a href="forgot.html">Forgot password?</a></p>
                                            <p>Don't have an account? <a href="signup.html">Create an
                                                    Account</a></p>
                                        </div> --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div><!-- End -->
            </div>
        </div><!-- End -->
    </div>
</div>
@include('inc.footer')