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
                           Student by class
                            @if (session()->has('update-success'))
                            <div class="alert alert-success">{{ session('update-success') }}
                            </div>
                            @endif
                        </div>
                    </div>
                    <div class="card-body">

                        <table id="example"  class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                            <thead>
                                <tr>
                                    <th>Admission No</th>
                                    <th>Surname</th>
                                    <th>First Name</th>
                                    <th>Other Name</th>
                                    <th>Comment</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($promotedStudents as $name)
                                <tr>
                                    <form action="{{ route('submit.comment') }}" method="post" id="commentForm{{ optional($name->student)->admissionNo }}" class="commentForm">
                                        @csrf
                                        <td>{{ optional($name->student)->admissionNo }}</td>
                                        <td style="text-transform: uppercase;">{{ optional($name->student)->surname }}</td>
                                        <td style="text-transform: uppercase;">{{ optional($name->student)->firstName }}</td>
                                        <td style="text-transform: uppercase;">{{ optional($name->student)->lastName }}</td>
                                        <td>
                                            <div class="hstack gap-2 flex-wrap">
                                               <input type="text">
                                            </div>
                                        </td>
                                        <input type="hidden" value="{{ optional($name->student)->admissionNo }}" name="admissionNo">
                                        <input type="hidden" value="{{ $class }}" name="class">
                                        <input type="hidden" value="{{ $term }}" name="term">
                                        <input type="hidden" value="{{ $session }}" name="session">
                                    </form>
                                </tr>
                                @endforeach
                                
                            </tbody>
                                <tfoot>
                                    <tr>
                                        <th>Admission No</th>
                                        <th>Surname</th>
                                        <th>First Name</th>
                                        <th>Other Name</th>
                                        <th>Comment</th>
                                       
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
