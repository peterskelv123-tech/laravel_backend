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





            <form action="{{ route('submit.enote') }}" method="POST" onsubmit="syncEditor()" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12">
                        <label for="term" class="form-label">term</label>
                        <select required name="term" class="form-control" id="term">
                            <option value="">Select a term</option>
                            @foreach ($terms as $term)
                                <option value="{{ $term->id }}" {{ old('term') == $term->id ? 'selected' : '' }}>
                                    {{ $term->term }}
                                </option>
                            @endforeach
                        </select>
                        @error('session')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12">
                        <label for="class" class="form-label">Class</label>
                        <select required name="class" class="form-control" id="class">
                            <option value="">Select a Class</option>
                            @foreach ($classes as $class)
                                <option value="{{ $class->id }}" {{ old('class') == $class->id ? 'selected' : '' }}>
                                    {{ $class->class }}
                                </option>
                            @endforeach
                        </select>
                        @error('class')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12">
                        <label for="subject" class="form-label">Subject</label>
                        <select required name="subject" class="form-control" id="subject">
                            <option value="">Select a Subject</option>
                            @foreach ($subjects as $subject)
                                <option value="{{ $subject->id }}"
                                    {{ old('subject') == $subject->id ? 'selected' : '' }}>
                                    {{ $subject->subject }}
                                </option>
                            @endforeach
                        </select>
                        @error('subject')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                </div> <br>

                <!-- Start:: row-2 -->
                <div class="row">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                        <div class="card custom-card">
                            <div class="card-header">
                                <div class="card-title">
                                    Upload Enote
                                </div>
                            </div>
                            <div class="card-body">
                                <label for="formFile" class="form-label">PDF only</label>
                                <input class="form-control" name="file" type="file" id="formFile" accept=".pdf">
                                @error('file')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                        <div class="card custom-card">
                            <div class="card-header">
                                <div class="card-title">
                                    URL
                                </div>
                            </div>
                            <div class="card-body">
                                <label for="url" class="form-label">URL only</label>
                                <input class="form-control" name="url" type="url" id="url"
                                    value="{{ old('url') }}">
                                @error('url')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End:: row-2 -->

                <!-- Start:: row-1 -->
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card custom-card">
                            <div class="card-header">
                                <div class="card-title">
                                    Topic
                                </div>
                            </div>
                            <div class="card-body">
                                <label for="topic" class="form-label">Topic</label>
                                <input class="form-control" type="text" name="topic" id="topic"
                                    value="{{ old('topic') }}" required>
                                @error('topic')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End:: row-1 -->

                <!-- Start:: row-1 -->
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card custom-card">
                            <div class="card-header">
                                <div class="card-title">
                                    Short Note
                                </div>
                            </div>
                            <div class="card-body">
                                <label for="content" class="form-label">Content</label>
                                <div id="editor">
                                    {{ old('content') }}
                                </div>

                                <!-- Hidden input that will actually submit the data -->
                                <input type="hidden" name="content" value="{{ old('content') }}"><br>

                                <!-- Add a button to sync the content before submit -->
                                {{-- <button type="button" onclick="syncEditor()" class="btn btn-secondary">
                                    Update Content Before Submit
                                </button> --}}
                                @error('content')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End:: row-1 -->

                <div class="row">
                    <div class="col-12">
                        <button type="submit" class="btn btn-secondary">Submit</button>
                    </div>
                </div>
            </form>


            <form action="{{ route('submit.quiz') }}" method="POST" enctype="multipart/form-data">
                @csrf


                <!-- Options Section -->
                <div class="row mt-4">
                    <div class="col-xl-12">
                        <div class="card custom-card">
                            <div class="card-header">
                                <div class="card-title">Short Quiz</div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12">
                                        <label for="term" class="form-label">term</label>
                                        <select required name="term" class="form-control" id="term_id">
                                            <option value="">Select a term</option>
                                            @foreach ($terms as $term)
                                                <option value="{{ $term->id }}" {{ old('term') == $term->id ? 'selected' : '' }}>
                                                    {{ $term->term }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('session')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12">
                                        <label for="class" class="form-label">Class</label>
                                        <select required name="class" class="form-control" id="class_id">
                                            <option value="">Select a Class</option>
                                            @foreach ($classes as $class)
                                                <option value="{{ $class->id }}"
                                                    {{ old('class') == $class->id ? 'selected' : '' }}>
                                                    {{ $class->class }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('class')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12">
                                        <label for="subject" class="form-label">Subject</label>
                                        <select required name="subject" class="form-control" id="subject_id">
                                            <option value="">Select a Subject</option>
                                            @foreach ($subjects as $subject)
                                                <option value="{{ $subject->id }}"
                                                    {{ old('subject') == $subject->id ? 'selected' : '' }}>
                                                    {{ $subject->subject }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('subject')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12">
                                        <label for="subject" class="form-label">Topic/Lesson</label>
                                        <select required name="noteID" class="form-control" id="noteID">
                                            <option value="">Select a lesson</option>
                                            <!-- Options will be populated via AJAX -->
                                        </select>
                                        @error('subject')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div> <br>
                                <!-- Question -->

                                <div id="questions-wrapper">
                                    @php
                                    $questions = old('question', ['']); // default to 1 empty question
                                @endphp
                                
                                @foreach($questions as $i => $question)
                                    <div class="question-block border p-3 mb-3 rounded">
                                        <!-- Question -->
                                        <div class="mb-3">
                                            <label class="form-label">Question</label>
                                            <textarea name="question[]" class="form-control" rows="3" required>{{ $question }}</textarea>
                                        </div>
                                
                                        <!-- Options -->
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Option A</label>
                                                <input type="text" name="optionA[]" class="form-control" value="{{ old('optionA')[$i] ?? '' }}" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Option B</label>
                                                <input type="text" name="optionB[]" class="form-control" value="{{ old('optionB')[$i] ?? '' }}" required>
                                            </div>
                                        </div>
                                
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Option C</label>
                                                <input type="text" name="optionC[]" class="form-control" value="{{ old('optionC')[$i] ?? '' }}" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Option D</label>
                                                <input type="text" name="optionD[]" class="form-control" value="{{ old('optionD')[$i] ?? '' }}" required>
                                            </div>
                                        </div>
                                
                                        <!-- Correct Answer -->
                                        <div class="mb-3">
                                            <label class="form-label">Correct Option</label>
                                            <select name="answer[]" class="form-control" required>
                                                <option value="">Select Correct Answer</option>
                                                <option value="A" {{ (old('answer')[$i] ?? '') == 'A' ? 'selected' : '' }}>Option A</option>
                                                <option value="B" {{ (old('answer')[$i] ?? '') == 'B' ? 'selected' : '' }}>Option B</option>
                                                <option value="C" {{ (old('answer')[$i] ?? '') == 'C' ? 'selected' : '' }}>Option C</option>
                                                <option value="D" {{ (old('answer')[$i] ?? '') == 'D' ? 'selected' : '' }}>Option D</option>
                                            </select>
                                        </div>
                                    </div>
                                @endforeach
                                
                                </div>
                                <button type="button" class="btn btn-sm btn-primary mt-3" id="add-question-btn">+ Add Another Question</button>
                                <button type="submit" class="btn btn-sm btn-primary mt-3" id="submit-question-btn"> Submit Questions</button>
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


    
