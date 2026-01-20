
@extends('layout.master')
@section('content')
    <style>
        body {
            background-color: #f8f9fa;
        }

        .sidebar {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .assessment-container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        .assessment-header {
            margin-bottom: 20px;
        }

        .question-box {
            background-color: #f3f3f7;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 15px;
        }

        .option {
            background-color: #fff;
            border: 1px solid #e0e0e0;
            padding: 5px;
            border-radius: 5px;
            margin: 10px 0;
            cursor: pointer;
            display: block;
            position: relative;
        }

        .form-check-input {
            position: absolute;
            opacity: 0;
            cursor: pointer;
        }

        .form-check-input:checked+.form-check-label {
            background-color: #007bff;
            color: white;
            border-color: #007bff;
        }

        .form-check-label {
            display: block;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
        }

        .option:hover {
            background-color: #f0f0f0;
        }

        .confirm-btn {
            margin-top: 20px;
        }

        .logo {
            font-weight: bold;
            font-size: 24px;
            margin-bottom: 20px;
        }

        .course-list {
            list-style-type: none;
            padding-left: 0;
        }

        .course-list li {
            margin-bottom: 10px;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }

        .course-list li.active {
            background-color: #e9ecef;
            font-weight: bold;
        }
    </style>



   <!-- filepath: c:\xampp\htdocs\laravel-portal\resources\views\student\view-cbt.blade.php -->
<br><br><br>
   <div class="main-content app-content">
   <div class="container-fluid">
    <div class="row">
        <!-- Sidebar Column -->
        <div class="col-md-4 sidebar">
            <div class="logo text-primary">{{ $subject }}</div>
            <ul class="course-list">
                <li>Session: {{ $session }} ::::::::::::: Term: {{ $term }}</li>
                <li class="active">Assessment Type: {{ $examType }} Test</li>
                <li>Class: {{ $class }}</li>
            </ul>
            <div class="text-center" style="background-color:#007bff; padding:5%; border-radius:10px;">
                @if ($student->passport)
                    <img src="{{ asset('storage/' . $student->passport) }}" alt="" class="img-responsive" style="border-radius: 50%; width: 30%; background-color:cornflowerblue;">
                @else
                    <img src="https://portal.chyfleyschools.com.ng/passport/images.jfif" alt="" class="img-responsive" style="border-radius: 50%; width: 30%;">
                @endif
                <br><br>
                <h5 class="text-light">{{ $student->surname }} {{ $student->firstName }} {{ $student->lastName }}</h5>
                <h6 class="text-light">{{ $student->admissionNo }}</h6>
            </div>
        </div>

        <!-- Main Content Column -->
        <div class="col-md-8" id="regForm">
            <div class="assessment-container" id="ques">
                <div class="assessment-header">
                    <h2>LAWALX SCHOOLS ASSESSMENT</h2>
                    <h3 style="color:green;" class="float-end" id="timer"></h3>
                    <h3 style="color:red; display:none" class="float-end" id="timeup">Time up!</h3>
                </div>

                @foreach ($questions as $index => $question)
                    <div  class="tab" style="width: 100%; display: none;">
                        <div class="question">{{ $question->question }}</div>
                        <input type="hidden" id="quesid{{ $index }}" value="{{ $question->id }}" name="quesid">
                        <input type="hidden" id="answer{{ $index }}" value="{{ $question->answer }}" name="answer">
                        <div class="form-check option">
                            <input class="form-check-input" value="A" type="radio" name="studentAns{{ $index }}" id="studentAns1{{ $index }}">
                            <label class="form-check-label" for="studentAns1{{ $index }}">{{ $question->optionA }}</label>
                        </div>
                        <div class="form-check option">
                            <input class="form-check-input" value="B" type="radio" name="studentAns{{ $index }}" id="studentAns2{{ $index }}">
                            <label class="form-check-label" for="studentAns2{{ $index }}">{{ $question->optionB }}</label>
                        </div>
                        <div class="form-check option">
                            <input class="form-check-input" value="C" type="radio" name="studentAns{{ $index }}" id="studentAns3{{ $index }}">
                            <label class="form-check-label" for="studentAns3{{ $index }}">{{ $question->optionC }}</label>
                        </div>
                        <div class="form-check option">
                            <input class="form-check-input" value="D" type="radio" name="studentAns{{ $index }}" id="studentAns4{{ $index }}">
                            <label class="form-check-label" for="studentAns4{{ $index }}">{{ $question->optionD }}</label>
                        </div>
                    </div>
                @endforeach

              
                <br><br>
                <div style="overflow:auto;">
                    <div style="float:left;">
                        <button class="btn btn-primary" type="button" id="prevBtn" onclick="nextPrev(-1)">Previous</button>
                        <button class="btn btn-primary" type="button" id="nextBtn" onclick="nextPrev(1)">Next</button>
                        <button class="btn btn-success"  type="button" id="submitBtn" style="displsay: nosne; float:right;margin-left:400px;">Submit</button>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
 
 


<script>
    
    const options = document.querySelectorAll('.option');
    let selectedOption = null;

    options.forEach(option => {
        option.addEventListener('click', () => {
            if (selectedOption) {
                selectedOption.classList.remove('bg-primary', 'text-white');
            }
            option.classList.add('bg-primary', 'text-white');
            selectedOption = option;
        });
    });
</script>
