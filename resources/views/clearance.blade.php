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
                                Clearance
                                @if (session()->has('update-success'))
                                    <div class="alert alert-success">{{ session('update-success') }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="card-body">
                            
                            <div class="table-responsive">
                                    <table class="table text-nowrap table-bordered">
                                <thead>
                                    <tr>
                                        <th> <input type="checkbox" class="checkAll" name="userID[]"> Admission No</th>
                                        <th>Surname</th>
                                        <th>First Name</th>
                                        <th>Other Name</th>


                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($promotedStudents as $name)
                                        @php
                
                                            $userID = optional($name)->userID;
                                           
                                        @endphp

                                        <tr>
                                            <form action="{{ route('submit.clearance') }}" method="post">
                                                @csrf
                                                <td> <input type="checkbox"   {{ in_array($userID, $checked) ? 'checked' : '' }}
                                               value="{{ $userID }}" name="userID[]"> {{ optional ($name->student)->admissionNo }} ---- 
                                                </td>


                                                <td style="text-transform: uppercase;">
                                                    {{ optional($name->student)->surname }}</td>
                                                <td style="text-transform: uppercase;">
                                                    {{ optional($name->student)->firstName }}
                                                </td>
                                                <td style="text-transform: uppercase;">
                                                    {{ optional($name->student)->lastName }}</td>

                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>Admission No</th>
                                        <th>Surname</th>
                                        <th>First Name</th>
                                        <th>Other Name</th>

                                    </tr>

                                </tfoot>
                                <input type="hidden" name="session" value="{{ $session }}" id="session">
                                <input type="hidden" name="term" value="{{ $term }}" id="term">
                                <input type="hidden" name="clazz" value="{{ $class }}" id="clazz">
                                <button id="submit-all" class="btn btn-primary">Submit All</button>
                                </form>
                            </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!-- End::app-content -->
@endsection
