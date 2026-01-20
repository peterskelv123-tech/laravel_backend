@extends('layout.master')
@section('content')
<style>

<style>
.question-block {
    margin-bottom: 10px;
    padding: 10px;
    border: 1px solid #ddd;
    background: #f9f9f9;
    border-radius: 6px;
}

.question-block .form-label {
    margin-bottom: 4px;
    font-size: 14px;
}

.question-block .form-control {
    padding: 5px 10px;
    font-size: 14px;
}
</style>

</style>
    <!-- Start::app-content -->
    <div class="main-content app-content">
        <div class="container-fluid">
           
            <!-- MIni Dashboader -->
            @include('inc.mini')
            <!-- Mni Dashboader -->

            <form action="{{ route('set.examTime') }}" method="POST">
                @csrf
            <div class="card custom-card">
                    <div class="card-header">
                        <div class="card-title">Question</div>
                    </div>
                    <div class="card-body">
                <div class="row">
                    <!-- Session Dropdown -->
                    <div class="col-md-4">
                        <label for="session" class="form-label">Session</label>
                        <select name="session" class="form-control" id="sessionID" required>
                            <option value="">Select Session</option>
                            @foreach ($sessions as $session)
                                <option value="{{ $session->id }}"   {{ old('session') == $session->id ? 'selected' : '' }}>{{ $session->session }}</option>
                            @endforeach
                        </select>
                    </div>
            
                    <!-- Class Dropdown -->
                    <div class="col-md-4">
                        <label for="class" class="form-label">Class</label>
                        <select name="class" class="form-control" id="classID" required>
                            <option value="">Select Class</option>
                            @foreach ($classes as $class)
                                <option value="{{ $class->id }}"   {{ old('class') == $class->id ? 'selected' : '' }}>{{ $class->class }}</option>
                            @endforeach
                        </select>
                    </div>
            
                    <!-- Term Dropdown -->
                    <div class="col-md-4">
                        <label for="term" class="form-label">Term</label>
                        <select name="term" class="form-control" id="term" required>
                            <option value="">Select Term</option>
                            @foreach ($terms as $term)
                                <option value="{{ $term->id }}"   {{ old('term') == $term->id ? 'selected' : '' }}>{{ $term->term }}</option>
                            @endforeach
                        </select>
                    </div>
            
                    <!-- Subject Dropdown -->
                    <div class="col-md-4">
                        <label for="subject" class="form-label">Subject</label>
                        <select name="subject" class="form-control" id="subjectID" required>
                            <option value="">Select Subject</option>
                            @foreach ($subjects as $subject)
                                <option value="{{ $subject->id }}"   {{ old('subject') == $subject->id ? 'selected' : '' }}>{{ $subject->subject }}</option>
                            @endforeach
                        </select>
                    </div>
            
                    <!-- Exam Type -->
                    <div class="col-md-4">
                        <label for="subject" class="form-label">Exam Type</label>
                        <select required name="exam_type" class="form-control" id="exam_type">
                            <option value="">Select Exam Type</option>
                            <option value="First">Test</option>
                            <option value="Second">Second Test</option>
                            <option value="Exam">Exam</option>
                        </select>
                        @error('examType')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
            
                    <!-- Start Time -->
                    <div class="col-md-4"  style="display: none" id="start">
                        <label for="start_time" class="form-label">Start Time</label>
                        <input type="datetime-local" name="start_time" class="form-control" required>
                    </div>
            
                    <!-- End Time -->
                    <div class="col-md-4"  style="display: none" id="end">
                        <label for="end_time" class="form-label">End Time</label>
                        <input type="datetime-local" name="end_time" class="form-control" required>
                    </div>
            
                    <div class="col-md-12 mt-3">
                        <button type="submit" class="btn btn-primary">Set Exam</button>
                    </div>
                </div>
                </div>
           </div>
            </form>

        </div>

    </div>

    </div>
    </div>


    <!-- End:: row-1 -->

    <!-- row opened -->
    {{-- <div class="row">
                <div class="col-md-12 col-lg-4 col-xl-4">
                    <div class="card top-countries-card">
                        <div class="card-header p-0">
                            <h6 class="card-title fs-13 mb-2">Your Top Countries</h6><span class="d-block mg-b-10 text-muted fs-12 mb-2">Sales performance revenue based by country</span>
                        </div>
                        <div class="list-group border">
                            <div class="list-group-item border-top-0" id="br-t-0">
                                <p>United States</p><span>$1,671.10</span>
                            </div>
                           
                        </div>
                    </div>
                </div>
                <div class="col-md-12 col-lg-8 col-xl-8">
                    <div class="card card-table">
                        <div class=" card-header p-0 d-flex justify-content-between">
                            <h4 class="card-title mb-1">Top 5 Best Student</h4>
                            <a href="javascript:void(0);" class="btn btn-icon btn-sm btn-light bg-transparent rounded-pill" data-bs-toggle="dropdown"><i
                                class="fe fe-more-horizontal"></i></a>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="javascript:void(0);">Action</a>
                                <a class="dropdown-item" href="javascript:void(0);">Another
                                    Action</a>
                                <a class="dropdown-item" href="javascript:void(0);">Something Else
                                    Here</a>
                            </div>
                        </div>
                        <span class="fs-12 text-muted mb-3 ">Top 5 best student for this session</span>
                        <div class="table-responsive country-table">
                            <table class="table table-striped table-bordered mb-0 text-nowrap">
                                <thead>
                                    <tr>
                                        <th class="wd-lg-25p">Date</th>
                                        <th class="wd-lg-25p">Current Class</th>
                                        <th class="wd-lg-25p">Total</th>
                                        
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($bestStudents as $student)
                                    <tr>
                                        
                                        <td>{{ $student->userID }}</td>
                                        <td class="fw-medium"></td>
                                        <td class="fw-medium">$658.20</td>
                                      
                                    </tr>
                                    @endforeach
                                    
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div> --}}
    <!-- /row -->
    </div>
    </div>
    <!-- End::app-content -->
@endsection

<script>
    function syncEditor() {
        const editor = document.getElementById('editor');
        const hiddenInput = document.querySelector('input[name="content"]');
        hiddenInput.value = editor.innerHTML; // This makes sure you send HTML as a string
        alert('Content updated! Now click Submit');

      

    }
    
</script>


    
