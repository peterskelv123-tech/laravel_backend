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
                                STUDENT

                            </div>
                        </div>
                        <div class="card-body">

                            <div class="table-responsive">
                                    <table class="table text-nowrap table-bordered">
                                <thead>
                                    <tr>
                                        <th><input type="checkbox" class="checkAll" name="userID[]">Admission No</th>
                                        <th>Surname</th>
                                        <th>First Name</th>
                                        <th>Present& Past Classes</th>


                                    </tr>
                                </thead>
                                <tbody>
                                    <form action="{{ route('promoting.student') }}" method="post">
                                        @csrf
                                        @foreach ($promotedStudents as $name)
                                            <tr>
                                                <td><input type="checkbox" name="userID[]"
                                                        value="{{ optional($name)->userID }}">
                                                    {{ optional($name->student)->admissionNo }}
                                                </td>
                                                <td style="text-transform: uppercase;">
                                                    {{ optional($name->student)->surname }}
                                                </td>
                                                <td style="text-transform: uppercase;">
                                                    {{ optional($name->student)->firstName }}
                                                </td>
                                                <td style="text-transform: uppercase;"> @php
                                                    $findStudentClasses = \App\Models\PromotedStudent::with('clazz')
                                                        ->where('userID', $name->userID)
                                                        ->get();
                                                    foreach ($findStudentClasses as $value) {
                                                        echo optional($value->clazz)->class . ', ';
                                                    }

                                                @endphp
                                                </td>

                                            </tr>
                                        @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>Admission No</th>
                                        <th>Surname</th>
                                        <th>First Name</th>
                                        <th>Present & Past Classes</th>

                                    </tr>
                                </tfoot>
                            </table>
                            </div>
                            <div class="row">
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <label for="input-placeholder" class="form-label"> Session</label>
                                    <select required type="text" name="session" class="form-control"
                                        id="input-placeholder">
                                        <option value="">Select a Session</option>
                                        @foreach ($sessions as $session)
                                            <option value="{{ $session['id'] }}">{{ $session['session'] }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                                    <label for="input-placeholder" class="form-label">Class</label>
                                    <select type="text" required name="class" class="form-control"
                                        id="input-placeholder">
                                        <option value="">Select a Class</option>
                                        @foreach ($classes as $class)
                                            <option value="{{ $class['id'] }}">{{ $class['class'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-12">
                                    <button type="submit" class="btn btn-dark"> Promote </button>
                                </div>
                            </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End::app-content -->
@endsection
