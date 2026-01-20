<?php

use App\Http\Controllers\CbtController;
use App\Http\Controllers\ClazzController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Elearning\DashboardController as ElearningDashboardController;
use App\Http\Controllers\Elearning\QuizController;
use App\Http\Controllers\ElearningController;
use App\Http\Controllers\ElearningDashboardController as ControllersElearningDashboardController;
use App\Http\Controllers\ExamRecordContoller;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\ShortQuizController;
use App\Http\Controllers\studentCommentController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\AuthenticationController;
use App\Models\Clazz;
use App\Models\ExamSetting;
use App\Models\Promotedstudent;
use App\Models\Session;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Term;
use App\Models\User;
use App\Models\Elearning;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
// use Illuminate\Support\Facades\Artisan;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// student portal
Route::get('/staff/login', function () {
    return view('login');
}); // login page
Route::post('/staff/login', [AuthenticationController::class, 'staffLogin'])->name('staff.login');  // login

// Route::get('/linkstorage', function () {
//     Artisan::call('storage:link');
//     return 'Storage link created successfully.';
// });

// all my forms
Route::middleware('auth:user')->group(function () {

    Route::get('/about/lawalx', function () {
        return view('about-lawalx');
    }); // logout

    Route::get('/staff/logout', [AuthenticationController::class, 'staffLogout']); // logout

    Route::get('/process/{name}', function ($name) {

        $sessions = Session::all();
        $classes = Clazz::all();
        $terms = Term::all();
        $subjects = Subject::all();
        return view('form.forms')->with(compact('sessions', 'classes', 'terms', 'subjects', 'name'));
    })->name('process');
    Route::get('/staff', [UserController::class, 'all_staff'])->name('allstaff.show');

    Route::post('/staff/update/{id}', [UserController::class, 'updateStaff'])->name('staffUpdate');
    Route::get('/staff/delete/{id}', [UserController::class, 'deleteStaff'])->name('deleteStaff.show'); // delete staff

    Route::get('/staff/profile', [UserController::class, 'myProfile'])->name('myprofile'); // my profile

    Route::get('/staff/{id}', [UserController::class, 'editStaff'])->name('editStaff.show'); // edit staff


    Route::post('/staff/profile/update', [UserController::class, 'updateMyProfile'])->name('staff.update'); // update myself as staff profile

    // Add a New Session
    Route::post('/addSession', [SessionController::class, 'store'])->name('session.store');
    // Add a New class
    Route::post('/addClass', [ClazzController::class, 'store'])->name('class.store');
    // Add a New class
    Route::post('/addSubject', [SubjectController::class, 'store'])->name('subject.store');



    // View Student by class
    Route::get('/view-student/{session}/{class}', function ($session, $class) {
        $findSessionName = Session::where('session', $session)->first();
        $findClassName = Clazz::where('class', $class)->first();
        $me = Auth::guard('user')->user(); // Use the user guard
        $staffInfo = User::where('id', $me->id)->first();

        $noStudent = Student::where('status', '=', NULL)
            ->count();
        $noStaff = User::where('status', '=', 1)
            ->count();

        $promotedStudents = Promotedstudent::with('student:id,surname,firstName,lastName,admissionNo,passport')
            ->where('deleteStatus', '!=', 1)
            ->where('session', '=', $findSessionName->id)
            ->where('class', '=', $findClassName->id)
            ->orderBy('id', 'desc')
            ->get();


        return view('view-student', ['session' => $session, 'class' => $class])->with(compact('promotedStudents', 'findSessionName', 'findClassName', 'staffInfo', 'noStudent', 'noStaff'));
    });

    // Dashboard
    Route::get('/', [DashboardController::class, 'recently_added_student'])->name('recent.students');


    // Add Staff
    Route::post('/submit', [UserController::class, 'create'])->name('users.create');
    //Add Student
    Route::post('/submitStudenxt', [StudentController::class, 'create'])->name('student.create');
    // upload student csv
    Route::post('/students/upload', [StudentController::class, 'processUpload'])->name('students.upload.process');

    // process view student
    Route::get('/processViewStudent', [StudentController::class, 'process_view_student'])->name('student.process');

    //process promoted student
    Route::get('/processPromoteStudent', [StudentController::class, 'process_promote_student'])->name('promote.process');

    // promote student and insert into  promotedstudents
    Route::POST('/promoting', [StudentController::class, 'submit_promoted_student'])->name('promoting.student');


    // view student singular by admission
    Route::get('/view-student/{id}', [StudentController::class, 'edit'])->name('student.edit');

    // View Staffs
    Route::get('/', [UserController::class, 'show'])->name('welcome');
    Route::get('/get-top-student-scores', [UserController::class, 'getTopStudentScores']); // top 1 student

    // Update Student
    Route::post('/update-student/{id}', [StudentController::class, 'update'])->name('student.update');

    //Delete Student
    Route::get('/delete/{admissionNo}', [StudentController::class, 'delete_student'])->name('student.delete');

    // View All studeny
    Route::get('/all-student', [StudentController::class, 'all_student'])->name('allStudent.show');
    Route::get('/promote-student/{session}/{class}', [StudentController::class, 'promote_student'])->name('student.promote');


    // Clearnce 
    Route::get('/clearance/{session}/{term}/{class}', [StudentController::class, 'clearance'])->name('clearance');
    Route::get('/processClearance', [StudentController::class, 'process_clearance'])->name('clearance.process');
    Route::post('/submitClearance', [StudentController::class, 'submit_clearance'])->name('submit.clearance');
    Route::post('/deleteClearance', [StudentController::class, 'delete_clearance'])->name('delete.clearance');


    // Process Record
    Route::get('/processRecord', [ExamRecordContoller::class, 'process_record'])->name('record.process');
    Route::get('/examAndRecord/{session}/{term}/{class}/{subject}', [ExamRecordContoller::class, 'list_of_student'])->name('student.list');

    Route::post('/submitScores', [ExamRecordContoller::class, 'submit_student_scores'])->name('submit.scores');
    Route::post('/exportScoresheet/{session}/{term}/{class}/{subject}', [ExamRecordContoller::class, 'exportScores'])->name('export.scores'); // export scoresheet
    Route::post('/import-scores', [ExamRecordContoller::class, 'importScores'])->name('import.scores');

    // View Score sheet
    Route::get('/processViewScoreSheet', [ExamRecordContoller::class, 'process_view_scoreSheet'])->name('viewScoreSheet.process');
    Route::get('/scoreSheet/{session}/{term}/{class}/{subject}', [ExamRecordContoller::class, 'scoreSheet_list_of_student'])->name('scoreSheetstudent.list');

    // eDIT AND UPDATE SCORES
    Route::get('/editScores/{id}', [ExamRecordContoller::class, 'edit'])->name('edit.score');
    Route::get('/edit/{id}', [ExamRecordContoller::class, 'edit'])->name('edit.score');
    Route::post('/update/{id}', [ExamRecordContoller::class, 'update'])->name('update.score');

    // Delete Score
    Route::get('/deleteScore/{id}', [ExamRecordContoller::class, 'delete'])->name('delete.score');



    // View Broad sheet
    Route::get('/processViewBroadSheet', [ExamRecordContoller::class, 'process_view_broadSheet'])->name('viewBroadSheet.process');
    Route::get('/broadSheet/{session}/{term}/{class}', [ExamRecordContoller::class, 'broadSheet_list_of_student', 'find_student'])->name('broadSheetstudent.list');

    // View Report Sheet
    Route::get('/processViewReportSheet', [ExamRecordContoller::class, 'process_view_reportSheet'])->name('viewReportSheet.process');
    Route::get('/reportSheet/{session}/{class}', [ExamRecordContoller::class, 'reportSheet_list_of_student'])->name('reportSheetstudent.list');
    Route::get('/report/{session}/{term}/{class}/{admissionNo}', [ExamRecordContoller::class, 'report'])->name('report');

    // Comment Student
    Route::get('/processCommentStudent', [ExamRecordContoller::class, 'process_comment'])->name('comment.process');

    Route::get('/comment/{session}/{term}/{class}', [ExamRecordContoller::class, 'comment_student'])->name('student.comment');

    Route::post('/submitComment', [ExamRecordContoller::class, 'assign_comment'])->name('submit.comment');

    // Rouet::get('/comment/{session}/{term}/{class}', ExamRecordContoller::class, '')
    // Route::get('/portal/student', function () {
    //     return view('index', [
    //         'heading' => 'Student information',
    //         'studentInfo' => [
    //             [
    //                 'id'=> 1,
    //                 'fullname' => 'Lawal Sherif Oyetola',
    //                 'Class' => 'SSS 3',
    //                 'School' => 'Tender Steps'
    //             ],
    //             [
    //                 'id' => 2,
    //                 'fullname' => 'Balogun Hadrat',
    //                 'Class' => 'SSS 3',
    //                 'School' => 'Tender Steps'
    //             ]
    //         ]
    //     ]);
    // });

    // Route::get('/portal/student/{id}', function($id){
    //     return view('studentEdit', $id);
    // });

    Route::get('/elearning/dashboard', [ElearningController::class, 'index'])->name('dashboard');
    Route::post('/elearning/add/enote', [ElearningController::class, 'store'])->name('submit.enote');
    Route::post('/elearning/add/quiz', [ShortQuizController::class, 'store'])->name('submit.quiz');
    Route::get('/get-topics/{subID}/{classID}/{termID}', [ShortQuizController::class, 'getTopicBySub']); // get topic by subject

    //enote
    Route::get('/processElearningNotes', [ElearningController::class, 'process_all_notes'])->name('notes.process');
    Route::get('/elearning/notes/{class}/{term}/{subject}', [ElearningController::class, 'all_notes'])->name('view.enote'); // get all notes
    Route::get('/note/{id}', [ElearningController::class, 'edit_note'])->name('edit.note'); // edit note
    Route::post('/update/note/{id}', [ElearningController::class, 'update_enote'])->name('update.note'); // update note
    Route::get('/delete/enote/{id}', [ElearningController::class, 'delete_enote'])->name('delete.note'); // delete note

    // quiz
    Route::get('/elearning/quiz', [ShortQuizController::class, 'get_quiz'])->name('view.quiz'); // get all quiz
    Route::get('/delete/quiz/{id}', [ShortQuizController::class, 'delete_quiz'])->name('delete.quiz'); // delete quiz
    Route::get('/quiz/{id}', [ShortQuizController::class, 'edit_quiz'])->name('edit.quiz'); // edit quiz
    Route::post('/update/quiz/{id}', [ShortQuizController::class, 'update_quiz'])->name('update.quiz'); // update quiz

    // cbt
    Route::get('/cbt/dashboard', [CbtController::class, 'index'])->name('dashboard.cbt'); // dashboard
    Route::get('/processQuestionBank', [CbtController::class, 'process_all_question'])->name('questions.process');
    Route::get('/cbt/questionbanks/{session}/{class}/{term}/{subject}/{examType}', [CbtController::class, 'get_questionbank'])->name('questionbanks'); // get all question
    Route::post('/cbt/add/question', [CbtController::class, 'store'])->name('submit.question'); // add question
    Route::get('/cbt/question/{id}', [CbtController::class, 'edit'])->name('edit.question'); // edit question
    Route::post('/cbt/update/question/{id}', [CbtController::class, 'update'])->name('update.question'); // update question
    Route::get('/delete/question/{id}', [CbtController::class, 'delete'])->name('delete.question'); // delete question
    Route::get('/cbt/examtime', [CbtController::class, 'setTime'])->name('examTime Dashbboard'); // set Exam time
    Route::post('/cbt/settime', [CbtController::class, 'setExamTime'])->name('set.examTime'); // set Exam time
    Route::get('/get-available-exam/{subID}/{classID}/{termID}/{sessionID}/{exam_type}', [CbtController::class, 'getAvalaibleExam']); // get topic by subject

});

