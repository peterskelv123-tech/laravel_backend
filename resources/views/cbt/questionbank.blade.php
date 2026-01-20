@extends('layout.master')
@section('content')
 <!-- Start::app-content -->
 <div class="main-content app-content">
    <div class="container-fluid">
        <!-- MIni Dashboader -->
        @include('inc.mini')
        <!-- Mni Dashboader -->
        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <div>
               
                <p class="mb-0 text-muted">  @if (session()->has('update-success'))
                    <div class="alert alert-success">{{ session('update-success') }}
                    </div>
                @endif</p>
            </div>
          
        </div>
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

                        <table id="example"  class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                            <thead>
                                <tr>
                                    <th>S/N</th>
                                    <th>Question</th>
                                    <th>Answer</th>
                                    @if(Auth::user()->role == "1")
                                    <th>Action</th>
                                    @endif
                                    
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($questions as $question)
                                
                                 <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td style="text-transform: uppercase;">{{$question->question}}</td>
                                    <td style="text-transform: uppercase;">{{$question->answer}}</td>
                                    @if(Auth::user()->role == "1")
                                    <td>
                                        <div class="hstack gap-2 flex-wrap">
                                            <a href="/cbt/question/{{$question->id}}" class="text-info fs-14 lh-1"><i
                                                    class="ri-edit-line"></i></a>
                                            <a href="/delete/question/{{$question->id}}" class="text-danger fs-14 lh-1"><i
                                                    class="ri-delete-bin-5-line"  onclick="return confirmation()"></i></a>
                                        </div>
                                    </td>
                                    @endif
                                </tr>
                                @endforeach
                            </tbody>
                                <tfoot>
                                    <tr>
                                    <th>S/N</th>
                                    <th>Question</th>
                                    <th>Answer</th>
                                    @if(Auth::user()->role == "1")
                                    <th>Action</th>
                                    @endif

                                       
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
