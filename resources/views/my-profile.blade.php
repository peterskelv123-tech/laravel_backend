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
                                        src="{{ $staffInfo->passport ? asset('storage/' . $staffInfo->passport) : asset('assets/images/faces/6.jpg') }}">
                                   
                                           
                                    </div>
                                    <div class="d-flex justify-content-between mb-4">
                                        <div>
                                            <h5 class="main-profile-name">{{$staffInfo->name }}</h5>
                                            <p class="main-profile-name-text">{{$staffInfo->username}}</p>
                                        </div>
                                    </div>
                                    <h6 class="fs-14">Bio</h6>
                                    <div class="main-profile-bio">
                                        {{$staffInfo->sch_attended}} 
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
                                            {{$staffInfo->phone}}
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
                                            {{$staffInfo->email}}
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
                                            {{$staffInfo->address}}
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
                            <div class="mb-4 main-content-label">Education Information</div>
                            <form method="POST" action="{{ route('staff.update', ['id' => $staffInfo->id]) }}" enctype="multipart/form-data" class="form-horizontal">
                                @csrf
                            
                                <!-- Language -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <label class="form-label">Certificate</label>
                                        </div>
                                        <div class="col-md-9">
                                            <select class="form-control" data-trigger name="cert" id="choices-single-default1">
                                                <option {{ $staffInfo->cert == 'Master' ? 'selected' : '' }}>Master</option>
                                                <option {{ $staffInfo->cert == 'B.Sc' ? 'selected' : '' }}>B.Sc</option>
                                                <option {{ $staffInfo->cert == 'B.Eng' ? 'selected' : '' }}>B.Eng
                                                <option {{ $staffInfo->cert == 'NCE' ? 'selected' : '' }}>NCE</option>
                                                <option {{ $staffInfo->cert == 'HND' ? 'selected' : '' }}>HND</option>
                                                <option {{ $staffInfo->cert == 'ND' ? 'selected' : '' }}>ND</option>
                                                <option {{ $staffInfo->cert == 'SSCE' ? 'selected' : '' }}>SSCE</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            <!-- school Attended -->
                            <div class="form-group mb-3">
                                <div class="row">
                                    <div class="col-md-3"><label class="form-label">School Attended</label></div>
                                    <div class="col-md-9">
                                        <input type="text" class="form-control" name="sch_attended" value="{{ $staffInfo->sch_attended }}">
                                    </div>
                                </div>
                            </div>
                                <!-- Admission Number -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">Discipline</label></div>
                                        <div class="col-md-9">
                                            <input type="text" class="form-control" name="discipline" value="{{ $staffInfo->discipline }}" >
                                        </div>
                                    </div>
                                </div>
                                <!-- First Name -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">Graduation Year</label></div>
                                        <div class="col-md-9">
                                            <input type="year" class="form-control" name="year" value="{{ $staffInfo->year }}">
                                        </div>
                                    </div>
                                </div>
                            
                                <div class="mb-4 main-content-label">Personal Information</div>
                                <!-- First Name -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">Name</label></div>
                                        <div class="col-md-9">
                                            <input type="text" class="form-control" name="name" value="{{ $staffInfo->name }}">
                                        </div>
                                    </div>
                                </div>
                            
                                <!-- Surname -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">Username</label></div>
                                        <div class="col-md-9">
                                            <input type="text" class="form-control" name="username" value="{{ $staffInfo->username }}">
                                        </div>
                                    </div>
                                </div>
                            
                                @if (Auth::user()->role == "1")
                                    
                                
                                <!-- Role Name -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">Role</label></div>
                                        <div class="col-md-9">
                                            <input type="text" class="form-control" readonly name="role" value="{{ ($staffInfo->role == '1') ? 'Admin' : 'staff' }}">
                                        </div>
                                    </div>
                                </div>
                            
                                <!-- Assign Class -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">Class</label></div>
                                        <div class="col-md-9">
                                            <select id="assignClass" name="class[]" class="form-control" multiple>
                                                <option value="" >Select a Class</option>
                                                @php
                                                    $selectedClasses = explode(',', $staffInfo->class ?? ''); // Convert stored classes to an array
                                                @endphp
                                                @foreach($classes as $class)
                                                    <option value="{{ $class->class }}" {{ in_array($class->class, $selectedClasses) ? 'selected' : '' }} >
                                                        {{ $class->class }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Assign Subject -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">Assigned Subject</label></div>
                                        <div class="col-md-9">
                                            <select id="assignSub" name="subject[]" class="form-control" multiple data-selected="{{ htmlspecialchars($staffInfo->subject) }}">
                                                <option value="">Select a subject</option>
                                                @php
                                                    $selectedSubjects = explode(',', $staffInfo->subject); // Convert stored subjects to array
                                                @endphp
                                                @foreach($subjects as $subject)
                                                    <option value="{{ $subject->subject }}" {{ in_array($subject->subject, $selectedSubjects) ? 'selected' : '' }}>
                                                        {{ $subject->subject }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                @endif
                                <!-- Gender -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">Gender</label></div>
                                        <div class="col-md-9">
                                            <select class="form-control" data-trigger name="gender" id="choices-single-default1">
                                                <option value="">Select a Gender</option>
                                                <option {{ $staffInfo->gender == 'Male' ? 'selected' : '' }}>Male</option>
                                                <option {{ $staffInfo->gender == 'Female' ? 'selected' : '' }}>Female</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            
                                
                            
                                <!-- State -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">State</label></div>
                                        <div class="col-md-9">
                                            <input type="text" class="form-control" name="state" value="{{ $staffInfo->state }}">
                                        </div>
                                    </div>
                                </div>
                            
                                <!-- LGA -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">LGA</label></div>
                                        <div class="col-md-9">
                                            <input type="text" class="form-control" name="lga" value="{{ $staffInfo->lga }}">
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
                                            <input type="text" class="form-control" name="email" value="{{ $staffInfo->email }}">
                                        </div>
                                    </div>
                                </div>
                            
                                <!-- Phone -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">Phone</label></div>
                                        <div class="col-md-9">
                                            <input type="text" class="form-control" name="phone" value="{{ $staffInfo->phone }}">
                                        </div>
                                    </div>
                                </div>
                            
                                <!-- Address -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">Address</label></div>
                                        <div class="col-md-9">
                                            <textarea class="form-control" name="address" rows="2">{{ $staffInfo->address }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            
                                <!-- About Me -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">About Me</label></div>
                                        <div class="col-md-9">
                                            <textarea class="form-control" name="bio" rows="4">{{ $staffInfo->bio }}</textarea>
                                        </div>
                                    </div>
                                </div>

                                 <!-- Kin name -->
                                 <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">Kin name</label></div>
                                        <div class="col-md-9">
                                            <input type="text" class="form-control" name="kin" value="{{ $staffInfo->kin }}">
                                        </div>
                                    </div>
                                </div>
                                 
                            
                                <!-- Kin Phone -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">Kin Phone</label></div>
                                        <div class="col-md-9">
                                            <input type="text" class="form-control" name="kin_phone" value="{{ $staffInfo->kin_phone }}">
                                        </div>
                                    </div>
                                </div>

                                <!-- Kin Address -->
                                <div class="form-group mb-3">
                                    <div class="row">
                                        <div class="col-md-3"><label class="form-label">Kin Address</label></div>
                                        <div class="col-md-9">
                                            <textarea class="form-control" name="kin_address" rows="2">{{ $staffInfo->kin_address }}</textarea>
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