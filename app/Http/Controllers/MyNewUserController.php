<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Session;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use App\Models\Clazz;
use App\Models\ExamRecord;
use App\Models\LoginSession;
use Illuminate\Support\Facades\DB;

class MyNewUserController extends Controller
{
    public function show()
{
    try {
  //      $me = Auth::guard('user')->user(); // Use the user guard
//        $staffInfo = User::where('id', $me->id)->first();

        $staffs = User::whereNotIn('role', ['admin'])
            ->where('status', '=', 1)
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        $sessions = Session::all();
        $classes = Clazz::all();
        $subjects = Subject::all();

        $students = Student::with('clazz')
            ->whereNull('status')
            ->orWhere('status', '=', "")
            ->orWhereNull('id')
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        $noStudent = Student::whereNull('status')->count();
        $noStaff = User::where('status', '=', 1)->count();

        // most recent session
        $recentSession = Session::orderBy('id', 'desc')->limit(1)->first();

        // top 5 best students
        $bestStudents = ExamRecord::with('students')
            ->select('userID', DB::raw('SUM(test + test_two + exam) AS totalTestExam'))
            ->where('session', $recentSession->id)
            ->groupBy('userID')
            ->orderByDesc('totalTestExam')
            ->limit(5)
            ->get();

        // top student
        $topStudent = ExamRecord::select('userID', DB::raw('SUM(test + test_two + exam) AS totalScore'))
            ->where('session', $recentSession->id)
            ->groupBy('userID')
            ->orderByDesc('totalScore')
            ->first();

        $topStudentName = null;
        $firstTermTotal = 0;
        $secondTermTotal = 0;
        $thirdTermTotal = 0;

        if ($topStudent) {
            $student = Student::find($topStudent->userID);
            $topStudentName = $student ? $student->surname . ' ' . $student->firstName : 'N/A';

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

        // login sessions
        $loginSessions = LoginSession::orderBy('id', 'desc')->limit(5)->get();

        // ✅ API response format
        return response()->json([
            'success' => true,
            'data' => [
                'staffs' => $staffs,
                'sessions' => $sessions,
                'classes' => $classes,
                'students' => $students,
                'noStudent' => $noStudent,
                'noStaff' => $noStaff,      
                'recentSession' => $recentSession,
                'topStudentName' => $topStudentName,
                'firstTermTotal' => $firstTermTotal,
                'secondTermTotal' => $secondTermTotal,
                'thirdTermTotal' => $thirdTermTotal,
                'bestStudents' => $bestStudents,
    //            'staffInfo' => $staffInfo,
                'subjects' => $subjects,
                'loginSessions' => $loginSessions,
            ],
            'message' => 'Dashboard data retrieved successfully',
        ], 200);

    } catch (\Exception $e) {
        // ✅ Error response
        return response()->json([
            'success' => false,
            'data' => null,
            'message' => 'Failed to retrieve dashboard data: ' . $e->getMessage(),
        ], 500);
    }
}
}
