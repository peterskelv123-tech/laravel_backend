@extends('layout.master')
@section('content')
<!-- Start::app-content -->
<div class="main-content app-content">
    <div class="container-fluid">
        <!-- MIni Dashboader -->
        @include('inc.mini')
        <!-- Mni Dashboader -->


        <!-- row opened -->
        <div class="row">
            <div class="col-md-12 col-lg-12 col-xl-7">
                <div class="card">
                    <div class="card-header pb-0">
                        <div class="d-flex justify-content-between">
                            <h4 class="card-title mb-0">Top 1 Sudent Chart</h4>
                            <a href="javascript:void(0);"
                                class="btn btn-icon btn-sm btn-light bg-transparent rounded-pill"
                                data-bs-toggle="dropdown"><i class="fe fe-more-horizontal"></i></a>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="javascript:void(0);">Action</a>
                                <a class="dropdown-item" href="javascript:void(0);">Another
                                    Action</a>
                                <a class="dropdown-item" href="javascript:void(0);">Something Else
                                    Here</a>
                            </div>
                        </div>
                        <p class="fs-12 text-muted mb-0">This is Top Student Chart for this session</p>
                    </div>
                    <div class="card-body">
                        <div class="total-revenue">
                            <div>
                                <h4>{{ $topStudentName ?? 'N/A' }}</h4>
                                <label>Top Student</label>
                            </div>
                            <div>
                                <h4>{{ number_format($firstTermTotal) }}</h4>
                                <label><span class="bg-primary"></span>First Term</label>
                            </div>
                            <div>
                                <h4>{{ number_format($secondTermTotal) }}</h4>
                                <label><span class="bg-danger"></span>Second Term</label>
                            </div>
                            <div>
                                <h4>{{ number_format($thirdTermTotal) }}</h4>
                                <label><span class="bg-warning"></span>Third Term</label>
                            </div>
                        </div>
                        <div id="Sales-bar" class="sales-bar mt-4"></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 col-xl-5">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between">
                            <h4 class="card-title">Browser Usage</h4>
                            <a href="javascript:void(0);" class="text-inverse" data-bs-toggle="dropdown"><i
                                    class="mdi mdi-dots-vertical text-gray"></i></a>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="javascript:void(0);">Action</a>
                                <a class="dropdown-item" href="javascript:void(0);">Another
                                    Action</a>
                                <a class="dropdown-item" href="javascript:void(0);">Something Else
                                    Here</a>
                            </div>
                        </div>
                        <p class="fs-12 text-gray-5 mb-0">Tells you where your visitors originated from, such as
                            search engines, social networks or website referrals. <a href="javascript:void(0);" class="text-primary">Learn more</a></p>
                    </div><!-- card-header -->
                    <div class="card-body p-0 pt-2">
                        <div class="browser-stats">
                            @foreach ($loginSessions as $loginSession)
                            <div class="d-flex align-items-center item border-bottom">
                                <div class="d-flex">
                                    <img src="
                                        @if(strtolower($loginSession->browser_name) == 'chrome')
                                            ../assets/images/svgicons/chrome.svg
                                        @elseif(strtolower($loginSession->browser_name) == 'safari')
                                            ../assets/images/svgicons/safari.svg
                                        @elseif(strtolower($loginSession->browser_name) == 'ucbrowser')
                                            ../assets/images/svgicons/uc-browser.svg
                                        @elseif(strtolower($loginSession->browser_name) == 'firefox')
                                            ../assets/images/svgicons/firefox.svg
                                        @elseif(strtolower($loginSession->browser_name) == 'edge')
                                            ../assets/images/svgicons/edge.svg
                                        @elseif(strtolower($loginSession->browser_name) == 'opera')
                                            ../assets/images/svgicons/opera.svg
                                        @else
                                            ../assets/images/svgicons/chrome.svg
                                        @endif
                                    " alt="img" class="ht-30 wd-30 me-2">
                                    <div>
                                        <h6 class="mb-0 fs-14">{{ $loginSession->browser_name }}</h6>
                                        <span class="sub-text">IP: {{ $loginSession->ip_address ?? 'N/A' }}</span>
                                    </div>
                                </div>
                                <div class="ms-auto my-auto">
                                    <div class="d-flex align-items-center">
                                        <span class="badge 
                                            @if($loginSession->status == 'success') bg-success 
                                            @else bg-danger 
                                            @endif
                                            me-2">
                                            {{ ucfirst($loginSession->status) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div><!-- card -->
            </div>
        </div>
        <!-- row closed -->
        @if(Auth::user()->role == "1")
        <!-- row opened -->
        <div class="row">
            <div class="col-xl-4 col-md-12 col-lg-12">
                <div class="card overflow-hidden">
                    <div class="card-header pb-1">
                        <h3 class="card-title mb-2">Recent Staff</h3>
                        <p class="fs-12 mb-0 text-muted"> Staff</p>
                    </div>
                    <div class="card-body p-0 customers mt-1">
                        <div class="list-group list-lg-group list-group-flush">
                            @foreach ($staffs as $staff)
                            <div class="list-group-item list-group-item-action">
                                <div class="d-flex">
                                    <img class="avatar avatar-md rounded-circle my-auto me-3"
                                        src="{{ $staff->passport ? asset('storage/' . $staff->passport) : '../assets/images/faces/3.jpg' }}"
                                        alt="Image description">
                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-center">
                                            <div class="mt-0">
                                                <h5 class="mb-1 fs-15">{{ $staff->name }}</h5>
                                                <p class="mb-0 fs-13 text-muted">{{ $staff->username }}</p>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach

                        </div>
                        </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-12 col-lg-6">
                <div class="card overflow-hidden">
                    <div class="card-header pb-1">
                        <h3 class="card-title mb-2">Recent Students</h3>
                        <p class="fs-12 mb-0 text-muted">Students</p>
                    </div>
                    <div class="card-body p-0 customers mt-1">
                        <div class="list-group list-lg-group list-group-flush">
                            @foreach($students as $name)
                            <div class="list-group-item list-group-item-action">
                                <div class="d-flex">

                                    <img class="avatar avatar-md rounded-circle my-auto me-3"
                                        src="{{ $name->passport ? asset('storage/' . $name->passport) : '../assets/images/faces/3.jpg' }}"
                                        alt="Image description">
                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-center">
                                            <div class="mt-0">
                                                <h5 class="mb-1 fs-15">{{ $name->surname . ' ' . $name->firstName }}</h5>
                                                <p class="mb-0 fs-13 text-muted">{{ $name->admissionNo ?? 'N/A' }}<span
                                                        class="text-success ms-2 d-inline-block">{{ $name->clazz->class ?? 'N/A' }}</span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach

                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-12 col-lg-6">
                <div class="card">
                    <div class="card-header pb-0">
                        <h3 class="card-title mb-2">Recent Paid Bill</h3>
                        <p class="fs-12 mb-0 text-muted">An order is an investor's instructions to a broker or brokerage
                            firm to purchase or sell</p>
                    </div>
                    <div class="card-body sales-info pb-0 pt-0">
                        <div id="chart" class="ht-150"></div>
                        <div class="row sales-infomation pb-0 mb-0 mx-auto w-100">
                            <div class="col-md-6 col">
                                <p class="mb-0 d-flex"><span class="legend bg-primary brround"></span>School Fee</p>
                                <h3 class="mb-1">N5,238</h3>
                                <div class="d-flex">
                                    <p class="text-muted ">Last 24 hours</p>
                                </div>
                            </div>
                            <div class="col-md-6 col">
                                <p class="mb-0 d-flex"><span class="legend bg-info brround"></span>Stationary</p>
                                <h3 class="mb-1">3,467</h3>
                                <div class="d-flex">
                                    <p class="text-muted">Last 12 hours</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card ">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center pb-2">
                                    <p class="mb-0">Expected School Fees</p>
                                </div>
                                <h4 class="fw-bold mb-2">N7,590</h4>
                                <div class="progress progress-style progress-sm">
                                    <div class="progress-bar bg-primary-gradient" style="width: 80%" role="progressbar"
                                        aria-valuenow="78" aria-valuemin="0" aria-valuemax="78"></div>
                                </div>
                            </div>
                            <div class="col-md-6 mt-4 mt-md-0">
                                <div class="d-flex align-items-center pb-2">
                                    <p class="mb-0">School Fee Received</p>
                                </div>
                                <h4 class="fw-bold mb-2">N5,460</h4>
                                <div class="progress progress-style progress-sm">
                                    <div class="progress-bar bg-danger-gradient" style="width: 45%" role="progressbar"
                                        aria-valuenow="45" aria-valuemin="0" aria-valuemax="45"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- row opened - Student -->
        <div class="row">
            <div class="col-md-12 col-lg-6 col-xl-6">
                <div class="card top-countries-card">
                    <div class="card-header p-0">
                        <h6 class="card-title fs-13 mb-2">Add Teachers</h6><span
                            class="d-block mg-b-10 text-muted fs-12 mb-2">Staff/Teachers</span>
                    </div>

                    <form action="{{ route('users.create') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                <label for="input-placeholder" class="form-label">Full name</label>
                                <input type="text" name="name" class="form-control" id="input-placeholder"
                                    placeholder="Enter your full name...">
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                <label for="input-placeholder" class="form-label">Role</label>
                                <select type="text" required name="role" class="form-control" id="input-placeholder">
                                    <option>Select a Role</option>
                                    <option value="1">Admin</option>
                                    <option value="2">Sub Admin</option>
                                    <option value="3">Teacher</option>
                                    <option value="4">Accountant/Cashier</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                <label for="input-placeholder" class="form-label">Email </label>
                                <input type="email" name="email" class="form-control" id="input-placeholder"
                                    placeholder="Enter a valid email address">
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                <label for="input-placeholder" class="form-label">Phone Number </label>
                                <input type="tel" name="phone" class="form-control" id="input-placeholder"
                                    placeholder="Enter valid phone number...">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                <label for="input-placeholder" class="form-label">Username </label>
                                <input type="text" class="form-control" id="input-placeholder" name="username"
                                    placeholder="Enter  your username">
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                <label for="input-placeholder" class="form-label">Password</label>
                                <input type="tel" name="password" class="form-control" id="input-placeholder"
                                    placeholder="Enter your password">
                            </div>
                        </div><br>
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                <label for="input-placeholder" class="form-label">Assign Class </label>
                                <select id="assignClass" name="class[]" class="form-control" multiple>
                                    <option value="">Select a Class</option>

                                    @foreach($classes as $class)
                                    <option value="{{ $class->class }}">
                                        {{ $class->class }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                <label for="input-placeholder" class="form-label">Assign Subject</label>
                                <select id="assignSub" name="subject[]" class="form-control" multiple
                                    data-selected="{{ isset($staffInfo) ? htmlspecialchars($staffInfo->subject ?? '') : '' }}">
                                    <option value="">Select a subject</option>

                                    @foreach($subjects as $subject)
                                    <option value="{{ $subject->subject }}">
                                        {{ $subject->subject }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div><br>
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                            <button type="submit" class="btn btn-secondary"> Submit </button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-md-12 col-lg-6 col-xl-6">
                <div class="card top-countries-card">
                    <div class="card-header p-0">
                        <h6 class="card-title fs-13 mb-2">Add Student</h6><span
                            class="d-block mg-b-10 text-muted fs-12 mb-2">Student</span>
                    </div>

                    <form action="{{ route('student.create') }}" method="POST">
                        @csrf
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <label for="input-placeholder" class="form-label">Full name</label>
                            <input type="text" name="fullname" max="225" required class="form-control"
                                id="input-placeholder" placeholder="Enter your full name...">
                        </div>

                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                <label for="input-placeholder" class="form-label">Admission Number </label>
                                <input type="text" name="admissionNo" max="225" class="form-control"
                                    id="input-placeholder">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12">
                                <label for="input-placeholder" class="form-label"> Session</label>
                                <select required type="text" name="session" required class="form-control"
                                    id="input-placeholder">
                                    <option>Select a Session</option>
                                    @foreach ($sessions as $session)
                                    <option value="{{$session['id']}}">{{$session['session']}}</option>
                                    @endforeach
                                </select>

                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12">
                                <label for="input-placeholder" class="form-label">Class</label>
                                <select type="text" required name="class" required class="form-control"
                                    id="input-placeholder">
                                    <option>Select a Class</option>
                                    @foreach ($classes as $class)
                                    <option value="{{$class['id']}}">{{$class['class']}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12">
                                <label for="input-placeholder" class="form-label">Gender</label>
                                <select type="text" name="gender" required class="form-control" id="input-placeholder">
                                    <option>Select a Gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>

                                </select>
                            </div>
                        </div><br>
                        <div class="row">
                            <div class="col-12">
                                <button type="submit" class="btn btn-secondary"> Add Student </button>
                            </div>
                        </div>
                    </form>
                    <center>

                        <h5>OR</h5>

                    </center>
                    <form method="POST" action="{{ route('students.upload.process') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                <label for="session">Session</label>
                                <select required type="text" name="session" required class="form-control"
                                    id="input-placeholder">
                                    <option>Select a Session</option>
                                    @foreach ($sessions as $session)
                                    <option value="{{$session['id']}}">{{$session['session']}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                <label for="file">CSV File</label>
                                <input type="file" class="form-control" id="file" name="file" accept=".csv" required>
                                @error('file')
                                <span class="text-danger">{{ $message }}</span>
                                @enderror
                                <small class="form-text text-muted">
                                    Max file size: 50MB. CSV format required.
                                </small>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Upload</button>
                    </form>
                </div>
            </div>
        </div>
        <!-- /row close -Student -->



        <!-- row opened -->
        <div class="row">
            <div class="col-md-12 col-lg-4 col-xl-4">
                <div class="card top-countries-card">
                    <div class="card-header p-0">
                        <h6 class="card-title fs-13 mb-2">Your Top Staff</h6><span
                            class="d-block mg-b-10 text-muted fs-12 mb-2">Sales performance revenue based by
                            country</span>
                    </div>
                    <div class="list-group border">
                        @foreach ($staffs as $staff)
                        <div class="list-group-item border-top-0" id="br-t-0">
                            <p>{{$staff->name}}</p>
                        </div>
                        @endforeach

                    </div>
                </div>
            </div>
            @endif
            <div class="col-md-12 col-lg-8 col-xl-8">
                <div class="card card-table">
                    <div class=" card-header p-0 d-flex justify-content-between">
                        <h4 class="card-title mb-1">Top 5 Best Student</h4>
                        <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-light bg-transparent rounded-pill"
                            data-bs-toggle="dropdown"><i class="fe fe-more-horizontal"></i></a>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="javascript:void(0);">Action</a>
                            <a class="dropdown-item" href="javascript:void(0);">Another
                                Action</a>
                            <a class="dropdown-item" href="javascript:void(0);">Something Else
                                Here</a>
                        </div>
                    </div>
                    <span class="fs-12 text-muted mb-3 ">Top 5 best student for this session</span>
                    <div class="table-responsive country-table">
                        <table class="table table-striped table-bordered mb-0 text-nowrap">
                            <thead>
                                <tr>
                                    <th class="wd-lg-25p">No</th>
                                    <th class="wd-lg-25p">Admission No </th>
                                    <th class="wd-lg-25p">Full Name</th>
                                    <th class="wd-lg-25p">Score</th>

                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($bestStudents as $student)
                                <tr>

                                    <td>{{ $loop->iteration }}</td>
                                    <td class="fw-medium">{{$student->students->admissionNo}}</td>
                                    <td class="fw-medium">
                                        {{$student->students->firstName . ' ' . $student->students->surname }}
                                    </td>
                                    <td class="fw-medium">{{$student->totalTestExam}}</td>

                                </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- /row -->
    </div>
</div>
<!-- End::app-content -->
@endsection