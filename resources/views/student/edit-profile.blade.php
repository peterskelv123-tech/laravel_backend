@extends('layout.master')
@section('content')
    <!-- Start::app-content -->
    <div class="main-content app-content">
        <div class="container-fluid">
            <!-- MIni Dashboader -->
            {{-- @include('inc.mini') --}}
            <!-- Mni Dashboader -->
            <br><br>
            <!-- End Page Header -->
            <!-- Start::row-1 -->

          <!-- Page Header -->
          <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <div class="my-auto">
                <h5 class="page-title fs-21 mb-1">Edit Profile</h5>
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Page</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Profile</li>
                    </ol>
                </nav>
            </div>

            <div class="d-flex my-xl-auto right-content align-items-center">
                <div class="pe-1 mb-xl-0">
                    <button type="button" class="btn btn-info btn-icon me-2 btn-b"><i class="mdi mdi-filter-variant"></i></button>
                </div>
                <div class="pe-1 mb-xl-0">
                    <button type="button" class="btn btn-danger btn-icon me-2"><i class="mdi mdi-star"></i></button>
                </div>
                <div class="pe-1 mb-xl-0">
                    <button type="button" class="btn btn-warning  btn-icon me-2"><i class="mdi mdi-refresh"></i></button>
                </div>
                <div class="mb-xl-0">
                    <div class="dropdown">
                        <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuDate" data-bs-toggle="dropdown" aria-expanded="false">
                            14 Aug 2019
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuDate">
                          <li><a class="dropdown-item" href="javascript:void(0);">2015</a></li>
                          <li><a class="dropdown-item" href="javascript:void(0);">2016</a></li>
                          <li><a class="dropdown-item" href="javascript:void(0);">2017</a></li>
                          <li><a class="dropdown-item" href="javascript:void(0);">2018</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!-- Page Header Close -->

        <!-- Start::row-1 -->
            <div class="row">
                <div class="col-xl-4 col-lg-5">
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="ps-0">
                                <div class="main-profile-overview">
                                    <div class="main-img-user profile-user">
                                        <img alt="passport"
                                        src="{{ $studentInfo->passport ? asset('storage/' . $studentInfo->passport) : asset('assets/images/faces/6.jpg') }}">
                                   
                                           
                                    </div>
                                    <div class="d-flex justify-content-between mb-4">
                                        <div>
                                            <h5 class="main-profile-name">{{$studentInfo->surname. ' ' .$studentInfo->firstName}}</h5>
                                            <p class="main-profile-name-text">{{$studentInfo->prefect}}</p>
                                        </div>
                                    </div>
                                    <h6 class="fs-14">Bio</h6>
                                    <div class="main-profile-bio">
                                        {{$studentInfo->about}} 
                                    </div><!-- main-profile-bio -->
                                    <div class="row">
                                        <div class="col-md-4 col mb20">
                                            <h5 class="fs-17">947</h5>
                                            <h6 class="text-small text-muted fs-14 mb-0">Total Session</h6>
                                        </div>
                                        <div class="col-md-4 col mb20">
                                            <h5 class="fs-17">583</h5>
                                            <h6 class="text-small text-muted fs-14 mb-0">Terms Spent</h6>
                                        </div>
                                        <div class="col-md-4 col mb20">
                                            <h5 class="fs-17">48</h5>
                                            <h6 class="text-small text-muted fs-14 mb-0">Total Scores</h6>
                                        </div>
                                    </div>
                                    <hr class="border-0">
                                   
                                    <h6 class="fs-14">My Uniqueness </h6>
                                    <div class="skill-bar mb-4 clearfix mt-3">
                                        <span>Singing</span>
                                        <div class="progress progress-sm mt-2">
                                            <div class="progress-bar bg-primary-gradient" role="progressbar"
                                                aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 85%"></div>
                                        </div>
                                    </div>
                                    <!--skill bar-->
                                    <div class="skill-bar mb-4 clearfix">
                                        <span>Dancing</span>
                                        <div class="progress progress-sm mt-2">
                                            <div class="progress-bar bg-danger-gradient" role="progressbar"
                                                aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 89%"></div>
                                        </div>
                                    </div>
                                    <!--skill bar-->
                                    <div class="skill-bar mb-4 clearfix">
                                        <span>Chess</span>
                                        <div class="progress progress-sm mt-2">
                                            <div class="progress-bar bg-success-gradient" role="progressbar"
                                                aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 80%"></div>
                                        </div>
                                    </div>
                                    <!--skill bar-->
                                    <div class="skill-bar clearfix">
                                        <span>Games</span>
                                        <div class="progress progress-sm mt-2">
                                            <div class="progress-bar bg-info-gradient" role="progressbar"
                                                aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"
                                                style="width: 95%"></div>
                                        </div>
                                    </div>
                                    <!--skill bar-->
                                </div><!-- main-profile-overview -->
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="main-content-label tx-13 mg-b-25">
                                contact
                            </div>
                            <div class="main-profile-contact-list">
                                <div class="media">
                                    <div class="media-icon bg-primary-transparent text-primary">
                                        <i class="icon ion-md-phone-portrait"></i>
                                    </div>
                                    <div class="media-body">
                                        <span>Mobile</span>
                                        <div>
                                            {{$studentInfo->phone}}
                                        </div>
                                    </div>
                                </div>
                                <div class="media">
                                    <div class="media-icon bg-success-transparent text-success">
                                        <i class="icon ion-logo-email"></i>
                                    </div>
                                    <div class="media-body">
                                        <span>Email</span>
                                        <div>
                                            {{$studentInfo->email}}
                                        </div>
                                    </div>
                                </div>
                                <div class="media">
                                    <div class="media-icon bg-info-transparent text-info">
                                        <i class="icon ion-md-locate"></i>
                                    </div>
                                    <div class="media-body">
                                        <span>Current Address</span>
                                        <div>
                                            {{$studentInfo->address}}
                                        </div>
                                    </div>
                                </div>
                            </div><!-- main-profile-contact-list -->
                        </div>
                    </div>
                </div>
                <div class="col-xl-8 col-lg-7">
                    <div class="card">
                        <div class="card-body">
                            <div class="mb-4 main-content-label">Personal Information</div>
                            <form method="POST" enctype="multipart/form-data" action="{{route('student.my-update-profile')}}" class="form-horizontal">
                                @csrf
                            
                                <!-- Language -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <label class="form-label">Language</label>
                                        </div>
                                        <div class="col-md-9">
                                            <select class="form-control" data-trigger name="language" id="choices-single-default1">
                                                <option {{ $studentInfo->language == 'Hausa' ? 'selected' : '' }}>Hausa</option>
                                                <option {{ $studentInfo->language == 'Yoruba' ? 'selected' : '' }}>Yoruba</option>
                                                <option {{ $studentInfo->language == 'Igbo' ? 'selected' : '' }}>Igbo</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            
                                <!-- Admission Number -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">Admission Number</label></div>
                                        <div class="col-md-9">
                                            <input type="text" class="form-control" name="admissionNo" value="{{ $studentInfo->admissionNo }}" readonly>
                                        </div>
                                    </div>
                                </div>
                            
                                <!-- First Name -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">First Name</label></div>
                                        <div class="col-md-9">
                                            <input type="text" class="form-control" name="firstName" value="{{ $studentInfo->firstName }}">
                                        </div>
                                    </div>
                                </div>
                            
                                <!-- Surname -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">Last Name</label></div>
                                        <div class="col-md-9">
                                            <input type="text" class="form-control" name="surname" value="{{ $studentInfo->surname }}">
                                        </div>
                                    </div>
                                </div>
                            
                                <!-- Other Name -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">Other Name</label></div>
                                        <div class="col-md-9">
                                            <input type="text" class="form-control" name="lastName" value="{{ $studentInfo->lastName }}">
                                        </div>
                                    </div>
                                </div>
                            
                                <!-- Prefect -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">Prefect</label></div>
                                        <div class="col-md-9">
                                            <select class="form-control" data-trigger name="prefect" id="choices-single-default1">
                                                <option value="">Select a Prefect</option>
                                                <option {{ $studentInfo->prefect == 'Head Boy' ? 'selected' : '' }}>Head Boy</option>
                                                <option {{ $studentInfo->prefect == 'Head Girl' ? 'selected' : '' }}>Head Girl</option>
                                                <option {{ $studentInfo->prefect == 'Sport' ? 'selected' : '' }}>Sport</option>
                                                <option {{ $studentInfo->prefect == 'Labour' ? 'selected' : '' }}>Labour</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            
                                <!-- Gender -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">Gender</label></div>
                                        <div class="col-md-9">
                                            <select class="form-control" data-trigger name="gender" id="choices-single-default1">
                                                <option value="">Select a Gender</option>
                                                <option {{ $studentInfo->gender == 'Male' ? 'selected' : '' }}>Male</option>
                                                <option {{ $studentInfo->gender == 'Female' ? 'selected' : '' }}>Female</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            
                                <!-- DOB -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">DOB</label></div>
                                        <div class="col-md-9">
                                            <input type="date" class="form-control" name="dob" value="{{ $studentInfo->dob }}">
                                        </div>
                                    </div>
                                </div>
                            
                                <!-- State -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">State</label></div>
                                        <div class="col-md-9">
                                            <input type="text" class="form-control" name="state" value="{{ $studentInfo->state }}">
                                        </div>
                                    </div>
                                </div>
                            
                                <!-- LGA -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">LGA</label></div>
                                        <div class="col-md-9">
                                            <input type="text" class="form-control" name="lga" value="{{ $studentInfo->lga }}">
                                        </div>
                                    </div>
                                </div>
                            
                                <!-- Passport Upload -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">Display Picture</label></div>
                                        <div class="col-md-9">
                                            <input type="file" class="form-control" name="passport">
                                        </div>
                                    </div>
                                </div>
                            
                                <!-- Email -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">Email</label></div>
                                        <div class="col-md-9">
                                            <input type="text" class="form-control" name="email" value="{{ $studentInfo->email }}">
                                        </div>
                                    </div>
                                </div>
                            
                                <!-- Phone -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">Phone</label></div>
                                        <div class="col-md-9">
                                            <input type="text" class="form-control" name="phone" value="{{ $studentInfo->phone }}">
                                        </div>
                                    </div>
                                </div>
                            
                                <!-- Address -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">Address</label></div>
                                        <div class="col-md-9">
                                            <textarea class="form-control" name="address" rows="2">{{ $studentInfo->address }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            
                                <!-- About Me -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">About Me</label></div>
                                        <div class="col-md-9">
                                            <textarea class="form-control" name="about" rows="4">{{ $studentInfo->about }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary waves-effect waves-light">Update Profile</button>
                                </div>
                            </form>
                            
                            
                        </div>
                       
                    </div>
                </div>
            </div>
        <!--End::row-1 -->
        @endsection