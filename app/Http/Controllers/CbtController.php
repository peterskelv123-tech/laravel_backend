<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CBT;
use App\Models\Clazz;
use App\Models\ExamSetting;
use App\Models\Session;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Term;
use App\Models\User;
use App\Models\StudentAnswer;
use App\Models\CbtScore;
use Illuminate\Support\Facades\Auth;

class CbtController extends Controller
{

    public function  index()
    {


        $sessions = Session::all();
        $classes = Clazz::all();
        $terms = Term::all();

        $subjects = Subject::all();

        $me = Auth::guard('user')->user(); // Use the user guard
        $staffInfo = User::where('id', $me->id)->first();

        $noStudent = Student::where('status', '=', NULL)
        ->count();
        $noStaff = User::where('status', '=', 1)
        ->count();



        // $topics =   \App\Models\Elearning::all();

        return view('cbt.welcome')->with(compact('noStudent', 'noStaff', 'sessions', 'terms', 'classes', 'subjects', 'staffInfo'));
    }
    // store  question

    function store(Request $request)
    {
        // Validate the form inputs
        $validated = $request->validate([
            'term' => 'required|exists:term,id',
            'class' => 'required|exists:class,id',
            'subject' => 'required|exists:subjects,id',
            'session' => 'required|exists:session,id',
            'examType' => 'required|',
            'question' => 'required|array',
            'optionA' => 'required|array',
            'optionB' => 'required|array',
            'optionC' => 'required|array',
            'optionD' => 'required|array',
            'answer' => 'required|array',
        ]);

        // Save the question to the database
       // Loop through each question and save it
        foreach ($request->question as $index => $question) {
            CBT::create([
                'term'     => $request->term,
                'class'    => $request->class,
                'subject'  => $request->subject,
                'exam_type' => $request->examType,
                'session' => $request->session,
                'question' => $question,
                'optionA'  => $request->optionA[$index],
                'optionB'  => $request->optionB[$index],
                'optionC'  => $request->optionC[$index],
                'optionD'  => $request->optionD[$index],
                'answer'   => $request->answer[$index],
            ]);
        }

        // Redirect back with a success message
        return redirect()->back()->with('success', 'Question saved successfully!');
    }


    // process questionbank to get questions
    function process_all_question(Request $request)
    {

        $session = $request->session;
        $subject = $request->subject;
        $term = $request->term;
        $class = $request->class;
        $examType = $request->examType;


        return redirect("/cbt/questionbanks/{$session}/{$class}/{$term}/{$subject}/{$examType}");
}

    // get questionbank
    function get_questionbank($session, $class, $term, $subject, $examType)
    {
        $me = Auth::guard('user')->user(); // Use the user guard
        $staffInfo = User::where('id', $me->id)->first();

        $noStudent = Student::where('status', '=', NULL)
        ->count();
        $noStaff = User::where('status', '=', 1)
        ->count();
        //get the session, class, term and subject id
        $sessionID = Session::where('session', $session)->value('id');
        $termID = Term::where('term', $term)->value('id');
        $classID = Clazz::where('class', $class)->value('id');
        $subjectID = Subject::where('subject', $subject)->value('id');

       
        // Get the question bank for the specified session, class, term, and subject
        
        $questions = CBT::where('session', $sessionID)
            ->where('class', $classID)
            ->where('term', $termID)
            ->where('subject', $subjectID)
            ->where('exam_type', $examType)
            ->get();

            

        return view('cbt.questionbank')->with(compact('questions', 'staffInfo', 'noStudent', 'noStaff'));
    }

    // edit question
    function edit($id)
    {
        $question = CBT::find($id);
        $sessions = Session::all();
        $classes = Clazz::all();
        $terms = Term::all();

        $subjects = Subject::all();

        $me = Auth::guard('user')->user(); // Use the user guard
        $staffInfo = User::where('id', $me->id)->first();

        $noStudent = Student::where('status', '=', NULL)
        ->count();
        $noStaff = User::where('status', '=', 1)
        ->count();



        // $topics =   \App\Models\Elearning::all();

        return view('cbt.edit-question')->with(compact('noStudent', 'noStaff', 'sessions', 'terms', 'classes', 'subjects', 'question', 'staffInfo'));
    

    }

    // update question
    function update(Request $request, $id)
    {
        // Validate the form inputs
        $validated = $request->validate([
            'term' => 'required|exists:term,id',
            'class' => 'required|exists:class,id',
            'subject' => 'required|exists:subjects,id',
            'session' => 'required|exists:session,id',
            'examType' => 'required|',
            'question' => 'required',
            'optionA' => 'required',
            'optionB' => 'required',
            'optionC' => 'required',
            'optionD' => 'required',
            'answer' => 'required',
        ]);

        // Update the question in the database
        $question = CBT::find($id);
        $question->update([
            'term'     => $request->term,
            'class'    => $request->class,
            'subject'  => $request->subject,
            'exam_type' => $request->examType,
            'session'  => $request->session,
            'question' => $request->question,
            'optionA'  => $request->optionA,
            'optionB'  => $request->optionB,
            'optionC'  => $request->optionC,
            'optionD'  => $request->optionD,
            'answer'   => $request->answer,
        ]);

        // Redirect back with a success message
        return redirect()->back()->with('success', 'Question updated successfully!');
    }

    // delete question
    function delete($id)
    {
        $question = CBT::find($id);
        $question->delete();

        return redirect()->back()->with('success', 'Question deleted successfully!');
    }

