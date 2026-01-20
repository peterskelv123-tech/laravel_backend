@extends('layout.master')
@section('content')
    <!-- Start::app-content -->
    <div class="main-content app-content">
        <div class="container-fluid">
          <!-- MIni Dashboader -->
          @include('inc.mini')
          <!-- Mni Dashboader -->
            
            <!-- End Page Header -->
            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header">
                            <div class="card-title">
                                Student by class
                                @if (session()->has('update-success'))
                                    <div class="alert alert-success">{{ session('update-success') }}
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="card-body">

                            <table id="example" class="table table-striped table-bordered dt-responsive nowrap"
                                style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                <thead>
                                    <tr>
                                        <th>Admission No</th>
                                        <th>Surname</th>
                                        <th>First Name</th>
                                        <th>Other Name</th>
                                        <th>First Term Grade</th>
                                        <th>Second Term Grade</th>
                                        <th>Third Term Grade</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($reports as $report)
                                    
                                        <tr>
                                            <td>{{  $report->students->admissionNo ?? 'N/A' }}</td>
                                            <td style="text-transform: uppercase;">{{ $report->students->surname }}</td>
                                            <td style="text-transform: uppercase;">{{ $report->students->firstName }}
                                            </td>
                                            <td style="text-transform: uppercase;">{{ $report->students->lastName }}</td>
                                            <td>
                                               
                                              
                                                <a href='/report/{{$session}}/{{'First'}}/{{$class}}/{{$report->userID}}'>View Full Report</a>
                                             
                                               
                                            </td>
                                            <td>
                                              
                                                
                                                    <a href='/report/{{$session}}/{{'Second'}}/{{$class}}/{{$report->userID}}'>View Full Report</a>
                                                
                                            </td>
                                            <td>
                                              
                                                    <a href='/report/{{$session}}/{{'Third'}}/{{$class}}/{{$report->userID}}'>{{'View Full Report'}}</a>
                                              
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>Admission No</th>
                                        <th>Surname</th>
                                        <th>First Name</th>
                                        <th>Other Name</th>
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
