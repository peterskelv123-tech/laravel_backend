
<!-- Scroll To Top -->

<!-- Popper JS -->
<script src="{{ asset('assets/libs/@popperjs/core/umd/popper.min.js') }}"></script>

<!-- Bootstrap JS -->
<script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

<!-- Defaultmenu JS -->
<script src="{{ asset('assets/js/defaultmenu.min.js') }}"></script>

<!-- Node Waves JS-->
<script src="{{ asset('assets/libs/node-waves/waves.min.js') }}"></script>

<!-- Sticky JS -->
<script src="{{ asset('assets/js/sticky.js') }}"></script>

<!-- Simplebar JS -->
<script src="{{ asset('assets/libs/simplebar/simplebar.min.js') }}"></script>
<script src="{{ asset('assets/js/simplebar.js') }}"></script>

<!-- Color Picker JS -->
<script src="{{ asset('assets/libs/@simonwep/pickr/pickr.es5.min.js') }}"></script>

<!-- Apex Charts JS -->
<script src="{{ asset('assets/libs/apexcharts/apexcharts.min.js') }}"></script>

<!-- JSVector Maps JS -->
<script src="{{ asset('assets/libs/jsvectormap/js/jsvectormap.min.js') }}"></script>

<!-- JSVector Maps MapsJS -->
<script src="{{ asset('assets/libs/jsvectormap/maps/world-merc.js') }}"></script>
<script src="{{ asset('assets/js/us-merc-en.js') }}"></script>

<!-- Chartjs Chart JS -->
<script src="{{ asset('assets/js/index.js') }}"></script>

<!-- Custom-Switcher JS -->
<script src="{{ asset('assets/js/custom-switcher.min.js') }}"></script>

<script src="{{ asset('assets/libs/chart.js/chart.min.js') }}"></script>

<!-- Prism JS -->
<script src="{{ asset('assets/libs/prismjs/prism.js') }}"></script>
<script src="{{ asset('assets/js/prism-custom.js') }}"></script>


<!-- Filepond JS -->
<script src="{{ asset('assets/libs/filepond/filepond.min.js') }}"></script>
<script src="{{ asset('assets/libs/filepond-plugin-image-preview/filepond-plugin-image-preview.min.js') }}"></script>
<script
    src="{{ asset('assets/libs/filepond-plugin-image-exif-orientation/filepond-plugin-image-exif-orientation.min.js') }}">
</script>
<script src="{{ asset('assets/libs/filepond-plugin-file-validate-size/filepond-plugin-file-validate-size.min.js') }}">
</script>
<script src="{{ asset('assets/libs/filepond-plugin-file-encode/filepond-plugin-file-encode.min.js') }}"></script>
<script src="{{ asset('assets/libs/filepond-plugin-image-edit/filepond-plugin-image-edit.min.js') }}"></script>
<script src="{{ asset('assets/libs/filepond-plugin-file-validate-type/filepond-plugin-file-validate-type.min.js') }}">
</script>
<script src="{{ asset('assets/libs/filepond-plugin-file-validate-type/filepond-plugin-file-validate-type.min.js') }}">
</script>
<script src="{{ asset('assets/libs/filepond-plugin-image-crop/filepond-plugin-image-crop.min.js') }}"></script>
<script src="{{ asset('assets/libs/filepond-plugin-image-resize/filepond-plugin-image-resize.min.js') }}"></script>
<script src="{{ asset('assets/libs/filepond-plugin-image-transform/filepond-plugin-image-transform.min.js') }}">
</script>

<!-- Dropzone JS -->
<script src="{{ asset('assets/libs/dropzone/dropzone-min.js') }}"></script>

<!-- Fileupload JS -->
<script src="{{ asset('assets/js/fileupload.js') }}"></script>


 <!-- Quill Editor JS -->
 <script src="{{ asset ('assets/libs/quill/quill.min.js') }}"></script>

 <!-- Internal Quill JS -->
 <script src="{{ asset ('assets/js/quill-editor.js') }}"></script>

 <!-- Custom JS -->
 <script src="{{ asset('assets/js/custom.js') }}"></script>

   <!-- Select2 Cdn -->
   <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

   <!-- Internal Select-2.js -->
   <script src="{{ asset('assets/js/select2.js') }}"></script>
{{-- <script src="https://cdn.datatables.net/2.0.2/js/dataTables.js"></script>
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/3.0.1/js/dataTables.buttons.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/3.0.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/3.0.1/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/3.0.1/js/buttons.bootstrap5.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script> --}}
<!-- Optional: Custom Styles -->
<style>
  .btn-check:checked + .option-label {
    background-color: #007bff;
    color: #fff;
  }

  .option-label {
    cursor: pointer;
    transition: background-color 0.3s;
  }

  .option-label:hover {
    background-color: #e6f0ff;
  }
</style>
<script>
    var currentTab = 0;
    var originalQuestionsHTML;

    document.addEventListener("DOMContentLoaded", function () {
        var quizQuestions = document.getElementById("quiz-questions");

        if (quizQuestions) {
            originalQuestionsHTML = quizQuestions.innerHTML;
            showTab(currentTab);
        } else {
            console.error("Element with id 'quiz-questions' not found!");
        }
    });

    function showTab(n) {
        var x = document.getElementsByClassName("tab");
        for (var i = 0; i < x.length; i++) {
            x[i].style.display = "none";
        }
        x[n].style.display = "block";

        document.getElementById("prevBtn").style.display = n === 0 ? "none" : "inline";
        document.getElementById("nextBtn").innerHTML = (n === x.length - 1) ? "Submit" : "Next";
    }

    function nextPrev(n) {
        var x = document.getElementsByClassName("tab");

        if (n == 1 && !validateForm()) return false;

        x[currentTab].style.display = "none";
        currentTab += n;

        if (currentTab >= x.length) {
            calculateScore();
            return false;
        }

        showTab(currentTab);
    }

    function validateForm() {
        return true; // Add your validation logic if needed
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
            <button id="restartBtn" class="btn btn-primary mt-3">Restart Quiz</button>
        `;

        document.getElementById("restartBtn").addEventListener("click", restartQuiz);
        document.getElementById("prevBtn").style.display = "none";
        document.getElementById("nextBtn").style.display = "none";
    }

    function restartQuiz() {
        var quizQuestions = document.getElementById("quiz-questions");
        if (!quizQuestions) {
            console.error("Element with id 'quiz-questions' not found!");
            return;
        }
        quizQuestions.innerHTML = originalQuestionsHTML;
        currentTab = 0;
        showTab(currentTab);
        document.getElementById("prevBtn").style.display = "none";
        document.getElementById("nextBtn").style.display = "inline";

        // Rebind any event listeners lost during innerHTML reset
        rebindOptionHighlighting();
    }

    function rebindOptionHighlighting() {
        // If you're using custom styling to highlight options, rebind logic here.
        const labels = document.querySelectorAll(".option-label");
        labels.forEach(label => {
            label.addEventListener("click", function () {
                let name = this.previousElementSibling.name;
                document.querySelectorAll(`input[name="${name}"]`).forEach(input => {
                    input.parentElement.classList.remove("active");
                });
                this.parentElement.classList.add("active");
            });
        });
    }
</script>
