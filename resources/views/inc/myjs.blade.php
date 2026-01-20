<script>
    function confirmation() {
        return confirm('Are you sure you want to do this?');
    }

    $(".checkAll").click(function() {
        $('input:checkbox').not(this).prop('checked', this.checked);
    });


    $('#example').DataTable({
        layout: {
            topStart: {
                buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
            }
        }
    });



    document.addEventListener('DOMContentLoaded', function () {
    // Handle individual checkbox change
    document.querySelectorAll('input[name="userID[]"]').forEach(checkbox => {
        checkbox.addEventListener('change', function () {
            // Collect the data for the single checkbox
            const userID = this.value; // The user ID
            const isChecked = this.checked ? 1 : 0; // Checked status
            const session = document.getElementById('session').value;
            const term = document.getElementById('term').value;
            const clazz = document.getElementById('clazz').value;

            // Send data via AJAX
            sendCheckboxData([userID], isChecked, session, term, clazz);
        });
    });

    // Handle "Submit All" button
    document.getElementById('submit-all').addEventListener('click', function (e) {
        e.preventDefault(); // Prevent the form from submitting normally

        // Get all selected checkboxes
        const selectedCheckboxes = Array.from(
            document.querySelectorAll('input[name="userID[]"]:checked')
        );

        // Collect all selected user IDs
        const userIDs = selectedCheckboxes.map(checkbox => checkbox.value);
        const session = document.getElementById('session').value;
        const term = document.getElementById('term').value;
        const clazz = document.getElementById('clazz').value;

        if (userIDs.length === 0) {
            alert('No students selected!');
            return;
        }

        // Send all data via AJAX for batch submission
        sendCheckboxData(userIDs, 1, session, term, clazz);
    });

    // AJAX function to send data
    function sendCheckboxData(userIDs, isChecked, session, term, clazz) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        $.ajax({
            url: "{{ route('submit.clearance') }}",
            type: "POST",
            data: {
                _token: csrfToken,
                userID: userIDs, // Send an array of user IDs
                checked: isChecked, // Pass checked status
                session: session,
                term: term,
                clazz: clazz,
            },
            beforeSend: function () {
                $("#result").html("<p>Processing...</p>");
            },
            success: function (response) {
                $("#result").html(response.message || "Operation successful.");
            },
            error: function (jqXHR, textStatus) {
                $("#result").html("Error: " + textStatus);
            }
        });
    }
});



    //  javascript for comment

    $(document).ready(function() {
        $('#comment').select2({
            placeholder: 'Select a Comment',
            tags: true
        });
    });



    $(document).ready(function() {

        $('.comment-select').on('change', function() {

            // Get the form ID from the data attribute
            var formId = $(this).data('form-id');
            var form = $('#commentForm' + formId);
            var formData = form.serialize();

            // Perform the AJAX request
            $.ajax({
                url: form.attr('action'),
                type: 'POST',
                data: formData,
                beforeSend: function() {
                    // Optionally show a loading indicator or disable the form
                    console.log('Submitting form for admission no: ' + formId);
                },
                success: function(response) {
                    // Handle the successful response
                    console.log('Success:', response);
                    alert('Comment submitted successfully!');
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    // Handle errors
                    console.error('Error:', textStatus, errorThrown);
                    alert(
                        'An error occurred while submitting the comment. Please try again.');
                }
            });
        });
    });

    // show department based on type

    $(document).ready(function() {
        //on change, do what?
        $('#type').on('change', function() {


            // show department if change to secondary
            // store selector value (dept) in a variable
             
            var selectedValue = $(this).val();

            // Show the #dept element if the selected value is "secondary"
            if (selectedValue === 'Secondary') {
                $('#dept').show(); // Use jQuery's .show() method for better compatibility
            } else {
                $('#dept').hide(); // Hide the element if the condition is not met
            }

        });
    });
</script>

