@extends('layout.master')
@section('content')
 <!-- Start::app-content -->
 <div class="main-content app-content">
    <div class="container-fluid">
        <!-- Page Header -->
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

                        <div class="table-responsive">
                                    <table id="datatable-basic" class="table table-bordered text-nowrap w-100">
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
                                                <select name="comment" class="form-control comment-select" id="comments{{ optional($name->student)->admissionNo }}" data-form-id="{{ optional($name->student)->admissionNo }}">
                                                    <option>Select a comment</option>
                                                    @foreach ($comments as $comment)
                                                    <option value="{{ $comment->comment }}">{{ $comment->comment }}</option>
                                                    @endforeach
                                                </select>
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
</div>
<!-- End::app-content -->
   
@endsection
