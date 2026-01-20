<?php

namespace App\Http\Controllers;

use App\Models\Clazz;
use App\Models\ExamRecord;
use App\Models\LoginSession;
use App\Models\Promotedstudent;
use App\Models\Session;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function create(Request $request): RedirectResponse
    {
        $user = new User;
        $validated = $request->validate([
            'name' => 'bail|required',
            'username' => 'required',
            'email'  => 'required',
            'password' => 'required|max:8',
            'class' => 'nullable|array',
            'subject' => 'nullable|array',
        ]);
        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->username = $request->username;
        $user->email = $request->email;
        $user->password =  Hash::make($request->password);
        $user->role = $request->role;
        $user->class = $request->class ? implode(',', $request->class) : null; // Convert array to string
        $user->subject = $request->subject ? implode(',', $request->subject) : null; // Convert array to string

        $user->status = 1;
        $user->save();

        return redirect('/')->with('success', 'Teacher added successfully');
    }

    public function show()
    {
        $me = Auth::guard('user')->user(); // Use the user guard
        $staffInfo = User::where('id', $me->id)->first();

        $staffs = User::whereNotIn('role', ['admin'])
            ->where('status', '=', 1)
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        $sessions = Session::all();
        $classes = Clazz::all();
        // subject
        $subjects = Subject::all();
        $classes = Clazz::all();

        $students = Student::with('clazz')
            ->where('status', '=', NULL)->orWhere('status', '=', "")
            ->orWhereNull('id')
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        $noStudent = Student::where('status', '=', NULL)
            ->count();

        $noStaff = User::where('status', '=', 1)
            ->count();

        // get the most recent session
        $recentSession = Session::orderBy('id', 'desc')->limit(1)->first();


        // top 5 best students


        $bestStudents = ExamRecord::with('students')
            ->select('userID', DB::raw('SUM(test + test_two + exam) AS totalTestExam'))
            ->where('session', $recentSession->id)
            ->groupBy('userID')
            ->orderByDesc('totalTestExam')
            ->limit(5)
            ->get();

        // Fetch the top 1 student based on total scores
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
            // Fetch the student's name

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

        // login sessions
        $loginSessions = LoginSession::orderBy('id', 'desc')->limit(5)->get(); // show limited session



        return view('welcome')->with(compact(
            'staffs',
            'sessions',
            'classes',
            'students',
            'noStudent',
            'noStaff',
            'recentSession',
            'topStudentName',
            'firstTermTotal',
            'secondTermTotal',
            'thirdTermTotal',
            'bestStudents',
            'staffInfo',
            'subjects',
            'classes',
            'loginSessions'
        ));
    }







    public function getTopStudentScores(Request $request)
    {


        // Get the most recent session
        $recentSession = Session::orderBy('id', 'desc')->limit(1)->value('id');

        // Fetch the top 1 student based on total scores
        $topStudent = ExamRecord::select('userID', DB::raw('SUM(test + test_two + exam) AS totalScore'))
            ->where('session', $recentSession)
            ->groupBy('userID')
            ->orderByDesc('totalScore')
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

    // my profile

    public function myProfile()
    {

        $me = Auth::guard('user')->user(); // Use the user guard

        $staffInfo = User::find($me->id);
        $noStudent = Student::where('status', '=', NULL)
            ->count();

        $noStaff = User::where('status', '=', 1)
            ->count();

        // subject
        $subjects = Subject::all();
        $classes = Clazz::all();

        return view('my-profile',)->with(compact('staffInfo', 'noStudent', 'noStaff', 'subjects', 'classes'));
    }


    /// update my profile as teacher

    public function updateMyProfile(Request $request)
    {
        // Get the logged-in user
        $me = Auth::guard('user')->user(); // Use the user guard
        $found = User::where('id', $me->id)->first();

        if (!$found) {
            return redirect()->back()->with('error', 'User not found.');
        }

        // Validate the incoming request
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $me->id,
            'email' => 'required|email|max:255|unique:users,email,' . $me->id,
            'phone' => 'nullable|string|max:15',
            'address' => 'nullable|string|max:500',
            'about' => 'nullable|string|max:1000',
            'gender' => 'nullable|string|in:Male,Female',
            'state' => 'nullable|string|max:255',
            'lga' => 'nullable|string|max:255',
            'kin' => 'nullable|string|max:255',
            'kin_phone' => 'nullable|string|max:15',
            'kin_address' => 'nullable|string|max:500',
            'sch_attended' => 'nullable|string|max:255',
            'discipline' => 'nullable|string|max:255',
            'cert' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:255',
            'year' => 'nullable|string|max:4',
            'class' => 'nullable|array',
            'subject' => 'nullable|array',
            'passport' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validate image
        ]);

        // Update the user's details
        $found->name = $request->name;
        $found->username = $request->username;
        $found->email = $request->email;
        $found->phone = $request->phone;
        $found->address = $request->address;
        $found->gender = $request->gender;
        $found->state = $request->state;
        $found->lga = $request->lga;
        $found->kin = $request->kin;
        $found->kin_phone = $request->kin_phone;
        $found->kin_address = $request->kin_address;
        $found->sch_attended = $request->sch_attended;
        $found->discipline = $request->discipline;
        $found->cert = $request->cert;
        $found->bio = $request->bio;
        $found->year = $request->year;
        $found->class = $request->class ? implode(',', $request->class) : null; // Convert array to string
        $found->subject = $request->subject ? implode(',', $request->subject) : null; // Convert array to string

        // Handle the image upload
        if ($request->hasFile('passport')) {
            // Delete the old image if it exists
            if ($found->passport && Storage::exists('public/' . $found->passport)) {
                Storage::delete('public/' . $found->passport);
            }

            // Store the new image
            $path = $request->file('passport')->store('passports', 'public');
            $found->passport = $path;
        }

        // Save the updated user details
        $found->save();

        return back()->with('success', 'Profile updated successfully.');
    }

    /// all staff

    public function all_staff()
    {
        $me = Auth::guard('user')->user(); // Use the user guard
        $staffInfo = User::where('id', $me->id)->first();

        $noStudent = Student::where('status', '=', NULL)
            ->count();
        $noStaff = User::where('status', '=', 1)
            ->count();

        $allstaff = User::where('status', 1)->get();


        return view('all-staff')->with(compact('staffInfo', 'noStudent', 'noStaff', 'allstaff'));
    }

    // delete staff

    public function deleteStaff($id)
    {
        $staff = User::find($id);
        if ($staff) {
            $staff->status = 0;
            $staff->save();
            return redirect()->back()->with('success', 'Staff deleted successfully.');
        } else {
            return redirect()->back()->with('error', 'Staff not found.');
        }
    }

    // edit staff

    public function editStaff($id)
    {
        $me = Auth::guard('user')->user(); // Use the user guard
        $staffInfo = User::where('id', $me->id)->first();

        $noStudent = Student::where('status', '=', NULL)
            ->count();
        $noStaff = User::where('status', '=', 1)
            ->count();
        $staff = User::where('id', $id)->first();

        $staff = User::find($id);

        $subjects = Subject::all();
        $classes = Clazz::all();
        if (!$staff) {
            return redirect()->back()->with('error', 'Staff not foundddd.');
        }

        return view('edit-staff')->with(compact('staffInfo', 'noStudent', 'noStaff', 'staff', 'subjects', 'classes'));
    }

    //update staff
    public function updateStaff(Request $request, $id)
    {
        // Get the logged-in user

        $found = User::find($id);

        if (!$found) {
            return redirect()->back()->with('error', 'User not found.');
        }

        // Validate the incoming request
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:15',
            'address' => 'nullable|string|max:500',
            'about' => 'nullable|string|max:1000',
            'gender' => 'nullable|string|in:Male,Female',
            'state' => 'nullable|string|max:255',
            'lga' => 'nullable|string|max:255',
            'kin' => 'nullable|string|max:255',
            'kin_phone' => 'nullable|string|max:15',
            'kin_address' => 'nullable|string|max:500',
            'sch_attended' => 'nullable|string|max:255',
            'discipline' => 'nullable|string|max:255',
            'cert' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:255',
            'year' => 'nullable|string|max:4',
            'class' => 'nullable|array',
            'subject' => 'nullable|array',
            'passport' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validate image
        ]);

        // Update the user's details
        $found->name = $request->name;
        $found->username = $request->username;
        $found->email = $request->email;
        $found->phone = $request->phone;
        $found->address = $request->address;
        $found->gender = $request->gender;
        $found->state = $request->state;
        $found->lga = $request->lga;
        $found->kin = $request->kin;
        $found->kin_phone = $request->kin_phone;
        $found->kin_address = $request->kin_address;
        $found->sch_attended = $request->sch_attended;
        $found->discipline = $request->discipline;
        $found->cert = $request->cert;
        $found->bio = $request->bio;
        $found->year = $request->year;
        $found->class = $request->class ? implode(',', $request->class) : null; // Convert array to string
        $found->subject = $request->subject ? implode(',', $request->subject) : null; // Convert array to string

        // Handle the image upload
        if ($request->hasFile('passport')) {
            // Delete the old image if it exists
            if ($found->passport && Storage::exists('public/' . $found->passport)) {
                Storage::delete('public/' . $found->passport);
            }

            // Store the new image
            $path = $request->file('passport')->store('passports', 'public');
            $found->passport = $path;
        }

        // Save the updated user details
        $found->save();


        return back()->with('success', 'Profile updated successfully.');
    }
}