<!-- Select2 Script -->
<script>
   $(document).ready(function() {
    let selectedSubjects = $('#assignSub').data('selected'); // Get saved subjects from data attribute

    $('#assignSub').select2({
        placeholder: 'Select Subject',
        tags: true
    });

    if (selectedSubjects) {
        let subjectsArray = selectedSubjects.split(',');
        $('#assignSub').val(subjectsArray).trigger('change'); // Prepopulate Select2
    }
});

// assign
$(document).ready(function() {
    let selectedClasses = $('#assignClass').data('selected'); // Get saved classes from data attribute
    
    $('#assignClass').select2({
        placeholder: 'Select Class',
        tags: true
    });

   
    
    if (selectedClasses.length > 0) {
        $('#assignClass').val(selectedClasses).trigger('change'); // Prepopulate Select2
    }
});




     $(document).ready(function() {
         $('#assignClass').select2({
             placeholder: 'Select Class',
             tags: true
         });
     });
</script>


<script>

  

// When the answer is changed, update the mydur value and send it to the server
let answers = []; // Array to store answers
 const currentUserID = {{ auth()->user()->id }};
// Function to store the answer when a student selects an option
$("input[name^='studentAns']").change(function () {
    const questionIndex = $(this).attr("name").replace("studentAns", "");
    const studentAns = $(`input[name='studentAns${questionIndex}']:checked`).val();
    const quesid = $(`#quesid${questionIndex}`).val();
    const correctAnswer = $(`#answer${questionIndex}`).val();

   
    const existingAnswerIndex = answers.findIndex((ans) => ans.quesid === quesid);
    if (existingAnswerIndex !== -1) {
        // Update the existing answer
        answers[existingAnswerIndex].studentAnswer = studentAns;
    } else {
        // Add a new answer
        answers.push({
            userID: "currentUserID,", // Replace with the logged-in user's ID
            quesid: quesid,
            studentAnswer: studentAns,
            answer: correctAnswer,
        });
    }
});

// Submit all answers when the student clicks "Submit"
$("#submitBtn").click(function () {
    alert("Submitting your answers...");
    $.ajax({
        url: "/cbt/student/submit-answers", // Backend endpoint
        type: "POST",
        data: {
            answers: answers,
            _token: "{{ csrf_token() }}", // CSRF token for security
        },
        success: function (response) {
            console.log("All answers submitted successfully");
            alert("Your answers have been submitted!");
            window.location.href = "/student/dashboard"; // Redirect after submission
        },
        error: function (xhr, status, error) {
            console.error("Error submitting answers:", error);
            console.error("Response Text:", xhr.responseText); // Log the response text
            alert("An error occurred while submitting your answers. Please try again.");
        },
    });
});


    document.getElementById('add-question-btn').addEventListener('click', function () {

     
        let wrapper = document.getElementById('questions-wrapper');
        let blocks = wrapper.querySelectorAll('.question-block');
        let lastBlock = blocks[blocks.length - 1];
        let newBlock = lastBlock.cloneNode(true);
    
        // Clear input values
        newBlock.querySelectorAll('input, textarea, select').forEach(el => {
            el.value = '';
        });
    
        wrapper.appendChild(newBlock);
    });
    </script>

