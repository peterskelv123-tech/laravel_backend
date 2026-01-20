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
                               Score Sheet
                                @if (session()->has('update-success'))
                                    <div class="alert alert-success">{{ session('update-success') }}
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="card-body">

                            <div class="table-responsive">
                                <table id="example" class="table table-striped table-bordered dt-responsive nowrap" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th>Admission No</th>
                                            <th>Surname</th>
                                            <th>First Name</th>
                                            <th>Last Name</th>
                                            <th>Scores</th>
                                            @if(Auth::user()->role == "1")
                                            <th>Action</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                      
                                            @foreach ($students as $name)
                                               
                                                <tr>
                                                    <td><input type="hidden" name="userID[]" value="{{ optional($name->students)->userID }}">{{ optional($name->students)->admissionNo}}</td>
                                                    <td style="text-transform: uppercase;">{{ optional($name->students)->surname }}</td>
                                                    <td style="text-transform: uppercase;">{{ optional($name->students)->firstName }}</td>
                                                    <td style="text-transform: uppercase;">{{ optional($name->students)->lastName }}</td>
                                                    <td>
                                                        
                                                        <a href="#"
                                                        class="btn btsn-icon btn-sm btn-info-transparent rounded-pill"><i
                                                           >{{ $name->test ?? ''}}</i></a>

                                                           <a href="#"
                                                           class="btn btsn-icon btn-sm btn-info-transparent rounded-pill"><i
                                                              >{{ $name->test_two ?? ''}}</i></a>
                                                            
                                                           <a href="#"
                                                        class="btn btsn-icon btn-sm btn-info-transparent rounded-pill"><i
                                                           >{{ $name->exam ?? ''}}</i></a>
                                                        
                                                    </td>
                                                    @if(Auth::user()->role == "1")
                                                    <td><a href="/editScores/{{$name->id ?? ''}}"
                                                        class="btn btn-icon btn-sm btn-info-transparent rounded-pill"><i
                                                            class="ri-edit-line"></i></a>
                                                    <a href="/deleteScore/{{$name->id ?? ''}}" onclick="return confirmation()"
                                                        class="btn btn-icon btn-sm btn-danger-transparent rounded-pill"><i
                                                            class="ri-delete-bin-line"></i></a></td>
                                                    @endif
                                                </tr>
                                            @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>Admission No</th>
                                            <th>Surname</th>
                                            <th>First Name</th>
                                            <th>Last Name</th>
                                            <th>Scores</th>
                                            @if(Auth::user()->role == "1")
                                            <th>Action</th>
                                            @endif
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            
                            <br>
                            <input type="hidden" name="session" value="{{ $session }}" id="session">
                            <input type="hidden" name="term" value="{{ $term }}" id="term">
                            <input type="hidden" name="class" value="{{ $class }}" id="clazz">
                            <input type="hidden" name="subject" value="{{ $subject }}" id="clazz">
                           

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End::app-content -->
@endsection