   // set time dashboard
public function  setTime()
{


    $sessions = Session::all();
    $classes = Clazz::all();
    $terms = Term::all();

    $subjects = Subject::all();

    $me = Auth::guard('user')->user(); // Use the user guard
    $staffInfo = User::where('id', $me->id)->first();

    $noStudent = Student::where('status', '=', NULL)
    ->count();
    $noStaff = User::where('status', '=', 1)
    ->count();



    // $topics =   \App\Models\Elearning::all();

    return view('cbt.set-examtime')->with(compact('noStudent', 'noStaff', 'sessions', 'terms', 'classes', 'subjects', 'staffInfo'));
}


// process exam and set time for each exam
public function setExamTime(Request $request)
{
    $validated = $request->validate([
        'session' => 'required|exists:session,id',
        'class' => 'required|exists:class,id',
        'term' => 'required|exists:term,id',
        'subject' => 'required|exists:subjects,id',
        'exam_type' => 'required|string',
        'start_time' => 'required|date',
        'end_time' => 'required|date|after:start_time',
    ]);

    // Use updateOrCreate to either update or create the record
    ExamSetting::updateOrCreate(
        [
            'session' => $validated['session'],
            'class' => $validated['class'],
            'term' => $validated['term'],
            'subject' => $validated['subject'],
            'exam_type' => $validated['exam_type'],
        ],
        [
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
        ]
    );

    return redirect()->back()->with('success', 'Exam settings saved successfully!');

}


// get avaliable exam

public function getAvalaibleExam($subID, $classID, $termID, $sessionID, $exam_type)
    {
        // Fetch all avalable exam that belong to the specified subject
        $questionsExist = CBT::where('subject', $subID)
        ->where('term', $termID)
        ->where('class', $classID)
        ->where('session', $sessionID)
        ->where('exam_type', $exam_type)
        ->exists();

         // Return a JSON response
    return response()->json([
        'questions_exist' => $questionsExist,
    ]);
    }


    public function viewCbt($session, $term, $class, $subject, $examType)
    {
        // Fetch the authenticated student's admission number
        $user = auth()->user()->id; // Assuming the student is authenticated
    
        // Check if the student has already completed the exam
        $completedExam = CbtScore::where('session', $session)
            ->where('term', $term)
            ->where('class', $class)
            ->where('subject', $subject)
            ->where('userID', $user)
            ->first();
    
        if ($completedExam) {
            return view('student.exam-completed', compact('completedExam'));
        }
    
        // Fetch questions for the exam
        $questions = CBT::where('session', $session)
            ->where('term', $term)
            ->where('class', $class)
            ->where('subject', $subject)
            ->where('exam_type', $examType)
            ->inRandomOrder()
            ->get();
            // find session name, class name, subject name, term name

        $session = Session::where('id', $session)->value('session');
        $class = Clazz::where('id', $class)->value('class');
        $subject = Subject::where('id', $subject)->value('subject');
        $term = Term::where('id', $term)->value('term');
        // Fetch student details
        $student = Student::where('id', $user)->first();


        //find their id
        $sessionID = Session::where('session', $session)->value('id');
      $termID = Term::where('term', $term)->value('id');
      $classID = Clazz::where('class', $class)->value('id');
      $subjectID = Subject::where('subject', operator: $subject)->value('id');
        //fetch exam start and end time
        $examTime = ExamSetting::where('session', $sessionID)
            ->where('term', $termID)
            ->where('class', $classID)
            ->where('subject', $subjectID)
            ->where('exam_type', $examType)
            ->first();
       
        return view('student.view-cbt', compact('questions', 'student', 'session', 'term', 'class', 'subject', 'examType', 'examTime'));
    }

 
    
    public function submitAnswers(Request $request)
    {
        
    
        $request->validate([
            'answers' => 'required|array',
            'answers.*.userID' => 'required|exists:studentusers,id',
            'answers.*.quesid' => 'required|exists:questionbank,id',
            'answers.*.studentAnswer' => 'required|string',
            'answers.*.answer' => 'required|string',
        ]);
        \Log::info($request->all());
    
        foreach ($request->answers as $answer) {
            StudentAnswer::updateOrCreate(
                [
                    'userID' => $answer['userID'],
                    'quesid' => $answer['quesid'],
                ],
                [
                    'studentAnswer' => $answer['studentAnswer'],
                    'answer' => $answer['answer'],
                ]
            );
        }
        
        return response()->json(['message' => 'Answers submitted successfully']);
    }

   public function congrats($quesid, $userID)
{
    // Count the number of correct answers
    $correctAnswers = StudentAnswer::with('question','student')->where('quesid', $quesid)
        ->where('userID', $userID)
        ->whereColumn('answer', 'studentAnswer')
        ->count();
        dd($correctAnswers);

        

    // Fetch the student's answer record
    $studentAnswer = StudentAnswer::where('quesid', $quesid)
        ->where('userID', $userID)
        ->first();

    if ($studentAnswer) {
        // Save the score
        CbtScore::create([
            'session'     => $studentAnswer->session ?? null,
            'term'        => $studentAnswer->term ?? null,
            'class'       => $studentAnswer->class ?? null,
            'admissionNo' => $studentAnswer->admissionNo ?? null,
            'subject'     => $studentAnswer->subject ?? null,
            'test'        => $correctAnswers,
        ]);
    }

    return view('student.congrats', compact('correctAnswers'));
}

}