<script>
    $(document).ready(function() {
     
        $('#subject_id, #term_id, #class_id').on('change', function() {
          
            var subID = $(this).val();
            var classID = $('#class_id').val();
            var termID = $('#term_id').val();

      
           if (subID && classID && termID) {
                
                $.ajax({
                    url: '/get-topics/' + subID + '/' + classID + '/' + termID,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#noteID').empty();
                        $('#noteID').append('<option selected value="">Choose...</option>');
                        $.each(data, function(index, topic) {
                            $('#noteID').append('<option value="'+ topic.id +'">'+ topic.topic +'</option>');
                        });
                    },
                    error: function() {
                        $('#noteID').empty();
                        $('#noteID').append('<option selected value="">No lesson found</option>');
                    }
                });
            } else {
                $('#noteID').empty();
                $('#noteID').append('<option selected value="">Choose...</option>');
            }
        });
    });
  


    $(document).ready(function() {
    $('#subject, #session, #term, #class, #exam_type').on('change', function() {
        var exam_type = $('#exam_type').val();
        var classID = $('#class').val();
        var termID = $('#term').val();
        var sessionID = $('#session').val();
        var subID = $('#subject').val();

        if (subID && classID && termID && sessionID && exam_type) {
            $.ajax({
                url: '/get-available-exam/' + subID + '/' + classID + '/' + termID + '/' + sessionID + '/' + exam_type,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    if (data.questions_exist) {
                        $('#start').show();
                        $('#end').show();
                    } else {
                        $('#start').hide();
                        $('#end').hide();
                    }
                },
                error: function() {
                    $('#start').hide();
                    $('#end').hide();
                }
            });
        } else {
            $('#start').hide();
            $('#end').hide();
        }
    });
});
      /* student Report Chart */
      function loadMyResultsChart() {
        // Fetch data from the backend

        $.ajax({
            url: '/get-my-scores-chart', // Ensure this matches the route
            type: 'GET',
            dataType: 'json',
            success: function (data) {
                if (data.error) {
                    console.error(data.error);
                    document.getElementById('my-chart').innerHTML = '<p>No data available</p>';
                    return;
                }

                // Transform the scores data into the format required by the chart
                const terms = ['First Term', 'Second Term', 'Third Term'];
                const termColors = ['#0162e8', '#f93a5a', '#f7a556']; // Colors for each term
                const seriesData = terms.map((termName, termIndex) => {
                    const termData = data.scores.find(score => score.term === termIndex + 1); // Find scores for the term
                    return {
                        name: termName,
                        data: termData ? termData.scores.map(score => parseInt(score) || 0) : Array(data.subjects.length).fill(0), // Fill missing scores with 0
                    };
                });

                // Chart options
                var options1 = {
                    series: seriesData,
                    chart: {
                        height: 256,
                        type: "bar",
                        toolbar: {
                            show: false,
                        },
                        fontFamily: 'Nunito, sans-serif',
                    },
                    dataLabels: {
                        enabled: false
                    },
                    stroke: {
                        show: true,
                        width: 2,
                        endingShape: 'rounded',
                        colors: ['transparent'],
                    },
                    grid: {
                        borderColor: '#f3f3f3',
                        xaxis: {
                            lines: {
                                show: false
                            }
                        },
                    },
                    xaxis: {
                        categories: data.subjects, // Subjects as categories
                        axisBorder: {
                            show: false,
                        },
                        axisTicks: {
                            show: false,
                        },
                    },
                    yaxis: {
                        axisBorder: {
                            show: false,
                        },
                    },
                    legend: {
                        show: true, // Show legend for terms
                    },
                    colors: termColors, // Colors for each term
                    plotOptions: {
                        bar: {
                            columnWidth: "45%",
                            endingShape: 'rounded',
                        }
                    },
                    fill: {
                        opacity: 1
                    },
                    tooltip: {
                        y: {
                            formatter: function (val) {
                                return val + " points";
                            }
                        }
                    }
                };

                // Render the chart
                document.getElementById('my-chart').innerHTML = ''; // Clear previous chart
                var chart1 = new ApexCharts(document.querySelector("#my-chart"), options1);
                chart1.render();

                // Display the top my-chart's name
                document.getElementById('top-student-name').innerText = `Top Student: ${data.student_name || 'N/A'}`;
            },
            error: function (xhr, status, error) {
                console.error('Error fetching data:', error);
                document.getElementById('my-chart').innerHTML = '<p>Error loading data</p>';
            }
        });
    }

    // Call the function to load the chart
    loadMyResultsChart();


   
    </script>
