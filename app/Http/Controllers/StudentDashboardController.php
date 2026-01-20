<?php

namespace App\Http\Controllers;

use App\Models\ExamRecord;
use App\Models\Session;
use App\Models\Student;
use App\Models\Promotedstudent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StudentDashboardController extends Controller
{
    // dashboard 
    public function dashboard()
    {
        $me = Auth::guard('student')->user(); // Use the user guard
        $studentInfo = Promotedstudent::with('student', 'clazz',)->where('userID', $me->id)->orderByDesc('id')->first();
       
        $recentSession = Session::orderBy('id', 'desc')->limit(1)->first();
        // Fetch the top 1 student based on total scores
        $topStudent = ExamRecord::select('userID', DB::raw('SUM(test + test_two + exam) AS totalScore'))
            ->where('session', $recentSession->id)
            ->where('userID', $me->id)
            ->groupBy('userID')
            ->first();
        
        $topStudentName = null;
        $firstTermTotal = 0;
        $secondTermTotal = 0;
        $thirdTermTotal = 0;

        if ($topStudent) {
            // Fetch the student's name
            
            // Fetch the student's name from the Student model
             $student = Student::find($topStudent->userID);
            $topStudentName = $student ? $student->surname . '  ' . $student->firstName : 'N/A';

            // Calculate total scores for each term for the top student
            $firstTermTotal = ExamRecord::where('userID', $topStudent->userID)
                ->where('session', $recentSession->id)
                ->where('term', 1)
                ->sum(DB::raw('test + test_two + exam'));

            $secondTermTotal = ExamRecord::where('userID', $topStudent->userID)
                ->where('session', $recentSession->id)
                ->where('term', 2)
                ->sum(DB::raw('test + test_two + exam'));

            $thirdTermTotal = ExamRecord::where('userID', $topStudent->userID)
                ->where('session', $recentSession->id)
                ->where('term', 3)
                ->sum(DB::raw('test + test_two + exam'));
        }

        
        $bestStudents = ExamRecord::with('students')            
        ->select('userID', DB::raw('SUM(test + test_two + exam) AS totalTestExam'))
            ->where('session', $recentSession->id)
            ->groupBy('userID')
            ->orderByDesc('totalTestExam')
            ->limit(5)
            ->get();

        return view('student.dashboard')->with(compact(
            'recentSession',
            'topStudentName',
            'firstTermTotal',
            'secondTermTotal',
            'thirdTermTotal',
            'bestStudents',
            'studentInfo'

        ));
    }

    public function getMyScoresChart(Request $request)
    {
        
       
        $me = Auth::guard('student')->user(); // Use the student guard
        // Get the most recent session
        $recentSession = Session::orderBy('id', 'desc')->limit(1)->value('id');
    
        // Fetch the top 1 student based on total scores
            // Fetch the top 1 student based on total scores
            $topStudent = ExamRecord::select('userID', DB::raw('SUM(test + test_two + exam) AS totalScore'))
            ->where('session', $recentSession)
            ->where('userID', $me->id)
            ->groupBy('userID')
            ->first();
    
        if (!$topStudent) {
            return response()->json(['error' => 'No data found'], 404);
        }
    
        // Fetch the student's name from the Student model
        $student = Student::find($topStudent->userID);
    
        // Fetch the scores for each subject and term for the top student
        $examRecords = ExamRecord::select('subject', 'term', DB::raw('SUM(test + test_two + exam) AS totalScore'))
            ->where('userID', $topStudent->userID)
            ->where('session', $recentSession)
            ->groupBy('subject', 'term') // Group by both subject and term
            ->with('subjects') // Assuming a relationship exists
            ->get();
    
        // Prepare data for the chart
        $subjects = [];
        $scoresByTerm = [];
    
        foreach ($examRecords as $record) {
            $subjectName = $record->subjects->subject; // Assuming a `subject` relationship exists
            $term = $record->term;
    
            // Add the subject to the list if not already added
            if (!in_array($subjectName, $subjects)) {
                $subjects[] = $subjectName;
            }
    
            // Initialize the term's scores array if not already initialized
            if (!isset($scoresByTerm[$term])) {
                $scoresByTerm[$term] = array_fill(0, count($subjects), 0); // Fill with 0 for all subjects
            }
    
            // Add the score to the correct term and subject index
            $subjectIndex = array_search($subjectName, $subjects);
            $scoresByTerm[$term][$subjectIndex] = $record->totalScore;
        }
    
        // Prepare the scores array for the chart
        $scores = [];
        foreach ($scoresByTerm as $term => $termScores) {
            $scores[] = [
                'term' => $term,
                'scores' => $termScores,
            ];
        }
    
        return response()->json([
            'student_name' => $student->name, // Top student's name
            'subjects' => $subjects,         // Subjects
            'scores' => $scores,             // Scores grouped by term
        ]);
    }
}
