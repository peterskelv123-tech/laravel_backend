<?php

namespace App\Http\Controllers;

use App\Models\Clazz;
use App\Models\comment;
use App\Models\ExamRecord;
use App\Models\Promotedstudent;
use App\Models\SchoolAttendance;
use App\Models\Session;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\Subject;
use App\Models\Term;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Response;
use LDAP\Result;

use function Psy\debug;

class ExamRecordContoller extends Controller
{


    // Student by class
    public function promote_student($session, $class)
    {

        // $findSessionName = Session::where('session', $session)->first();
        // $findClassName = Clazz::where('class', $class)->first();

        $sessionID = Session::where('session', $session)->value('id');
        $classID = Clazz::where('class', $class)->value('id');


        $promotedStudents = Promotedstudent::with('student')
            ->where('deleteStatus', '!=', 1)
            ->where('session', '=', $sessionID)
            ->where('class', '=', $classID)
            ->orderBy('id', 'desc')
            ->get();

        return $promotedStudents;
    }

    public function process_record(Request $request)
    {

        $session = $request->session;
        $class = $request->class;
        $term = $request->term;
        $subject = $request->subject;

        return redirect("/examAndRecord/{$session}/{$term}/{$class}/{$subject}");
    }


    // list of student for the class

    public function list_of_student($session, $term, $class, $subject)
    {

        $promotedStudents = $this->promote_student($session, $class);

        $me = Auth::guard('user')->user(); // Use the user guard
        $staffInfo = User::where('id', $me->id)->first();

        $noStudent = Student::where('status', '=', NULL)
            ->count();
        $noStaff = User::where('status', '=', 1)
            ->count();
        $sessions = Session::all();
        $classes = Clazz::all();


        return view('record-scores', ['session' => $session, 'class' => $class, 'term' => $term, 'subject' => $subject])->with(compact('promotedStudents', 'sessions', 'classes', 'staffInfo', 'noStudent', 'noStaff'));
    }
    // submit scores
    public function submit_student_scores(Request $request)
    {
        // Extract session, class, and term from the request

        $session = $request->session;
        $class = $request->class;
        $term = $request->term;
        $subject = $request->subject;

        $sessionID = Session::where('session', $session)->value('id');
        $termID = Term::where('term', $term)->value('id');
        $classID = Clazz::where('class', $class)->value('id');
        $subjectID = Subject::where('subject', $subject)->value('id');

        // validate input field
        // $validated = $request->validate([
        //     'test' => ['required', 'integer', 'between:0,20'],       // Must be between 0 and 20
        //     'secondTest' => ['required', 'integer', 'between:0,20'], // Must be between 0 and 20
        //     'exam' => ['required', 'integer', 'between:0,60'],       // Must be between 0 and 60
        // ]);
        // Loop through each admission number
        foreach ($request->userID as $userID) {
            // Retrieve test and exam scores for the current student
            $test = $request->input("test.$userID");
            $secondTest = $request->input("secondTest.$userID");
            $exam = $request->input("exam.$userID");

            // Check if both test and exam scores are provided
            if ($test !== null && $exam !== null && $secondTest !== null) {
                // Use updateOrCreate to either update an existing record or create a new one
                ExamRecord::updateOrCreate(
                    [
                        // The unique fields to find the record
                        'userID' => $userID,
                        'session' => $sessionID,
                        'term' => $termID,
                        'class' => $classID,
                        'subject' => $subjectID,
                    ],
                    [
                        // Fields to update or set if the record doesn't exist
                        'test' => $test,
                        'test_two' => $secondTest,
                        'exam' => $exam,
                    ]
                );
            }
        }

        // After processing all records, return a success message
        return redirect()->back()->with('success', 'Scores inserted or updated successfully.');
    }

    // Export scores sheet

    public function exportScores(Request $request)
    {
        $session = $request->session;
        $term = $request->term;
        $class = $request->class;
        $subject = $request->subject;

        // Get IDs from names
        $sessionID = DB::table('session')->where('session', $session)->first()->id;
        $termID = DB::table('term')->where('term', $term)->first()->id;
        $classID = DB::table('class')->where('class', $class)->first()->id;
        $subjectID = DB::table('subjects')->where('subject', $subject)->first()->id;

        $students = DB::table('promotedstudent')
            ->join('studentusers', 'promotedstudent.userID', '=', 'studentusers.id')
            ->where('promotedstudent.class', $classID)
            ->where('promotedstudent.session', $sessionID)
            ->where('deleteStatus', '!=', 1)
            ->select('promotedstudent.userID', 'studentusers.*')
            ->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="scores_' . $session . '_' . $term . '_' . $class . '_' . $subject . '.csv"',
        ];

