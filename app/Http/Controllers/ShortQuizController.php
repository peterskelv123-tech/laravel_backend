<?php

namespace App\Http\Controllers;

use App\Models\CBT;
use App\Models\Clazz;
use App\Models\Elearning;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Term;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShortQuizController extends Controller
{
    public function store(Request $request)
    {
        // Validate the form inputs
        $validated = $request->validate([
            'term' => 'required|exists:term,id',
            'class' => 'required|exists:class,id',
            'subject' => 'required|exists:subjects,id',
            'noteID' => 'required|exists:enote,id',
            'question' => 'required|array',
            'optionA' => 'required|array',
            'optionB' => 'required|array',
            'optionC' => 'required|array',
            'optionD' => 'required|array',
            'answer' => 'required|array',
           
        ]);

        // Save the question to the database
        // Assuming you have a `Question` model
        foreach ($request->question as $index => $question) {
            CBT::create([
                'term'     => $request->term,
                'class'    => $request->class,
                'subject'  => $request->subject,
                'noteID'   => $request->noteID,
                'exam_type' => 'Quiz',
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

    public function getTopicBySub($subID, $classID, $termID)
    {
        // Fetch all topics that belong to the specified subject
        $topics = Elearning::where('subject', $subID)
        ->where('term', $termID)
        ->where('class', $classID)
        ->get();

        // Return the topics as JSON
        return response()->json($topics);
    }


    // get all quiz
    function get_quiz(){
        $quizzes = CBT::all();
        $me = Auth::guard('user')->user(); // Use the user guard
        $staffInfo = User::where('id', $me->id)->first();

        $noStudent = Student::where('status', '=', NULL)
        ->count();
        $noStaff = User::where('status', '=', 1)
        ->count();
        $staffInfo = User::where('id', $me->id)->first();
        return view('elearning.quiz', compact('quizzes', 'staffInfo', 'noStudent', 'noStaff'));
    }

    // delete quiz by id
    function delete_quiz($id){
        $quiz = CBT::find($id);
        if ($quiz) {
            $quiz->delete();
            return redirect()->back()->with('success', 'Quiz deleted successfully!');
        } else {
            return redirect()->back()->with('error', 'Quiz not found!');
        }
    }

    
    function edit_quiz($id){

        $classes = Clazz::all();
        $terms = Term::all();
        $subjects = Subject::all();
        $quiz = CBT::find($id);
        $topics = Elearning::where('topic', $quiz->topic);
        $me = Auth::guard('user')->user(); // Use the user guard
        $staffInfo = User::where('id', $me->id)->first();

        $noStudent = Student::where('status', '=', NULL)
        ->count();
        $noStaff = User::where('status', '=', 1)
        ->count();
        if ($quiz) {
            return view('elearning.edit-quiz', compact('quiz', 'classes', 'terms', 'subjects', 'topics', 'staffInfo', 'noStudent', 'noStaff'));
        } else {
            return redirect()->back()->with('error', 'Quiz not found!');
        }
    }


    // update quiz
    function update_quiz(Request $request, $id){
        // Validate the form inputs
        $validated = $request->validate([
            'term' => 'required|exists:term,id',
            'class' => 'required|exists:class,id',
            'subject' => 'required|exists:subjects,id',
            'noteID' => 'required|exists:enote,id',
            'question' => 'required',
            'optionA' => 'required',
            'optionB' => 'required',
            'optionC' => 'required',
            'optionD' => 'required',
            'answer' => 'required',
           
        ]);

        // Save the question to the database
        // Assuming you have a `Question` model
       
            CBT::where('id', $id)->update([
                'term'     => $request->term,
                'class'    => $request->class,
                'subject'  => $request->subject,
                'noteID'   => $request->noteID,
                'exam_type' => 'Quiz',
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

}
