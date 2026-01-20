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
            

            <form action="{{ route('update.question', ['id' => $question->id]) }}" method="POST" enctype="multipart/form-data">
                @csrf
            
                <!-- Options Section -->
                <div class="row mt-4">
                    <div class="col-xl-12">
                        <div class="card custom-card">
                            <div class="card-header">
                                <div class="card-title">Question</div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <!-- Session Dropdown -->
                                    <div class="col-xl-2 col-lg-2 col-md-2 col-sm-12">
                                        <label for="session" class="form-label">Session</label>
                                        <select required name="session" class="form-control" id="session_id">
                                            <option value="">Select a session</option>
                                            @foreach ($sessions as $session)
                                                <option value="{{ $session->id }}" {{ $question->session == $session->id ? 'selected' : '' }}>
                                                    {{ $session->session }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('term')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <!-- Term Dropdown -->
                                    <div class="col-xl-2 col-lg-2 col-md-2 col-sm-12">
                                        <label for="term" class="form-label">Term</label>
                                        <select required name="term" class="form-control" id="term_id">
                                            <option value="">Select a term</option>
                                            @foreach ($terms as $term)
                                                <option value="{{ $term->id }}" {{ $question->term == $term->id ? 'selected' : '' }}>
                                                    {{ $term->term }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('term')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
            
                                    <!-- Class Dropdown -->
                                    <div class="col-xl-2 col-lg-2 col-md-2 col-sm-12">
                                        <label for="class" class="form-label">Class</label>
                                        <select required name="class" class="form-control" id="class_id">
                                            <option value="">Select a Class</option>
                                            @foreach ($classes as $class)
                                                <option value="{{ $class->id }}" {{ $question->class == $class->id ? 'selected' : '' }}>
                                                    {{ $class->class }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('class')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
            
                                    <!-- Subject Dropdown -->
                                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12">
                                        <label for="subject" class="form-label">Subject</label>
                                        <select required name="subject" class="form-control" id="subject_id">
                                            <option value="">Select a Subject</option>
                                            @foreach ($subjects as $subject)
                                                <option value="{{ $subject->id }}" {{ $question->subject == $subject->id ? 'selected' : '' }}>
                                                    {{ $subject->subject }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('subject')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
            
                                   
                                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12">
                                        <label for="exam_type" class="form-label">Exam Type</label>
                                        <select required name="examType" class="form-control" id="examType">
                                            <option value="">Select Exam Type</option>
                                            <option value="First" {{$question->exam_type == 'First' ? 'selected' : ''}}>Test</option>
                                            <option value="Second" {{$question->exam_type == 'Second' ? 'selected' : ''}}>Second Test</option>
                                            <option value="Exam" {{$question->exam_type == 'Exam' ? 'selected' : ''}}>Exam</option>
                                        </select>
                                        @error('examType')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div><br><br><br>

                                    <div id="questions-wrapper">
                                        
                                            <div class="question-block border p-3 mb-3 rounded">
                                                <!-- Question -->
                                                <div class="mb-3">
                                                    <label class="form-label">Question</label>
                                                    <textarea name="question" class="form-control" rows="3" required>{{ $question->question }}</textarea>
                                                </div>
                                    
                                                <!-- Options -->
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Option A</label>
                                                        <input type="text" name="optionA" class="form-control" value="{{ $question->optionA }}" required>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Option B</label>
                                                        <input type="text" name="optionB" class="form-control" value="{{ $question->optionB }}" required>
                                                    </div>
                                                </div>
                                    
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Option C</label>
                                                        <input type="text" name="optionC" class="form-control" value="{{ $question->optionC }}" required>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Option D</label>
                                                        <input type="text" name="optionD" class="form-control" value="{{ $question->optionD }}" required>
                                                    </div>
                                                </div>
                                    
                                                <!-- Correct Answer -->
                                                <div class="mb-3">
                                                    <label class="form-label">Correct Option</label>
                                                    <select name="answer" class="form-control" required>
                                                        <option value="">Select Correct Answer</option>
                                                        <option value="A" {{ $question->answer == 'A' ? 'selected' : '' }}>Option A</option>
                                                        <option value="B" {{ $question->answer == 'B' ? 'selected' : '' }}>Option B</option>
                                                        <option value="C" {{ $question->answer == 'C' ? 'selected' : '' }}>Option C</option>
                                                        <option value="D" {{ $question->answer == 'D' ? 'selected' : '' }}>Option D</option>
                                                    </select>
                                                </div>
                                            </div>
                                        
                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-secondary">Submit</button>
                                        </div>
                                    </div>
                                </div>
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


    
