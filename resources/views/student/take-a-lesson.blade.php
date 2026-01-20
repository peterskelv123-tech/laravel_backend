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
            <div class="row">
                <div class="col-lg-4 col-xl-4">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Subjects</div>
                        </div>
                        <div class="main-content-left main-content-left-mail card-body pt-0 ">
                            <div class="main-settings-menu">
                                <nav class="nav main-nav-column">
                                    @foreach ($mySubjects as $subject)
                                        <a class="nav-link thumb active mb-2"
                                            href="{{ url('/student/lesson/' . request()->segment(3) . '/' . $subject->subject) }}">
                                            <i class="fe fe-home"></i>
                                            {{ $subject->subjects?->subject ?? "No Subject Available" }}
                                        </a>
                                    @endforeach

                                </nav>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="col-lg-4 col-xl-4">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Topic</div>
                        </div>
                        <div class="main-content-left main-content-left-mail card-body pt-0 ">
                            <div class="main-settings-menu">
                                <nav class="nav main-nav-column">
                                    @foreach ($topics as $topic)
                                        <a class="nav-link thumb active mb-2"
                                            href="/student/reading/{{$topic->id}}">
                                            {{ $topic->topic ?? "No Topic Available"}} </a>

                                    @endforeach
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>

                

            </div>
        </div>
        <!-- End::app-content -->
    </div>
@endsection