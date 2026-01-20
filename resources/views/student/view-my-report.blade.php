@extends('layout.master')
@section('content')
    <!-- Start::app-content -->
    <div class="main-content app-content">
        <div class="container-fluid">
          <!-- MIni Dashboader -->
          {{-- @include('inc.mini') --}}
          <!-- Mni Dashboader -->
            <br><br>
            <div class="col-sm-12 col-xxl-12 col-xl-12 col-lg-12">
                <div class="card user-wideget user-wideget-widget widget-user">
                    <div class="widget-user-header bg-danger text-fixed-white">
                        <h3 class="widget-user-username">{{$studentInfo->firstName. ' ' .$studentInfo->surname}}</h3>
                        <h5 class="widget-user-desc text-fixed-white">{{$studentInfo->prefect}} Prefect</h5>
                    </div>
                    <div class="widget-user-image">
                        <img   src="{{ $studentInfo->passport ? asset('storage/' . $studentInfo->passport) : asset('assets/images/faces/6.jpg') }}" class="rounded-circle" alt="User Avatar">
                    </div>
                    <div class="user-wideget-footer">
                        <div class="row mx-0">
                            <div class="col-sm-4 border-end">
                                <div class="description-block">
                                    <h5 class="description-header">2</h5>
                                    <span class="description-text">Total</span>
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

            <!-- End Page Header -->
            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header">
                            <div class="card-title">
                                My Result
                            </div>
                        </div>
                        <div class="card-body">

                            <table id="example" class="table table-striped table-bordered dt-responsive nowrap"
                                style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                <thead>
                                    <tr>
                                        
                                       
                                        <th>Session</th>
                                        <th>First Term Grade</th>
                                        <th>Second Term Grade</th>
                                        <th>Third Term Grade</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($reports as $report)
                                    @php
                                    $session = DB::table('session')->where('id', $report->session)->value('session');
                                    $class = DB::table('class')->where('id', $report->class)->value('class');
                                    @endphp
                                        <tr>
                                            <td>{{  $session ?? 'N/A' }}</td>
                                            <td>
                                              
                                                <a href='/student/result/{{$session}}/{{'First'}}/{{$class}}'>{{$report->term}}View Full Report</a>
                                             
                                               
                                            </td>
                                            <td>
                                              
                                                
                                                    <a href='/student/result/{{$session}}/{{'Second'}}/{{$class}}'>View Full Report</a>
                                                
                                            </td>
                                            <td>
                                              
                                                    <a href='/student/result/{{$session}}/{{'Third'}}/{{$class}}'>{{'View Full Report'}}</a>
                                              
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>Session</th>
                                        <th>First Term Grade</th>
                                        <th>Second Term Grade</th>
                                        <th>Third Term Grade</th>


                                    </tr>
                                </tfoot>
                            </table>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End::app-content -->
@endsection
