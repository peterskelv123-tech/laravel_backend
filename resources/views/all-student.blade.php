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
                           All Students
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
                                    <th>S/N</th>
                                    <th>AdmissionNo</th>
                                    <th>Last Name</th>
                                    <th>First Name</th>
                                    <th>Middle Name</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($allStudents as $name)
                                 <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                                        <span class="avatar avatar-xs me-2 online avatar-rounded">
                                                            <img src="{{ $name->passport ? 'storage/' . $name->passport : 'assets/images/faces/13.jpg' }}" alt="img">
                                                        </span>{{ optional($name)->admissionNo }}
                                                    </div></td>
                                    <td style="text-transform: uppercase;">{{ optional($name)->surname }}</td>
                                    <td style="text-transform: uppercase;">{{ optional($name)->firstName }}
                                    </td>
                                    <td style="text-transform: uppercase;">{{ optional($name)->lastName }}</td>
                                    <td style="text-transform: uppercase;">
                                        <div class="hstack gap-2 flex-wrap">
                                        <a href="/view-student/{{$name->id}}" class="text-info fs-14 lh-1"><i
                                                class="ri-edit-line"></i></a>
                                        <a href="/delete/{{$name->id}}" class="text-danger fs-14 lh-1"><i
                                                class="ri-delete-bin-5-line"  onclick="return confirmation()"></i></a>
                                    </div></td>
                                    
                                </tr>
                                @endforeach
                            </tbody>
                                <tfoot>
                                    <tr> <th>S/N</th>
                                        <th>AdmissionNo</th>
                                        <th>Last Name</th>
                                        <th>First Name</th>
                                        <th>Middle Name</th>
                                        <th>Action</th>
                                       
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