// student portal
Route::get('/student/login', function () {
    return view('student.login');
}); // login page
Route::post('/student/login', [AuthenticationController::class, 'login'])->name('student.login');  // login


Route::middleware('auth:student')->group(function () {
    Route::get('/student/dashboard', [StudentDashboardController::class, 'dashboard'])->name('student.dashboard');  // Dashboard
    Route::get('/get-my-scores-chart', [StudentDashboardController::class, 'getMyScoresChart']); // get my chart
    Route::get('/student/report', [StudentController::class, 'myReport'])->name('student.report'); // view all report in session
    Route::get('/student/result/{session}/{term}/{class}', [StudentController::class, 'report'])->name('student.result'); // view my result 


    //e-lesson

    Route::get('/student/lesson/{term}/{subject?}', function ($term, $subject = null,) {

        $me = Auth::guard('student')->user();

        $myCurrentClass = PromotedStudent::where('userID', $me->id)->orderByDesc('id')->value('class');

        $term = Term::where('term', $term)->value('id');

        $mySubjects = Elearning::with('subjects')
            ->select('subject')
            ->where('class', $myCurrentClass)
            ->where('term', $term)
            ->groupBy('subject')
            ->get();

        $topics = collect(); // default empty

        if ($subject) {
            $topics = Elearning::where('subject', $subject)
                ->where('term', $term)
                ->where('class', $myCurrentClass)
                ->get();
        }

        return view('student.take-a-lesson', compact('myCurrentClass', 'mySubjects', 'topics'));
    });

    Route::get('/student/reading/{id}', [ElearningController::class, 'viewLesson'])->name('student.takeLesson'); // view my lesson note


    //Student to take CBT

    Route::get('/student/cbt/{term}/{exam_type}/{subject?}', function ($term, $exam_type, $subject = null) {

        $me = Auth::guard('student')->user();

        // current session 
        $currentSession = Session::all()->first()->orderByDesc('id')->value('id');

        //current class
        $myCurrentClass = PromotedStudent::where('userID', $me->id)->where('session', $currentSession)->orderByDesc('id')->value('class');


        // $term = Term::where('term', $term)->value('id');

        // check if exam is live


        $mySubjects = ExamSetting::with('subjects')

            ->where('exam_type', $exam_type)

            ->where('term', $term)
            ->where('class', $myCurrentClass)
            ->get();

        $topics = collect(); // default empty

        if ($subject) {
            $topics = Elearning::where('subject', $subject)
                ->where('term', $term)
                ->where('class', $myCurrentClass)
                ->get();
        }

        return view('student.take-cbt', compact('myCurrentClass', 'mySubjects', 'topics'));
    });

    //view cbt question

    Route::get('/student/cbt/question/{session}/{term}/{class}/{subject}/{exam_type}', [CbtController::class, 'viewCbt'])->name('student.view-cbt'); // view my cbt question by student


    Route::post('/cbt/student/submit-answers', [CbtController::class, 'submitAnswers'])->name('cbt.submit-answers');
    Route::get('/cbt/student/congrats', [CbtController::class, 'congrats'])->name('cbt.congrats');

    Route::get('/student/edit/profile', [StudentController::class, 'edit_myprofile'])->name('student.edit.profile'); // edit my profile

    Route::post('/student/update-profile', [StudentController::class, 'updateProfile'])->name('student.my-update-profile'); // update my profile



    Route::get('/student/logout', [AuthenticationController::class, 'studentLogout']); // logout
});
