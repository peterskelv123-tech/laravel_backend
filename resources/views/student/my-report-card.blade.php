@extends('layout.master')
@section('content')
    <style>
        table,
        th,
        td {
            border: 1px solid lightgray;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        input[type="checkbox"] {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            width: 16px;
            height: 16px;
            border: none;
            cursor: pointer;
            position: relative;
        }

        input[type="checkbox"]:checked {
            background-color: white;
            /* Keeps background white */
        }

        input[type="checkbox"]:checked::after {
            content: '✔';
            /* Unicode checkmark */
            font-size: 14px;
            color: black;
            position: absolute;
            left: 2px;
            top: -2px;
        }

        @media print {
            aside {
                display: none;
            }

            header {
                display: none;
            }

            .clear {
                display: none;
            }

            footer {
                display: none;
            }

            #report-chartjs-bar {
                display: none;
            }
        }
    </style>
    <!-- Start::app-content -->
    <div class="main-content app-content">
        <div class="container-fluid">
            <!-- Page Header -->
            <br><br>


            @php
                // Fetch the first result (assuming userID is unique per student)
                $myName = "";
                if ($term !== 'Third') {
                    $myName = $results->first();
                } else {


                    $myName = $results->first();

                }


                // nof of subject offered by each student
                if ($term !== 'Third') {
                    $noOfSub = count($results);
                } else {
                    $noOfSub = count($thirds) * 3;
                }
            @endphp
            <!-- End Page Header -->
            @if (isset($myName->students))
            <div class="col-sm-12 col-xxl-12 col-xl-12 col-lg-12">
                <div class="card user-wideget user-wideget-widget widget-user">
                    <div class="widget-user-header bg-danger text-fixed-white">
                        <h3 class="widget-user-username">
                            {{$whoLoginInfo->firstName . ' ' . $whoLoginInfo->surname}}</h3>
                        <h5 class="widget-user-desc text-fixed-white">{{$whoLoginInfo->admissionNo}} </h5>
                    </div>
                    <div class="widget-user-image">
                        <img src="{{ $whoLoginInfo->passport ? asset('storage/' . $whoLoginInfo->passport) : asset('assets/images/faces/6.jpg') }}"
                            class="rounded-circle" alt="User Avatar">
                    </div>
                    <div class="user-wideget-footer">
                        <div class="row mx-0">
                            <div class="col-sm-4 border-end">
                                <div class="description-block">
                                    <h5 class="description-header">{{ $class }}</h5>
                                    <span class="description-text">Class</span>
                                </div>
                            </div>
                            <div class="col-sm-4 border-end">
                                <div class="description-block">
                                    <h5 class="description-header">{{ $grandTotal }}</h5>
                                    <span class="description-text">Total</span>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="description-block">
                                    <h5 class="description-header">{{ round($grandTotal / $noOfSub, 1) }}%</h5>
                                    <span class="description-text">Percentage</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>@endif
           
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card custom-card">
                            <div class="card-header">
                                <div class="card-title">

                                </div>
                            </div>
                            
            
                        <div class="card-body">
                            <div class="table-responsive">
                                {{-- @if (isset($myName->students))
                                    <table class="table text-nowrap">
                                        <thead>
                                            <tr>
                                                <th scope="col">AdmissionNo</th>
                                                <th scope="col">Full Name</th>
                                                <th scope="col">Class</th>
                                                <th scope="col">Date of Birth</th>
                                                <th scope="col">Gender</th>
                                                <th scope="col">Total Score</th>
                                                <th scope="col">Percentage</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            <tr>
                                                <td scope="row">{{ $myName->students->admissionNo }}</td>
                                                <td>{{ $myName->students->surname . ' ' . $myName->students->firstName . ' ' . $myName->students->lastName }}
                                                </td>
                                                <td>{{ $class }}</td>
                                                <td>{{ $myName->students->dob ?? '' }}</td>
                                                <td>
                                                    @if ($myName->students->gender == 'F')
                                                        {{ 'Female' }}
                                                    @else
                                                        {{ 'Male' }}
                                                    @endif

                                                    @php

                                                        // nof of subject offered by each student
                                                        if ($term !== 'Third') {
                                                            $noOfSub = count($results);
                                                        } else {
                                                            $noOfSub = count($thirds) * 3;
                                                        }
                                                    @endphp
                                                </td>
                                                <td>
                                                    <h3>{{ $grandTotal }}</h3>
                                                </td>
                                                <td>
                                                    <h3>{{ round($grandTotal / $noOfSub, 1) }}%</h3>
                                                </td>
                                            </tr>




                                        </tbody>
                                    </table>

                                @endif --}}
                            </div>
                            
                            <div class="table-responsive">
                                <table class="table text-nowrap">
                                    <thead>
                                        <tr>
                                            <th scope="col">Session</th>
                                            <th scope="col">Term</th>
                                            <th scope="col">No of Time School Open</th>
                                            <th scope="col">No of Time Absent</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <tr>
                                            <td scope="row">{{ $session }}</td>
                                            <td>{{ $term }}
                                            </td>
                                            <td>{{ $schOpen = '120' }}</td>
                                            <td>{{ $schOpen - 110 }}</td>

                                        </tr>


                                    </tbody>
                                </table>
                            </div>
                            <br><br>
                            <div class="table-responsive">
                                <table class="table text-nowrap">
                                    <thead>
                                        <tr>
                                            <th>Subject</th>
                                            <th>Test</th>
                                            <th>Exam</th>
                                            <th>Total</th>
                                            @if ($term == 'Third')
                                                <th>First Term</th>
                                                <th>Second Term</th>
                                            @endif
                                            <th>Remark</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $chartSubject = '';
                                            $chartScore = '';
                                        @endphp
                                        @if ($term !== 'Third')
                                            @foreach ($results as $result)
                                                @php

                                                    $chartSubject .=
                                                        "'" . substr($result->subjects->subject, 0, 6) . "', ";
                                                    $chartScore .=
                                                        $result['test'] + $result['test_two'] + $result['exam'] . ', ';

                                                @endphp
                                                <tr>
                                                    <td>{{ optional($result->subjects)->subject }}</td>
                                                    <td>{{ $result->test + $result->test_two }}</td>
                                                    <td>{{ $result->exam }}</td>
                                                    <td>{{ $result->test + $result->test_two + $result->exam }}</td>
                                                    <td>@php
                                                        $overAll = $result->test + $result->test_two + $result->exam;
                                                        $grade =
                                                            $overAll >= 75
                                                            ? 'A1'
                                                            : ($overAll >= 70
                                                                ? 'B2'
                                                                : ($overAll >= 65
                                                                    ? 'B3'
                                                                    : ($overAll >= 60
                                                                        ? 'C4'
                                                                        : ($overAll >= 55
                                                                            ? 'C5'
                                                                            : ($overAll >= 50
                                                                                ? 'C6'
                                                                                : ($overAll >= 45
                                                                                    ? 'D7'
                                                                                    : ($overAll >= 40
                                                                                        ? 'E8'
                                                                                        : 'F9')))))));

                                                        echo $grade;
                                                    @endphp</td>
                                                </tr>
                                                <!-- Add more subjects as needed -->
                                            @endforeach
                                        @else
                                            <!-- Third term resuklt -->
                                            @foreach ($thirds as $third)
                                                @php

                                                    $chartSubject .=
                                                        "'" . substr($third->subjects->subject, 0, 6) . "', ";



                                                    $first = $firstTermScores[$third->subject] ?? null;
                                                    $second = $secondTermScores[$third->subject] ?? null;
                                                    $score = $thirdTermScores[$third->subject] ?? null;

                                                    $chartScore .= $third['test'] + $third['test_two'] + $third['exam'] . ', ';


                                                @endphp
                                                <tr>
                                                    <td>{{ optional($third->subjects)->subject }}</td>
                                                    <td>{{ (isset($score->test)) ? ($score->test + $score->test_two) : '-' }}</td>
                                                    <td>{{ (isset($score->exam)) ? $score->exam : '-' }}</td>
                                                    <td>{{ (isset($score->test)) ? ($score->test + $score->test_two + $score->exam) : '-' }}
                                                    </td>
                                                    <td>{{ isset($first->term) ? ($first->test + $first->test_two + $first->exam) : '-' }}
                                                    </td>
                                                    <td>{{ isset($second->term) ? ($second->test + $second->test_two + $second->exam) : '-' }}
                                                    </td>
                                                    <td>@php
                                                        $overAll =
                                                            ($score->test ?? 0) +
                                                            ($score->test_two ?? 0) +
                                                            ($score->exam ?? 0);

                                                        $grade =
                                                            $overAll >= 75
                                                            ? 'A1'
                                                            : ($overAll >= 70
                                                                ? 'B2'
                                                                : ($overAll >= 65
                                                                    ? 'B3'
                                                                    : ($overAll >= 60
                                                                        ? 'C4'
                                                                        : ($overAll >= 55
                                                                            ? 'C5'
                                                                            : ($overAll >= 50
                                                                                ? 'C6'
                                                                                : ($overAll >= 45
                                                                                    ? 'D7'
                                                                                    : ($overAll >= 40
                                                                                        ? 'E8'
                                                                                        : 'F9')))))));

                                                        echo $grade;
                                                    @endphp</td>
                                                </tr>
                                                <!-- Add more subjects as needed -->
                                            @endforeach
                                        @endif


                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>Subject</th>
                                            <th>Test</th>
                                            <th>Exam</th>
                                            <th>Total</th>
                                            @if ($term == 'Third')
                                                <th>First Term</th>
                                                <th>Second Term</th>
                                            @endif
                                            <th>Remark</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            <br><br>
                            <div class="row">
                                <div class="col-md-12 col-lg-6 col-xl-6 col-12">
                                    <div class="table-responsive">
                                    <table class="table text-nowrap table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Psychomotor Domain</th>
                                                <th>1</th>
                                                <th>2</th>
                                                <th>3</th>
                                                <th>4</th>
                                                <th>5</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            <tr>
                                                <td>Verbal Fluency</td>
                                                <td>
                                                    <input type="checkbox" checked />
                                                </td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <td>Game</td>
                                                <td></td>
                                                <td><input type="checkbox" checked /></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <td>Handling Tools</td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td><input type="checkbox" checked /></td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <td>Drawing and Painting</td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td><input type="checkbox" checked /></td>
                                            </tr>
                                            <!-- Add more subjects as needed -->


                                        </tbody>
                                    </table>
                                    </div>
                                </div>


                                <div class="col-md-12 col-lg-6 col-xl-6 col-12">
                                   <div class="table-responsive">
                                    <table class="table text-nowrap table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Affective Domain</th>
                                                <th>1</th>
                                                <th>2</th>
                                                <th>3</th>
                                                <th>4</th>
                                                <th>5</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            <tr>
                                                <td>Punctuality</td>
                                                <td><input type="checkbox" checked /> </td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <td>Neatness</td>
                                                <td></td>
                                                <td></td>
                                                <td><input type="checkbox" checked /></td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <td>Honesty</td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td><input type="checkbox" checked /></td>
                                            </tr>
                                            <tr>
                                                <td>Interpersonal Relationship</td>
                                                <td></td>
                                                <td></td>
                                                <td><input type="checkbox" checked /></td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                            <!-- Add more subjects as needed -->


                                        </tbody>
                                    </table>
                                   </div>
                                </div>
                            </div>

                            <br><br><br>
                            <!-- start row -->
                            <div class="row" class="chart">
                                <div class="col-xl-6 col-12">
                                    <canvas id="report-chartjs-bar" class="chartjs-chart"></canvas>
                                </div>
                                <div class="col-xl-6 col-12">
                                    <canvas id="report-chartjs-doughnut" class="chartjs-chart"></canvas>
                                </div>
                            </div> <!-- end row --> <br><br>
                            <center>
                                <div class="row">
                                    <div class="col-xl-6 col-12">
                                        <label for="Teacher's Signature">Teacher's Signature</label>
                                        <br>
                                        ____________
                                    </div>
                                    <div class="col-xl-6 col-12">
                                        <label for="Teacher's Signature">Principal's Signature</label><br>
                                        _______________
                                    </div>
                                </div> <!-- end row -->
                            </center>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End::app-content -->
    <!-- Imternal Chartjs JS -->
    <script src="{{ asset('assets/libs/chart.js/chart.min.js') }}"></script>
    <script src="{{ asset('assets/js/chartjs-charts.js') }}"></script>

    <script>
        /* bar chart */

        const labels1 = [
            <?php print $chartSubject; ?> ''
        ];
        const data1 = {
            labels: labels1,
            datasets: [{
                label: 'Performance Report',
                data: [<?php print $chartScore; ?> 0],
                backgroundColor: [
                    'rgba(132, 90, 223, 0.2)',
                    'rgba(35, 183, 229, 0.2)',
                    'rgba(245, 184, 73, 0.2)',
                    'rgba(73, 182, 245, 0.2)',
                    'rgba(230, 83, 60, 0.2)',
                    'rgba(38, 191, 148, 0.2)',
                    'rgba(35, 35, 35, 0.2)'
                ],
                borderColor: [
                    'rgb(132, 90, 223)',
                    'rgb(35, 183, 229)',
                    'rgb(245, 184, 73)',
                    'rgb(73, 182, 245)',
                    'rgb(230, 83, 60)',
                    'rgb(38, 191, 148)',
                    'rgb(35, 35, 35)'
                ],
                borderWidth: 1
            }]
        };
        const config1 = {
            type: 'bar',
            data: data1,
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            },
        };
        const myChart1 = new Chart(
            document.getElementById('report-chartjs-bar'),
            config1
        );
        /* doughnut chart */
        const data3 = {
            labels: [
                <?php print $chartSubject; ?>
            ],
            datasets: [{
                label: 'My First Dataset',
                data: [<?php print $chartScore; ?> 0],
                height: '40%',
                backgroundColor: [
                    'rgb(132, 90, 223)',
                    'rgb(35, 183, 229)',
                    'rgb(245, 184, 73)',
                    'rgba(255, 206, 86, 0.2)',
                    'rgba(75, 192, 192, 0.2)',
                    'rgba(153, 102, 255, 0.2)',
                    'rgba(255, 159, 64, 0.2)',
                    'rgba(300, 559, 196, 0.2)',
                    'rgba(55, 59, 96, 0.2)',
                    'rgba(15, 19, 296, 0.2)',
                    'rgba(425, 335, 316, 0.2)',
                    'rgba(50, 511, 29, 0.2)',
                    'rgba(50, 511, 29, 0.2)'
                ],
                hoverOffset: 4
            }]
        };
        const config4 = {
            type: 'doughnut',
            data: data3,
        };
        const myChart3 = new Chart(
            document.getElementById('report-chartjs-doughnut'),
            config4
        );
    </script>
@endsection