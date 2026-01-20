@extends('layout.master')
@section('content')
    <!-- Start::app-content -->
    <div class="main-content app-content">
        <div class="container-fluid">
             <!-- MIni Dashboader -->
             @include('inc.mini')
             <!-- Mni Dashboader -->
            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header">
                            <div class="card-title">
                                Student Scores
                                @if (session()->has('update-success'))
                                    <div class="alert alert-success">{{ session('update-success') }}
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="card-body">

                            <div class="table-responsive">
                                <table id="examsple" class="table table-striped table-bordered dt-responsive nowrap" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th>S/N</th>
                                            <th>Surname</th>
                                            <th>First Name</th>
                                            <th>Last Name</th>
                                            <th>Scores</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <form action="{{ route('update.score', ['id' => $find->id]) }}" method="POST">
                                            @csrf

                                                  
                                                <tr> 
                                                    <td>1</td>
                                                    <td><input type="hidden"  name="userID" value="{{ $find->userID }}">{{$studentInfo->admissionNo}}</td>
                                                    <td style="text-transform: uppercase;">{{$studentInfo->firstName}}</td>
                                                    <td style="text-transform: uppercase;">{{$studentInfo->surname}}</td>
                                                   
                                                    <td>
                                                     
                                                            <input class="form-control" value="{{ $find->test ?? ''}}" name="test">
                                                            <input class="form-control" value="{{ $find->test_two ?? ''}}" name="secondTest">
                                                            <input class="form-control" value="{{ $find->exam ?? ''}}" name="exam">
                                                        
                                                    </td>
                                                    <td><button type="submit" class="btn btn-dark">Update</button></td>
                                                </tr>
                                            
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>Admission No</th>
                                            <th>Surname</th>
                                            <th>First Name</th>
                                            <th>Last Name</th>
                                            <th>Scores</th>
                                            <th>Action</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            
                            <br>
                           
                            <button type="submit" class="btn btn-dark">Submit Score</button>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End::app-content -->
@endsection