        $callback = function () use ($students, $sessionID, $termID, $classID, $subjectID) {
            $file = fopen('php://output', 'w');

            // Header row (visible fields first, then hidden identifiers)
            fputcsv($file, [
                'AdmissionNo',
                'Surname',
                'FirstName',
                'LastName',
                'FirstTest',
                'SecondTest',
                'Exam',
                // Hidden identifiers:
                'userID',
                'sessionID',
                'termID',
                'classID',
                'subjectID'
            ]);

            foreach ($students as $student) {
                $existing = DB::table('studentscores')
                    ->where('userID', $student->userID)
                    ->where('session', $sessionID)
                    ->where('term', $termID)
                    ->where('class', $classID)
                    ->where('subject', $subjectID)
                    ->first();

                fputcsv($file, [
                    $student->admissionNo,
                    $student->surname,
                    $student->firstName,
                    $student->lastName,
                    $existing->test ?? '',
                    $existing->test_two ?? '',
                    $existing->exam ?? '',
                    // Hidden identifiers:
                    $student->userID,
                    $sessionID,
                    $termID,
                    $classID,
                    $subjectID
                ]);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }


    // import scores in csv
    public function importScores(Request $request)
    {
        $request->validate(['csv_file' => 'required|mimes:csv,txt']);

        $file = $request->file('csv_file');
        $csvData = file_get_contents($file);
        $rows = array_map('str_getcsv', explode("\n", $csvData));
        $header = array_shift($rows);

        $errors = [];
        $successCount = 0;

        foreach ($rows as $row) {
            // Skip empty rows
            if (empty(array_filter($row))) continue;

            if (count($row) != count($header)) {
                $errors[] = "Invalid row format";
                continue;
            }

            $data = array_combine($header, $row);

            // 1. Validate score limits (strict)
            if (
                (isset($data['FirstTest']) && ($data['FirstTest'] > 20 || $data['FirstTest'] < 0)) ||
                (isset($data['SecondTest']) && ($data['SecondTest'] > 20 || $data['SecondTest'] < 0)) ||
                (isset($data['Exam']) && ($data['Exam'] > 60 || $data['Exam'] < 0))
            ) {
                $errors[] = "Scores out of range for {$data['AdmissionNo']} (Test1≤20, Test2≤20, Exam≤60)";
                continue;
            }

            // 2. Check if references exist (session/term/class/subject)
            $validReferences = DB::table('session')->where('id', $data['sessionID'])->exists()
                && DB::table('term')->where('id', $data['termID'])->exists()
                && DB::table('class')->where('id', $data['classID'])->exists()
                && DB::table('subjects')->where('id', $data['subjectID'])->exists();

            if (!$validReferences) {
                $errors[] = "Invalid references for {$data['AdmissionNo']} (check session/term/class/subject IDs)";
                continue;
            }

            // Proceed with import if checks pass
            $scoreData = [
                'test' => $data['FirstTest'] ?? null,
                'test_two' => $data['SecondTest'] ?? null,
                'exam' => $data['Exam'] ?? null,
                'updated_at' => now()
            ];

            // Update or insert
            DB::table('studentscores')->updateOrInsert(
                [
                    'userID' => $data['userID'],
                    'session' => $data['sessionID'],
                    'term' => $data['termID'],
                    'class' => $data['classID'],
                    'subject' => $data['subjectID']
                ],
                $scoreData
            );

            $successCount++;
        }

        // Return response
        if (!empty($errors)) {
            return back()
                ->with('error', "Imported $successCount records, skipped " . count($errors) . " due to errors")
                ->with('import_errors', $errors);
        }

        return back()->with('success', "Successfully imported $successCount records");
    }


    // view proceess view score sheet
    public function process_view_scoreSheet(Request $request)
    {

        $session = $request->session;
        $class = $request->class;
        $term = $request->term;
        $subject = $request->subject;

        return redirect("/scoreSheet/{$session}/{$term}/{$class}/{$subject}");
    }


    //view student for score sheet

    public function scoreSheet_list_of_student($session, $term, $class, $subject)
    {

        $me = Auth::guard('user')->user(); // Use the user guard
        $staffInfo = User::where('id', $me->id)->first();

        $noStudent = Student::where('status', '=', NULL)
            ->count();
        $noStaff = User::where('status', '=', 1)
            ->count();

        //  find ID
        $sessionID = Session::where('session', $session)->value('id');
        $termID = Term::where('term', $term)->value('id');
        $classID = Clazz::where('class', $class)->value('id');
        $subjectID = Subject::where('subject', $subject)->value('id');

        $students = ExamRecord::with('subjects', 'clazz', 'terms', 'sessions', 'students')
            ->where('session', $sessionID)
            ->where('term', $termID)
            ->where('class', $classID)
            ->where('subject', $subjectID)->get();

        $sessions = Session::all();
        $classes = Clazz::all();

        return view('score-sheet', ['session' => $session, 'class' => $class, 'term' => $term, 'subject' => $subject])->with(compact('students', 'sessions', 'classes', 'staffInfo', 'noStudent', 'noStaff'));
    }

    // Edit scores

    public function edit($id)
    {
        $me = Auth::guard('user')->user(); // Use the user guard
        $staffInfo = User::where('id', $me->id)->first();

        $noStudent = Student::where('status', '=', NULL)
            ->count();
        $noStaff = User::where('status', '=', 1)
            ->count();
        // find ID
        $find = ExamRecord::find($id);

        $studentInfo = Student::where('id', '=', $find->userID)->first();
        $subject = subject::where('id', '=', $find->subject)->first();
        $term = Term::where('id', '=', $find->term)->first();
        $class = Clazz::where('id', '=', $find->class)->first();
        $session = Session::where('id', '=', $find->session)->first();

        return view('edit-scores')->with(compact('find', 'studentInfo', 'session', 'subject', 'class', 'term', 'staffInfo', 'noStudent', 'noStaff'));
    }

    // update scores
    public function update(Request $request, $id)
    {
        $test = $request->test;
        $second_test = $request->secondTest;
        $exam = $request->exam;

        $update = DB::table('studentscores')->where('id', '=', $id)->update(['test' => $test, 'test_two' => $second_test, 'exam' => $exam]);

        return redirect()->back()->with('update-success', 'Student scores UPDATED successfully');
    }


    // view proceess view Broad sheet
    public function process_view_broadSheet(Request $request)
    {

        $session = $request->session;
        $class = $request->class;
        $term = $request->term;


        return redirect("/broadSheet/{$session}/{$term}/{$class}");
    }

    // delete student score

    public function delete($id)
    {
        $find = ExamRecord::find($id);
        if ($find) {
            $find->delete();
        }
        return redirect()->back()->with('success', 'Scored deleted');
    }


    // View broad sheet
    public function broadSheet_list_of_student($session, $term, $class)
    {

        //get session, term, class ID
        $sessionID = Session::where('session', $session)->value('id');
        $termID = Term::where('term', $term)->value('id');
        $classID = Clazz::where('class', $class)->value('id');



        // Fetch all userIDs from ExamRecord
        $promotedStudents = $this->promote_student($session, $class);


        // //Find student names for the extracted userIDs
        // $studentNamesCollection = DB::table('studentusers')
        //     ->whereIn('id', $userIDs)
        //     ->select('id','surname', 'firstName', 'admissionNo')
        //     ->get()
        //     ->keyBy('id');  // Key by userID for easy lookup;



        $subjects = ExamRecord::with('subjects')->select(
            'subject',
            DB::raw('MAX(userID) as userID'),
            DB::raw('MAX(class) as class'),
            DB::raw('MAX(session) as session'),
            DB::raw('MAX(term) as term')
        )
            ->where('session', '=', $sessionID)
            ->where('term', '=', $termID)
            ->where('class', '=', $classID)
            ->groupBy('subject')
            ->get();

        $me = Auth::guard('user')->user(); // Use the user guard
        $staffInfo = User::where('id', $me->id)->first();

        $noStudent = Student::where('status', '=', NULL)
            ->count();
        $noStaff = User::where('status', '=', 1)
            ->count();

        $sessions = Session::all();
        $classes = Clazz::all();

        return view('broad-sheet', ['session' => $session, 'class' => $class, 'term' => $term])->with(compact('promotedStudents', 'subjects', 'sessions', 'classes', 'staffInfo', 'noStudent', 'noStaff'));
    }



    // view proceess view Broad sheet
    public function process_view_reportSheet(Request $request)
    {

        $session = $request->session;
        $class = $request->class;
        //$term = $request->term;


        return redirect("/reportSheet/{$session}/{$class}");
    }


    // View broad sheet
    public function reportSheet_list_of_student($session,  $class)
    {

        $me = Auth::guard('user')->user(); // Use the user guard
        $staffInfo = User::where('id', $me->id)->first();

        $noStudent = Student::where('status', '=', NULL)
            ->count();
        $noStaff = User::where('status', '=', 1)
            ->count();
        $sessionID = Session::where('session', $session)->value('id');
        $classID = Clazz::where('class', $class)->value('id');



        $reports = ExamRecord::with('students')
            ->select('userID')
            ->where('session', '=', $sessionID)
            ->where('class', '=', $classID)
            ->groupBy('userID')
            ->get();
        // dd($reports);
        $sessions = Session::all();
        $classes = Clazz::all();

        return view('view-student-report', ['session' => $session, 'class' => $class])->with(compact('reports',  'sessions', 'classes', 'staffInfo', 'noStudent', 'noStaff'));
    }


    public function report($session, $term, $class, $userID)
    {


        $sessionID = Session::where('session', $session)->value('id');
        $classID = Clazz::where('class', $class)->value('id');
        $termID = Term::where('term', $term)->value('id');

        if ($termID != 3) {
            $results = ExamRecord::with('subjects', 'students')
                ->where('session', '=', $sessionID)
                ->where('class', '=', $classID)
                ->where('term', '=', $termID)
                ->where('userID', '=', $userID)
                ->get();


            $grandTotal = ExamRecord::where('session', '=', $sessionID)
                ->where('class', '=', $classID)
                ->where('term', '=', $termID)
                ->where('userID', '=', $userID)
                ->sum(DB::raw('test + test_two + exam'));

            // dd($grandTotal);

            $schoolAttendance = SchoolAttendance::where('session', $sessionID)
                ->where('term', $termID)
                ->first();

            $studentAtt = StudentAttendance::where('session', $sessionID)
                ->where('term', $termID)
                ->where('class', $classID)
                ->where('userID', '=', $userID)
                ->first();

            $me = Auth::guard('user')->user(); // Use the user guard
            $staffInfo = User::where('id', $me->id)->first();

            $noStudent = Student::where('status', '=', NULL)
                ->count();
            $noStaff = User::where('status', '=', 1)
                ->count();

            return view('report-card', ['session' => $session, 'term' => $term, 'class' => $class,  'userID' => $userID])->with(compact('results', 'schoolAttendance', 'studentAtt', 'grandTotal', 'staffInfo', 'noStudent', 'noStaff'));
        } elseif ($termID = 3) {

            $me = Auth::guard('user')->user(); // Use the user guard
            $staffInfo = User::where('id', $me->id)->first();

            $noStudent = Student::where('status', '=', NULL)
                ->count();
            $noStaff = User::where('status', '=', 1)
                ->count();

            $results = ExamRecord::with('subjects', 'students')
                ->where('session', '=', $sessionID)
                ->where('class', '=', $classID)
                ->where('term', '=', $termID)
                ->where('userID', '=', $userID)
                ->get();

            $thirds = ExamRecord::select('subject')->with('subjects')->with('students')
                ->where('session', '=', $sessionID)
                ->where('class', '=', $classID)

                ->where('userID', '=', $userID)
                ->groupBy('subject')
                ->get();

            $firstTermScores = DB::table('studentscores')
                ->where('session', $sessionID)
                ->where('class', $classID)
                ->where('term', 1)
                ->where('userID', $userID)
                ->get()
                ->keyBy('subject');

            $secondTermScores = DB::table('studentscores')
                ->where('session', $sessionID)
                ->where('class', $classID)
                ->where('term', 2)
                ->where('userID', $userID)
                ->get()
                ->keyBy('subject');

            $thirdTermScores = DB::table('studentscores')
                ->where('session', $sessionID)
                ->where('class', $classID)
                ->where('term', 3)
                ->where('userID', $userID)
                ->get()
                ->keyBy('subject');


            $grandTotal = ExamRecord::with('subjects')->with('students')
                ->where('session', '=', $sessionID)
                ->where('class', '=', $classID)
                ->where('userID', '=', $userID)
                ->sum(DB::raw('test + test_two + exam'));

            //dd($grandTotal);

            $schoolAttendance = SchoolAttendance::where('session', $sessionID)
                ->where('term', $termID)
                ->first();

            $studentAtt = StudentAttendance::where('session', $sessionID)
                ->where('term', $termID)
                ->where('class', $classID)
                ->where('userID', '=', $userID)
                ->first();


            return view('report-card', ['session' => $session, 'term' => $term, 'class' => $class,  'userID' => $userID])->with(compact('thirds', 'schoolAttendance', 'firstTermScores', 'secondTermScores', 'thirdTermScores', 'studentAtt', 'grandTotal', 'results', 'staffInfo', 'noStudent', 'noStaff'));
        }
    }


    // report card for third term
    public function thirdTermReport($session, $term, $class, $userID)
    {

        // find who logfen
        $me = Auth::guard('user')->user(); // Use the user guard
        $staffInfo = User::where('id', $me->id)->first();

        $noStudent = Student::where('status', '=', NULL)
            ->count();
        $noStaff = User::where('status', '=', 1)
            ->count();

        $sessionID = Session::where('session', $session)->value('id');
        $classID = Clazz::where('class', $class)->value('id');
        $termID = Term::where('term', $term)->value('id');

        $firsts = ExamRecord::with('subjects')->with('students')
            ->where('session', '=', $sessionID)
            ->where('class', '=', $classID)
            ->where('term', '=', 'First')
            ->where('userID', '=', $userID)
            ->get();

        $second = ExamRecord::with('subjects')->with('students')
            ->where('session', '=', $sessionID)
            ->where('class', '=', $classID)
            ->where('term', '=', 'Second')
            ->where('userID', '=', $userID)
            ->get();

        $thirds = ExamRecord::with('subjects')->with('students')
            ->where('session', '=', $sessionID)
            ->where('class', '=', $classID)
            ->where('term', '=', 'First')
            ->where('userID', '=', $userID)
            ->get();

        $grandTotal = ExamRecord::with('subjects')->with('students')
            ->where('session', '=', $sessionID)
            ->where('class', '=', $classID)
            ->where('userID', '=', $userID)
            ->sum(DB::raw('test + test_two + exam'));

        $schoolAttendance = SchoolAttendance::where('session', $sessionID)
            ->where('term', $termID)
            ->first();

        $studentAtt = StudentAttendance::where('session', $sessionID)
            ->where('term', $termID)
            ->where('class', $classID)
            ->where('userID', '=', $userID)
            ->first();




        return view('report-card', ['session' => $session, 'term' => $term, 'class' => $class,  'userID' => $userID])->with(compact('firsts', 'seconds', 'thirds', 'schoolAttendance', 'studentAtt', 'grandTotal', 'staffInfo', 'noStudent', 'noStaff'));
    }
    public function process_comment(Request $request)
    {

        $session = $request->session;
        $term = $request->term;
        $class = $request->class;
        //$term = $request->term;


        return redirect("/comment/{$session}/{$term}/{$class}");
    }

    public function comment_student($session, $term, $class)
    {
        $promotedStudents = $this->promote_student($session, $class);

        $sessions = Session::all();
        $classes = Clazz::all();
        $terms = Term::all();
        $comments = comment::all();
        $me = Auth::guard('user')->user(); // Use the user guard
        $staffInfo = User::where('id', $me->id)->first();

        $noStudent = Student::where('status', '=', NULL)
            ->count();
        $noStaff = User::where('status', '=', 1)
            ->count();
        return view('comment-student', compact('session', 'class', 'term', 'promotedStudents', 'sessions', 'classes', 'terms', 'comments', 'staffInfo', 'noStudent', 'noStaff'));
    }


    public function assign_comment(Request $request)
    {
        $session = $request->session;
        $term = $request->term;
        $class = $request->class;
        $admissionNo = $request->admissionNo;
        $comment = $request->comment;



        $find = StudentAttendance::where('admissionNo', $admissionNo)->where('session', $session)->where('term', $term)->where('class', $class)->first();

        if ($find) {

            $update = DB::table('studentatt')
                ->where('admissionNo', $admissionNo)
                ->where('session', $session)->where('term', $term)->where('class', $class)
                ->update(['comment' => $comment]);
            dd('bad');
        } else {
            $assignComment = new StudentAttendance();
            $assignComment->session = $session;
            $assignComment->class = $class;
            $assignComment->term = $term;
            $assignComment->admissionNo = $admissionNo;
            $assignComment->comment = $comment;
            $assignComment->save();
            dd($comment .  ' ' . $term . ' ' . $class . ' ' . $session . ' ' . $admissionNo . ' good ');
        }
    }
}
