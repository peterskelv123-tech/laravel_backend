@extends('layout.master')
@section('content')
    <!-- Start::app-content -->
    <div class="main-content app-content">
        <div class="container-fluid">
            <!-- MIni Dashboader -->
            @include('inc.mini') 
            <!-- Mni Dashboader -->
            <br><br>
          
    
          

        <!-- Start::row-1 -->
            <div class="row">
                <div class="col-xl-4 col-lg-5">
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="ps-0">
                                <div class="main-profile-overview">
                                    <div class="main-img-user profile-user">
                                        <img alt="passport"
                                        src="{{ $find->passport ? asset('storage/' . $find->passport) : asset('assets/images/faces/6.jpg') }}">
                                   
                                           
                                    </div>
                                    <div class="d-flex justify-content-between mb-4">
                                        <div>
                                            <h5 class="main-profile-name">{{$find->surname. ' ' .$find->firstName}}</h5>
                                            <p class="main-profile-name-text">{{$find->prefect}}</p>
                                        </div>
                                    </div>
                                    <h6 class="fs-14">Bio</h6>
                                    <div class="main-profile-bio">
                                        {{$find->about}} 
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
                                            {{$find->phone}}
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
                                            {{$find->email}}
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
                                            {{$find->address}}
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
                            <form method="POST" action="{{ route('student.update', ['id' => $find->id]) }}" enctype="multipart/form-data" class="form-horizontal">
                                @csrf
                            
                                <!-- Language -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <label class="form-label">Language</label>
                                        </div>
                                        <div class="col-md-9">
                                            <select class="form-control" data-trigger name="language" id="choices-single-default1">
                                                <option {{ $find->language == 'Hausa' ? 'selected' : '' }}>Hausa</option>
                                                <option {{ $find->language == 'Yoruba' ? 'selected' : '' }}>Yoruba</option>
                                                <option {{ $find->language == 'Igbo' ? 'selected' : '' }}>Igbo</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            
                                <!-- Admission Number -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">Admission Number</label></div>
                                        <div class="col-md-9">
                                            <input type="text" class="form-control" name="admissionNo" value="{{ $find->admissionNo }}" readonly>
                                        </div>
                                    </div>
                                </div>
                            
                                <!-- First Name -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">First Name</label></div>
                                        <div class="col-md-9">
                                            <input type="text" class="form-control" name="firstName" value="{{ $find->firstName }}">
                                        </div>
                                    </div>
                                </div>
                            
                                <!-- Surname -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">Last Name</label></div>
                                        <div class="col-md-9">
                                            <input type="text" class="form-control" name="surname" value="{{ $find->surname }}">
                                        </div>
                                    </div>
                                </div>
                            
                                <!-- Other Name -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">Other Name</label></div>
                                        <div class="col-md-9">
                                            <input type="text" class="form-control" name="lastName" value="{{ $find->lastName }}">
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
                                                <option {{ $find->prefect == 'Head Boy' ? 'selected' : '' }}>Head Boy</option>
                                                <option {{ $find->prefect == 'Head Girl' ? 'selected' : '' }}>Head Girl</option>
                                                <option {{ $find->prefect == 'Sport' ? 'selected' : '' }}>Sport</option>
                                                <option {{ $find->prefect == 'Labour' ? 'selected' : '' }}>Labour</option>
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
                                                <option {{ $find->gender == 'Male' ? 'selected' : '' }}>Male</option>
                                                <option {{ $find->gender == 'Female' ? 'selected' : '' }}>Female</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            
                                <!-- DOB -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">DOB</label></div>
                                        <div class="col-md-9">
                                            <input type="date" class="form-control" name="dob" value="{{ $find->dob }}">
                                        </div>
                                    </div>
                                </div>
                            
                                <!-- State -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">State</label></div>
                                        <div class="col-md-9">
                                            <input type="text" class="form-control" name="state" value="{{ $find->state }}">
                                        </div>
                                    </div>
                                </div>
                            
                                <!-- LGA -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">LGA</label></div>
                                        <div class="col-md-9">
                                            <input type="text" class="form-control" name="lga" value="{{ $find->lga }}">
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
                                            <input type="text" class="form-control" name="email" value="{{ $find->email }}">
                                        </div>
                                    </div>
                                </div>
                            
                                <!-- Phone -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">Phone</label></div>
                                        <div class="col-md-9">
                                            <input type="text" class="form-control" name="phone" value="{{ $find->phone }}">
                                        </div>
                                    </div>
                                </div>
                            
                                <!-- Address -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">Address</label></div>
                                        <div class="col-md-9">
                                            <textarea class="form-control" name="address" rows="2">{{ $find->address }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            
                                <!-- About Me -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">About Me</label></div>
                                        <div class="col-md-9">
                                            <textarea class="form-control" name="about" rows="4">{{ $find->about }}</textarea>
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