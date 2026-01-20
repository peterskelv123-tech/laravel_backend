@extends('layout.master')
@section('content')
    <!-- Start::app-content -->
    <div class="main-content app-content">
        <div class="container-fluid">
            <!-- MIni Dashboader -->
            {{-- @include('inc.mini') --}}
            <!-- Mni Dashboader -->
            <br><br>
            <!-- End Page Header -->
            <!-- Start::row-1 -->

            <div class="row">
                <div class="col-lg-6 col-xl-6">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Short Note</div>
                        </div>
                        <div class="row main-content-left main-content-left-mail card-body pt-0"  >
                            <div class="col-6" >
                            <a href="{{'storage/'. $note->pdf_path}}" type="button" class="btn btn-primary" target="_blank" rel="noopener noreferrer">Download PDF</a>
                            </div>
                            <div class="col-6" >
                                <button class="btn btn-success"  data-id="{{ $note->id }}" data-subject=""  data-bs-toggle="modal" data-bs-target="#quizModal">Take a Quiz</button>
                            </div>
                        </div>
                        <div class="main-content-left main-content-left-mail card-body pt-0 ">
                            <div class="main-settings-menu">
                                <div id="editor" style="max-height: 160px; overflow-y: auto;">
                                    <div id="editor">
                                        
                                            {!! $note->note !!}
                                     
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 col-xl-6">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Youtube Video</div>
                        </div>
                        <div class="main-content-left main-content-left-mail card-body pt-0 ">
                            <div class="main-settings-menu">
                                <div >
                                   
                                     
                                            <iframe width="100%" height="100%;"
                                                src="https://www.youtube.com/embed/{{ \Illuminate\Support\Str::after($note->video, 'v=') }}"
                                                frameborder="0" allowfullscreen></iframe>
                                       
                                   
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <!-- End::app-content -->
@endsection
<!-- Quiz Modal -->
<!-- Quiz Modal -->
<div class="modal fade" id="quizModal" tabindex="-1" aria-labelledby="quizModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-3">
            <div class="modal-header">
                <h5 class="modal-title" id="quizModalLabel">Quiz</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="quiz-questions">
                    @foreach ($quizs as $quiz)
                        <div class="tab" data-correct-answer="{{ $quiz->answer }}" style="display: none;">
                            <p><strong>{{ $loop->iteration . ' ' . $quiz->question }}</strong></p>
                            <div class="list-group">
                                <input type="radio" class="btn-check" id="optionA{{ $loop->iteration }}" autocomplete="off" name="answer{{ $loop->iteration }}" value="A">
                                <label class="list-group-item list-group-item-action option-label" for="optionA{{ $loop->iteration }}">A. {{ $quiz->optionA }}</label>

                                <input type="radio" class="btn-check" id="optionB{{ $loop->iteration }}" autocomplete="off" name="answer{{ $loop->iteration }}" value="B">
                                <label class="list-group-item list-group-item-action option-label" for="optionB{{ $loop->iteration }}">B. {{ $quiz->optionB }}</label>

                                <input type="radio" class="btn-check" id="optionC{{ $loop->iteration }}" autocomplete="off" name="answer{{ $loop->iteration }}" value="C">
                                <label class="list-group-item list-group-item-action option-label" for="optionC{{ $loop->iteration }}">C. {{ $quiz->optionC }}</label>

                                <input type="radio" class="btn-check" id="optionD{{ $loop->iteration }}" autocomplete="off" name="answer{{ $loop->iteration }}" value="D">
                                <label class="list-group-item list-group-item-action option-label" for="optionD{{ $loop->iteration }}">D. {{ $quiz->optionD }}</label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <button class="btn btn-primary" type="button" id="prevBtn" onclick="nextPrev(-1)">Previous</button>
                <button class="btn btn-primary" type="button" id="nextBtn" onclick="nextPrev(1)">Next</button>
            </div>
        </div>
    </div>
</div>


<script>

var currentTab = 0; // Current tab is set to be the first tab (0)
    var originalQuestionsHTML;

    // Wait for the DOM to fully load before initializing
    document.addEventListener("DOMContentLoaded", function () {
        var quizQuestions = document.getElementById("quiz-questions");
        if (quizQuestions) {
            originalQuestionsHTML = quizQuestions.innerHTML; // Store the original questions
            showTab(currentTab); // Display the current tab
        } else {
            console.error("Element with id 'quiz-questions' not found!");
        }
    });

    function showTab(n) {
        var x = document.getElementsByClassName("tab");
        for (var i = 0; i < x.length; i++) {
            x[i].style.display = "none"; // Hide all tabs
        }
        x[n].style.display = "block"; // Show the current tab

        // Update the Previous/Next buttons
        if (n == 0) {
            document.getElementById("prevBtn").style.display = "none";
        } else {
            document.getElementById("prevBtn").style.display = "inline";
        }
        if (n == (x.length - 1)) {
            document.getElementById("nextBtn").innerHTML = "Submit";
        } else {
            document.getElementById("nextBtn").innerHTML = "Next";
        }
    }

    function nextPrev(n) {
        var x = document.getElementsByClassName("tab");
        if (n == 1 && !validateForm()) return false; // Validate before moving to the next tab

        x[currentTab].style.display = "none"; // Hide the current tab
        currentTab = currentTab + n; // Update the current tab index

        if (currentTab >= x.length) {
            calculateScore(); // If it's the last tab, calculate the score
            return false;
        }

        showTab(currentTab); // Otherwise, show the next tab
    }

    function validateForm() {
        // Add validation logic if needed
        return true;
    }

    function calculateScore() {
        var score = 0;
        var totalQuestions = 0;

        var questions = document.getElementsByClassName("tab");
        for (var i = 0; i < questions.length; i++) {
            totalQuestions++;
            var correctAnswer = questions[i].getAttribute("data-correct-answer");
            var selectedOption = document.querySelector(`input[name="answer${i + 1}"]:checked`);

            if (selectedOption && selectedOption.value === correctAnswer) {
                score++;
            }
        }

        var modalBody = document.querySelector(".modal-body");
        modalBody.innerHTML = `
            <h5>Your Score</h5>
            <p>You answered ${score} out of ${totalQuestions} questions correctly.</p>
            <button class="btn btn-primary" onclick="restartQuiz()">Restart Quiz</button>
        `;

        document.getElementById("prevBtn").style.display = "none";
        document.getElementById("nextBtn").style.display = "none";
    }

    function restartQuiz() {
        // console.log("Restarting quiz..."); // Debugging
        // var quizQuestions = document.getElementById("quiz-questions");
        // if (!quizQuestions) {
        //     console.error("Element with id 'quiz-questions' not found!");
        //     return;
        // }
        // quizQuestions.innerHTML = originalQuestionsHTML; // Restore the original questions
        // currentTab = 0; // Reset to the first tab
        // showTab(currentTab); // Show the first tab
        // document.getElementById("prevBtn").style.display = "none";
        // document.getElementById("nextBtn").style.display = "inline";
    }
    
</script>