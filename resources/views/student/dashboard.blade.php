@extends('layout.master')
@section('content')

    <!-- Start::app-content -->
    <div class="main-content app-content">
        <div class="container-fluid">
            <br>
            <div class="col-sm-12 col-xxl-12 col-xl-12 col-lg-12">
                <div class="card user-wideget user-wideget-widget widget-user">
                    <div class="widget-user-header bg-danger text-fixed-white">
                        <h3 class="widget-user-username">{{$studentInfo->student->firstName. ' ' .$studentInfo->student->surname}}</h3>
                        <h5 class="widget-user-desc text-fixed-white">{{$studentInfo->student->admissionNo}} </h5>
                    </div>
                    <div class="widget-user-image">
                        <img   src="{{ $studentInfo->student->passport ? asset('storage/' . $studentInfo->student->passport) : asset('assets/images/faces/6.jpg') }}" class="rounded-circle" alt="User Avatar">
                    </div>
                    <div class="user-wideget-footer">
                        <div class="row mx-0">
                            <div class="col-sm-4 border-end">
                                <div class="description-block">
                                    <h5 class="description-header">{{$studentInfo->clazz->class}}</h5>
                                    <span class="description-text">Class</span>
                                </div>
                            </div>
                            <div class="col-sm-4 border-end">
                                <div class="description-block">
                                    <h5 class="description-header">26</h5>
                                    <span class="description-text">Total Subject</span>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="description-block">
                                    <h5 class="description-header">40</h5>
                                    <span class="description-text">Total Exam</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- row opened --><br>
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
                            <div id="my-chart" class="sales-bar mt-4"></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 col-xl-5">
                    <div class="card">
                        <div class="card-header pb-1">
                            <h3 class="card-title mb-2">Best 5 Student</h3>
                            <p class="fs-12 mb-0 text-muted">Top 5 Students for this Session</p>
                        </div>
                        <div class="product-timeline card-body pt-2 mt-1">
                            <ul class="timeline-1 mb-0">
                                @foreach ($bestStudents as $best)
                                    <li class="mt-0"> <i
                                            class=" bg-primary-gradient text-fixed-white product-icon">{{ $loop->iteration }}</i>
                                        <span
                                            class="fw-medium mb-4 fs-14">{{$best->students->firstName . ' ' . $best->students->surname }}</span>
                                        {{-- <p class="mb-0 text-muted fs-12">Chrome</p> --}}
                                    </li>
                                @endforeach



                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- row closed -->
        </div>
    </div>
    <!-- End::app-content -->
@endsection
