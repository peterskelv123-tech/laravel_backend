<?php

namespace App\Http\Controllers;

use App\Models\Clazz;
use App\Models\Clearance;
use App\Models\Promotedstudent;
use App\Models\ExamRecord;
use App\Models\Session;
use App\Models\Student; // Ensure the Student model is imported correctly
use App\Models\StudentAttendance;
use App\Models\SchoolAttendance;
use App\Models\Term;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{

    public function queryPromotedStudent($session, $class)
    {
        $findSessionName = Session::where('session', $session)->first();
        $findClassName = Clazz::where('class', $class)->first();


        $promotedStudents = Promotedstudent::with('student:id,surname,firstName,lastName,admissionNo', 'clazz')
            ->where('deleteStatus', '!=', 1)
            ->where('session', '=', $findSessionName->id)
            ->where('class', '=', $findClassName->id)
            ->orderBy('id', 'desc')
            ->get();

        return $promotedStudents;
    }

    // create or addd new student
    public function create(Request $request)
    {

        // check if student exist
        if (Student::where('admissionNo', $request->admissionNo)->exists()) {
            return Redirect::back()->with('error', 'Admission Number already exists');
        }
        $student = new Student;
        $year = substr(date('Y'), 2);
        $uniq = mt_rand(10, 99);
        $admissionNo = "";
        //check if student admission field was empty
        if (empty($request->admissionNo)) {
            $admissionNo = 'LAWALX' . $year . $uniq;
            // check if admissionNo generated exist
            if (Student::where('admissionNo', $admissionNo)->exists()) {
                return Redirect::back()->with('error', 'Admission Number already exists');
            }
        } else {
            //else use the one inputted
            $admissionNo = $request->admissionNo;
        }
        $student->admissionNo = $admissionNo;
        $fullname = $request->fullname;


        // validate the request
        $request->validate([
            'session' => 'required|exists:session,id', // Ensure session exists in the sessions table
            'class' => 'required|exists:class,id', // Ensure class exists in the clazz table
            'fullname' => 'required|string|max:255', // Validate the full name
            'gender' => 'required|in:male,female', // Ensure gender is either 'male' or 'female'
        ]);
        // break the fullname into array

        $nameParts = explode(' ', $fullname);
        $surname = $nameParts[0];
        $firstname = $nameParts[1];
        $lastname = $nameParts[2] ?? '';

        // post of all fields
        $student->session = $request->session;
        $student->class = $request->class;
        $student->surname = $surname;
        $student->firstName = $firstname;
        $student->lastName = $lastname;
        $student->gender = $request->gender;
        $student->password = Hash::make('1234');

        // create the instant of promote student
        $promotedstudent = new Promotedstudent();





        // Save the student record in student users
        $student->save();

        // save into promotestudent table
        $insertIntoPromoteTables = Student::where('admissionNo', $admissionNo)->get();


        foreach ($insertIntoPromoteTables as $insertIntoPromoteTable) {

            $promotedstudent->userID  =  $insertIntoPromoteTable->id;
            $promotedstudent->class  =  $insertIntoPromoteTable->class;
            $promotedstudent->session  =  $insertIntoPromoteTable->session;
        }

        // Save the promotedstudent record
        $promotedstudent->save();



        // return redirect('/')->with('student-success', 'Student added successfully');
        return Redirect::back()->with('success', 'Student added successfully');
    }


    // process upload student

    public function processUpload(Request $request)
    {
        // Validate request
        $validator = Validator::make($request->all(), [
            'session' => 'required|string',
            'file' => 'required|file|mimes:csv,txt|max:50000' // ~50MB
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Process file
        $file = $request->file('file');
        $session = $request->input('session');
        $path = $file->store('student_imports');

        // Process CSV
        $csvFile = fopen(storage_path('app/' . $path), 'r');

        // Skip header row if exists
        fgetcsv($csvFile);

        DB::beginTransaction();
        try {
            while (($row = fgetcsv($csvFile, 1000, ",")) !== false) {
                // Skip empty rows
                if (empty(array_filter($row))) {
                    continue;
                }

                // Generate admission number
                $uniqueId = substr(abs(crc32(uniqid())), 0, 4);
                $admissionNo = "FMS23{$uniqueId}";

                // Format date from MM/DD/YYYY to YYYY-MM-DD
                $dob = \DateTime::createFromFormat('n/j/Y', $row[5]);
                if (!$dob) {
                    throw new \Exception("Invalid date format for {$row[0]} {$row[1]}. Expected MM/DD/YYYY");
                }
                $formattedDob = $dob->format('Y-m-d');

                // First insert into studentusers and get the ID
                $userId = DB::table('studentusers')->insertGetId([
                    'admissionNo' => $admissionNo,
                    'session' => $session,
                    'surname' => $row[0],
                    'firstName' => $row[1],
                    'lastName' => $row[2],
                    'class' => $row[3],
                    'gender' => $row[4],
                    'dob' => $formattedDob,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);

                // Then insert into promotedstudent using the same userID
                DB::table('promotedstudent')->insert([
                    'userID' => $userId,
                    'session' => $session,
                    'class' => $row[3],
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }

            DB::commit();
            fclose($csvFile);
            return back()->with('success', 'Students imported successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            if (isset($csvFile)) {
                fclose($csvFile);
            }
            return back()->with('error', 'Error importing students: ' . $e->getMessage());
        }
    }



    // view student by class
    public function process_view_student(Request $request)
    {

        $process = new Student();

        $process->session = $request->session;
        $process->class = $request->class;



        return redirect("/view-student/{$request->session}/{$request->class}");
    }

    // view all student
    public function all_student()
    {
        $me = Auth::guard('user')->user(); // Use the user guard
        $staffInfo = User::where('id', $me->id)->first();

        $noStudent = Student::where('status', '=', NULL)
            ->count();
        $noStaff = User::where('status', '=', 1)
            ->count();
        $staffInfo = User::where('id', $me->id)->first();

        $allStudents = Student::where('status', '=', null)->orWhere('status', '=', "")->get();

        return view('all-student')->with(compact('allStudents', 'staffInfo', 'noStudent', 'noStaff'));
    }





    public function edit($id)
    {

        $me = Auth::guard('user')->user(); // Use the user guard
        $staffInfo = User::where('id', $me->id)->first();

        $noStudent = Student::where('status', '=', NULL)
            ->count();
        $noStaff = User::where('status', '=', 1)
            ->count();

        $find = Student::where('id', $id)->first();

        return view('a-student')->with(compact('find', 'staffInfo', 'noStudent', 'noStaff'));
    }



    public function update(Request $request, $id)
    {
        $found = Student::where('id', $id)->first();

        if (!$found) {
            // Handle case where student with given admission number is not found
            return redirect()->back()->with('error', 'Student not found');
        }



        $validated = $request->validate([
            'firstName' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'lastName' => 'nullable|string|max:255',
            'gender' => 'nullable|string',
            'dob' => 'nullable|date',
            'state' => 'nullable|string|max:255',
            'lga' => 'nullable|string|max:255',
            'prefect' => 'nullable|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'about' => 'nullable|string',
            'language' => 'nullable|string',
            'passport' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);
        if ($request->hasFile('passport')) {
            // Delete the old image if it exists
            if ($found->passport && Storage::exists('public/' . $found->passport)) {
                Storage::delete('public/' . $found->passport);
            }

            // Store the new image
            $path = $request->file('passport')->storeAs('passports', uniqid() . '.' . $request->file('passport')->getClientOriginalExtension(), 'public');
            $found->passport = $path;
        }


        $found->firstName = $request->firstName;
        $found->surname = $request->surname;
        $found->lastName = $request->lastName;
        $found->gender = $request->gender;
        $found->dob = $request->dob;
        $found->state = $request->state;
        $found->lga = $request->lga;
        $found->email = $request->email;
        $found->phone = $request->phone;
        $found->address = $request->address;
        $found->about = $request->about;
        $found->language = $request->language;
        $found->prefect = $request->prefect;
        // $found->class = implode(',', $request->class);
        // $found->subject = implode(',', $request->subject);


        $found->save();

        return back()->with('success', 'Student profile updated successfully.');
    }



    // Delete Student
    public function delete_student($userID)
    {

        $deletePromoteStudent = DB::table('promotedstudent')
            ->where('userID', '=', $userID)
            ->update(['deleteStatus' => 1]);

        $deleteStudentUsers = DB::table('studentusers')
            ->where('id', '=', $userID)
            ->update(['status' => 1]);

        return redirect()->back()->with('update-success', 'Student DELETED successfully');
    }


    // promote student

    public function process_promote_student(Request $request)
    {

        $process = new Student();

        $process->session = $request->seesion;
        $process->class = $request->class;

        return redirect("/promote-student/{$request->session}/{$request->class}");
    }

    public function promote_student($session, $class)
    {

        $promotedStudents = $this->queryPromotedStudent($session, $class);
        $sessions = Session::where('session', '!=', $session)->get();
        $classes = Clazz::where('class', '!=', $class)->get();

        $me = Auth::guard('user')->user(); // Use the user guard
        $staffInfo = User::where('id', $me->id)->first();

        $noStudent = Student::where('status', '=', NULL)
            ->count();
        $noStaff = User::where('status', '=', 1)
            ->count();

        return view('promote-student', ['session' => $session, 'class' => $class])->with(compact('promotedStudents', 'sessions', 'classes', 'staffInfo', 'noStudent', 'noStaff'));
    }

    public function submit_promoted_student(Request $request)
    {


        // check if at least a box is checked
        if (!isset($request->userID) && empty($request->userID)) {

            return redirect()->back()->with('error', 'There is something wrong');
        }
        // Loop through each admission number
        foreach ($request->userID as $userID) {
            // Create a new instance of Promotedstudent for each admission number
            $promoted = new Promotedstudent;

            // check if student is in the promoted class already

            $inPromotedClass = Promotedstudent::where('userID', '=', $userID)
                ->where('session', '=', $request->session)
                ->where('class', '=', $request->class)
                ->exists();

            if ($inPromotedClass) {
                return redirect()->back()->with('error', 'Oops! Student already exist in that class. Kindly Promote to another class');
            }


            // validate
            $validated = $request->validate([
                'session' => 'required',
                'class' => 'required',
                'userID' => 'required',


            ]);
            // Assign session, class, and admission number
            $promoted->session = $request->session;
            $promoted->class = $request->class;
            $promoted->userID = $userID;

            // Save the record
            $promoted->save();
        }

        return redirect()->back()->with('success', 'Students promoted successfully');
    }

    public function process_clearance(Request $request)
    {

        $session = $request->session;
        $class = $request->class;
        $term = $request->term;

        return redirect("/clearance/{$session}/{$class}/{$term}");
    }

    public function clearance($session, $class, $term)
    {

        $me = Auth::guard('user')->user(); // Use the user guard
        $staffInfo = User::where('id', $me->id)->first();

        $promotedStudents = $this->queryPromotedStudent($session, $class, $userID = null);

        $sessions = Session::all();
        $classes = Clazz::all();
        $terms = Term::all();

        //check if student already cleared
        //$cleared = Clearance::where('userID', 2)->where('session', $session)->where('term', $term)->where('class', $class)->exists()
        $noStudent = Student::where('status', '=', NULL)
            ->count();
        $noStaff = User::where('status', '=', 1)
            ->count();
        $sessionID = Session::where('session', $session)->value('id');
        $termID = Term::where('term', $term)->value('id');
        $classID = Clazz::where('class', $class)->value('id');

        $checked = Clearance::where('session', $sessionID)
            ->where('term', $termID)
            ->where('class', $classID)
            ->pluck('userID')
            ->toArray();


        return view('clearance', ['session' => $session, 'class' => $class, 'term' => $term])->with(compact('promotedStudents', 'sessions', 'classes', 'checked', 'staffInfo', 'noStudent', 'noStaff',));
    }


    public function submit_clearance(Request $request)
    {
        // Validate the request
        $request->validate([
            'userID' => 'required', // Can be single value or array
            'checked' => 'required|boolean',
            'session' => 'required|string',
            'term' => 'required|string',
            'clazz' => 'required|string',
        ]);

        // Query session, term, and class IDs
        $sessionID = Session::where('session', $request->session)->value('id');
        $termID = Term::where('term', $request->term)->value('id');
        $classID = Clazz::where('class', $request->clazz)->value('id');

        $userIDs = is_array($request->userID) ? $request->userID : [$request->userID];

        foreach ($userIDs as $userID) {
            if ($request->checked) {
                // Add the clearance
                Clearance::updateOrCreate(
                    [
                        'userID' => $userID,
                        'session' => $sessionID,
                        'term' => $termID,
                        'class' => $classID,
                    ],
                    []
                );
            } else {
                // Remove the clearance
                Clearance::where('userID', $userID)
                    ->where('session', $sessionID)
                    ->where('term', $termID)
                    ->where('class', $classID)
                    ->delete();
            }
        }




        return response()->json(['message' => 'Operation successful.']);
    }



    //// check my  report

    public function myReport()
    {

        $me = Auth::guard('student')->user(); // Use the user guard
        $studentInfo = Student::where('id', $me->id)->first();




        $reports = ExamRecord::with('students')
            ->select('userID', 'session', 'class')
            ->where('userID', $me->id)
            ->groupBy('userID', 'session', 'class')
            ->get();



        return view('student.view-my-report')->with(compact('reports', 'studentInfo'));
    }


    /// now show my report gan gan

    public function report($session, $term, $class)
    {
        // student who log info
        $me = "";
        $whoLoginInfo = null;
        if (Auth::guard('user')->check()) {
            $me = Auth::guard('user')->user(); // Use the user guard
            $whoLoginInfo = DB::table('users')->where('id', $me->id)->first();
        } elseif (Auth::guard('student')->check()) {
            $me = Auth::guard('student')->user(); // Use the student guard
            $whoLoginInfo = DB::table('studentusers')->where('id', $me->id)->first();
        }



        $sessionID = Session::where('session', $session)->value('id');
        $classID = Clazz::where('class', $class)->value('id');
        $termID = Term::where('term', $term)->value('id');

        if ($termID != 3) {
            $results = ExamRecord::with('subjects', 'students')
                ->where('session', '=', $sessionID)
                ->where('class', '=', $classID)
                ->where('term', '=', $termID)
                ->where('userID', '=', $me->id)
                ->get();


            $grandTotal = ExamRecord::where('session', '=', $sessionID)
                ->where('class', '=', $classID)
                ->where('term', '=', $termID)
                ->where('userID', '=', $me->id)
                ->sum(DB::raw('test + test_two + exam'));

            // dd($grandTotal);

            $schoolAttendance = SchoolAttendance::where('session', $sessionID)
                ->where('term', $termID)
                ->first();

            $studentAtt = StudentAttendance::where('session', $sessionID)
                ->where('term', $termID)
                ->where('class', $classID)
                ->where('userID', '=', $me->id)
                ->first();



            return view('student.my-report-card', ['session' => $session, 'term' => $term, 'class' => $class])->with(compact('results', 'schoolAttendance', 'studentAtt', 'grandTotal', 'whoLoginInfo'));
        } elseif ($termID = 3) {

            // student who log info
            $me = Auth::guard('student')->user(); // Use the user guard
            $studentInfo = User::where('id', $me->id)->first();

            $results = ExamRecord::with('subjects', 'students')
                ->where('session', '=', $sessionID)
                ->where('class', '=', $classID)
                ->where('term', '=', $termID)
                ->where('userID', '=', $me->id)
                ->get();

            $thirds = ExamRecord::select('subject')->with('subjects')->with('students')
                ->where('session', '=', $sessionID)
                ->where('class', '=', $classID)

                ->where('userID', '=', $me->id)
                ->groupBy('subject')
                ->get();

            $firstTermScores = DB::table('studentscores')
                ->where('session', $sessionID)
                ->where('class', $classID)
                ->where('term', 1)
                ->where('userID', $me->id)
                ->get()
                ->keyBy('subject');

            $secondTermScores = DB::table('studentscores')
                ->where('session', $sessionID)
                ->where('class', $classID)
                ->where('term', 2)
                ->where('userID', $me->id)
                ->get()
                ->keyBy('subject');

            $thirdTermScores = DB::table('studentscores')
                ->where('session', $sessionID)
                ->where('class', $classID)
                ->where('term', 3)
                ->where('userID', $me->id)
                ->get()
                ->keyBy('subject');


            $grandTotal = ExamRecord::with('subjects')->with('students')
                ->where('session', '=', $sessionID)
                ->where('class', '=', $classID)
                ->where('userID', '=', $me->id)
                ->sum(DB::raw('test + test_two + exam'));

            //dd($grandTotal);

            $schoolAttendance = SchoolAttendance::where('session', $sessionID)
                ->where('term', $termID)
                ->first();

            $studentAtt = StudentAttendance::where('session', $sessionID)
                ->where('term', $termID)
                ->where('class', $classID)
                ->where('userID', '=', $me->id)
                ->first();


            return view('student.my-report-card', ['session' => $session, 'term' => $term, 'class' => $class])->with(compact('thirds', 'schoolAttendance', 'firstTermScores', 'secondTermScores', 'thirdTermScores', 'studentAtt', 'grandTotal', 'results', 'whoLoginInfo'));
        }
    }


    //  edit my profile as student

    public function edit_myprofile()
    {
        $me = Auth::guard('student')->user(); // Use the user guard
        $studentInfo = Student::where('id', $me->id)->first();

        return view('student.edit-profile')->with(compact('studentInfo'));
    }

    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'firstName' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'lastName' => 'nullable|string|max:255',
            'gender' => 'nullable|string',
            'dob' => 'nullable|date',
            'state' => 'nullable|string|max:255',
            'lga' => 'nullable|string|max:255',
            'prefect' => 'nullable|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'about' => 'nullable|string',
            'language' => 'nullable|string',
            'passport' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $student = Student::find(auth()->id()); // Retrieve the Student model explicitly

        // If a new profile picture is uploaded, store it and update the 'dp' field.
        if ($request->hasFile('passport')) {
            // Delete the old image if it exists
            if ($student->passport && Storage::exists('public/' . $student->passport)) {
                Storage::delete('public/' . $student->passport);
            }

            // Store the new image
            $path = $request->file('passport')->storeAs('passports', uniqid() . '.' . $request->file('passport')->getClientOriginalExtension(), 'public');
            $student->passport = $path;
        }


        $student->firstName = $request->firstName;
        $student->surname = $request->surname;
        $student->lastName = $request->lastName;
        $student->gender = $request->gender;
        $student->dob = $request->dob;
        $student->state = $request->state;
        $student->lga = $request->lga;
        $student->email = $request->email;
        $student->phone = $request->phone;
        $student->address = $request->address;
        $student->about = $request->about;
        $student->language = $request->language;
        $student->prefect = $request->prefect;


        $student->save();

        return back()->with('success', 'Profile updated successfully.');
    }
}
