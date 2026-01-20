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
                                BROAD SHEET
                                @if (session()->has('update-success'))
                                    <div class="alert alert-success">{{ session('update-success') }}
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="card-body">

                          
                                <table id="responsivemodal-DataTable" class="table table-bordered text-nowrap w-100">
                                    <thead>
                                        <tr>
                                            <th>Admission No</th>
                                            <th>Surname</th>
                                            <th>First Name</th>
                                            @foreach ($subjects as $subject)
                                                <th>{{ $subject->subjects->subject ?? 'N/A' }}</th>
                                            @endforeach



                                            <th>Total</th>
                                            <th>Average</th>

                                        </tr>
                                    </thead>
                                    <tbody>


                                        @foreach ($promotedStudents as $promotedStudent)
                                            @php
                                                // Get the student details from the pre-fetched collection
                                            @endphp

                                            <tr>
                                                <td>
                                                    {{ $promotedStudent->student->admissionNo }}
                                                </td>

                                                <td style="text-transform: uppercase;">
                                                    {{ $promotedStudent->student->firstName }}</td>
                                                <td style="text-transform: uppercase;">
                                                    {{ $promotedStudent->student->surname }}
                                                </td>
                                                @foreach ($subjects as $subject)
                                                    @php
                                                        // scores by subeject
                                                        $result = DB::table('studentscores')
                                                            ->where('session', '=', $subject->session)
                                                            ->where('term', '=', $subject->term)
                                                            ->where('class', '=', $subject->class)
                                                            ->where('subject', '=', $subject->subject)
                                                            ->where('userID', '=', $promotedStudent->userID)
                                                            ->first();

                                                        $test = $result->test ?? '0';
                                                        $second_test = $result->test_two ?? '0';
                                                        $exam = $result->exam ?? '0';
                                                        // total score
                                                        $total = DB::table('studentscores')
                                                            ->where('session', '=', $subject->session)
                                                            ->where('term', '=', $subject->term)
                                                            ->where('class', '=', $subject->class)
                                                            ->where('userID', '=', $promotedStudent->userID)
                                                            ->sum(DB::raw('test + test_two + exam'));

                                                            //count number of subject offer

                                                        $noOfSub = DB::table('studentscores')
                                                            ->where('session', '=', $subject->session)
                                                            ->where('term', '=', $subject->term)
                                                            ->where('class', '=', $subject->class)
                                                            ->where('userID', '=', $promotedStudent->userID)
                                                            ->distinct('subject') // Get distinct subjects
                                                            ->count('subject'); // Count the distinct subjects

                                                    @endphp


                                                    <td style="text-transform: uppercase;">
                                                        {{ $test + $second_test + $exam ?? 'N/A' }}
                                                        <!-- Show 'N/A' if $result is null -->
                                                    </td>
                                                @endforeach
                                                <td style="text-transform: uppercase;">{{ $total }}</td>


                                                <td style="text-transform: uppercase;">{{ round($total / $noOfSub, 1) }}</td>

                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>Admission No</th>
                                            <th>Surname</th>
                                            <th>First Name</th>
                                            @foreach ($subjects as $subject)
                                                <th>{{ $subject->subjects->subject ?? '' }}</th>
                                            @endforeach

                                            <th>Total</th>
                                            <th>Average</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            

                            <br>
                            <input type="hidden" name="session" value="{{ $session }}" id="session">
                            <input type="hidden" name="term" value="{{ $term }}" id="term">
                            <input type="hidden" name="class" value="{{ $class }}" id="clazz">



                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End::app-content -->
@endsection
