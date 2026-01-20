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
                            Exam & Record
                            <div class="btn-group">
                                <!-- Export Button -->
                                <form action="{{ route('export.scores', ['session' => $session, 'term' => $term, 'class' => $class, 'subject' => $subject]) }}" method="POST" class="me-2">
                                    @csrf
                                    <input type="hidden" name="session" value="{{ $session }}">
                                    <input type="hidden" name="term" value="{{ $term }}">
                                    <input type="hidden" name="class" value="{{ $class }}">
                                    <input type="hidden" name="subject" value="{{ $subject }}">
                                    <button type="submit" class="btn btn-success btn-sm">
                                        <i class="fas fa-file-export"></i> Export CSV
                                    </button>
                                </form>

                                <!-- Import Button (trigger modal) -->
                                <form action="{{ route('import.scores') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="input-group">
                                        <input type="file" name="csv_file" class="form-control" accept=".csv" required>
                                        <button type="submit" class="btn btn-success">
                                            <i class="fas fa-upload"></i> Import CSV
                                        </button>
                                    </div>
                                </form>
                            </div>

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
                                        <th>First Test</th>
                                        <th>Second Test</th>
                                        <th>Exam</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <form action="{{ route('submit.scores') }}" method="POST">
                                        @csrf
                                        @foreach ($promotedStudents as $name)
                                        @php

                                        $sessionID = DB::table('session')
                                        ->where('session', '=', $session)->first();
                                        $termID = DB::table('term')
                                        ->where('term', '=', $term)->first();
                                        $classID = DB::table('class')
                                        ->where('class', '=', $class)->first();
                                        $subjectID = DB::table('subjects')
                                        ->where('subject', '=', $subject)->first();

                                        $userID = optional($name)->userID;
                                        $exists = DB::table('studentscores')
                                        ->where('userID', '=', $userID)
                                        ->where('session', '=', $sessionID->id)
                                        ->where('class', '=', $classID->id)
                                        ->where('term', '=', $termID->id)
                                        ->where('subject', '=', $subjectID->id)
                                        ->first();
                                        @endphp
                                        <tr>
                                            <td><input type="hidden" name="userID[]" value="{{ optional($name)->userID }}">{{ optional($name->student)->admissionNo }}</td>
                                            <td style="text-transform: uppercase;">{{ optional($name->student)->surname }}</td>
                                            <td style="text-transform: uppercase;">{{ optional($name->student)->firstName }}</td>
                                            <td style="text-transform: uppercase;">{{ optional($name->student)->lastName }}</td>
                                            <td>
                                                <div class="hstack gap-2 flex-wrap">
                                                    <!-- First test Score -->
                                                    <input type="number" value="{{ $exists->test ?? ''}}" placeholder="input first test score" max="40" name="test[{{ optional($name)->userID }}]" @if(isset($exists->test)) disabled @endif>


                                                </div>

                                            </td>
                                            <td> <!-- Second test Score -->
                                                <div class="hstack gap-2 flex-wrap">
                                                    <input type="number" value="{{ $exists->test_two ?? ''}}" placeholder="input Second test score" max="40" name="secondTest[{{ optional($name)->userID }}]" @if(isset($exists->test)) disabled @endif>
                                                </div>
                                            </td>
                                            <td> <!-- Exam Score -->
                                                <div class="hstack gap-2 flex-wrap">
                                                    <input type="number" value="{{ isset($exists->exam) ? $exists->exam : '' }}" placeholder="input exam score" max="60" name="exam[{{ optional($name)->userID }}]" @if(isset($exists->exam)) disabled @endif>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>Admission No</th>
                                        <th>Surname</th>
                                        <th>First Name</th>
                                        <th>Last Name</th>
                                        <th>First Test</th>
                                        <th>Second Test</th>
                                        <th>Exam</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <br>
                        <input type="hidden" name="session" value="{{ $session }}" id="session">
                        <input type="hidden" name="term" value="{{ $term }}" id="term">
                        <input type="hidden" name="class" value="{{ $class }}" id="clazz">
                        <input type="hidden" name="subject" value="{{ $subject }}" id="clazz">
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