<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Clazz;
use App\Models\Enote;
use App\Models\Term;
use App\Models\Session;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use App\Models\CBT;
use App\Models\Elearning;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;


class ElearningController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'term' => 'required|exists:term,id',
            'class' => 'required|exists:class,id',
            'subject' => 'required|exists:subjects,id',
            'topic' => 'required|string|max:255',
            'file' => 'nullable|file|mimes:pdf|max:10240',
            'url' => 'nullable|url|max:255',
            'content' => 'nullable|string',
        ], [
            'file.mimes' => 'The e-note must be a PDF file.',
            'file.max' => 'The e-note may not be greater than 10MB.',
            'url.url' => 'Please enter a valid URL.',
            'term.exists' => 'The selected term is invalid.',
            'class.exists' => 'The selected class is invalid.',
            'subject.exists' => 'The selected subject is invalid.',
        ]);



        // Custom validation: Either file or URL must be provided
        $validator->after(function ($validator) use ($request) {
            if (empty($request->file('file')) && empty($request->url)) {
                $validator->errors()->add(
                    'file',
                    'Either a PDF file or URL must be provided.'
                );
                $validator->errors()->add(
                    'url',
                    'Either a PDF file or URL must be provided.'
                );
            }
        });

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Handle file upload if present
            $filePath = null;
            if ($request->hasFile('file')) {
                // Validate the file first
                $request->validate([
                    'file' => 'mimes:pdf|max:10240' // 10MB max
                ]);

                $file = $request->file('file');
                $fileName = Str::slug($request->topic) . '-' . time() . '.' . $file->getClientOriginalExtension();

                // Store the file with error handling
                try {
                    $filePath = $file->storeAs('enotes', $fileName, 'public');
                } catch (\Exception $e) {
                    \Log::error('File storage error: ' . $e->getMessage());
                    throw new \Exception('Failed to store the file');
                }
            }

            // Validate required fields
            $validatedData = $request->validate([
                'term' => 'required|exists:term,id',
                'class' => 'required|exists:class,id',
                'subject' => 'required|exists:subjects,id',
                'topic' => 'required|string|max:255',
                'content' => 'required|string',
            ]);

            // Create the e-note record
            $eNote = Enote::create([
                'term' => $validatedData['term'],
                'class' => $validatedData['class'],
                'subject' => $validatedData['subject'],
                'topic' => $validatedData['topic'],
                'pdf_path' => $filePath,
                'video' => $request->url,
                'note' => $request->content,
                'noteid' => uniqid()
            ]);



            return redirect()->back()
                ->with('success', 'E-Note added successfully!');
        } catch (\Exception $e) {
            \Log::error('Error creating e-note: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'An error occurred: ' . $e->getMessage())
                ->withInput();
        }
    }




    public function  index()
    {

        $me = Auth::guard('user')->user(); // Use the user guard
        $staffInfo = User::where('id', $me->id)->first();

        $noStudent = Student::where('status', '=', NULL)
        ->count();
        $noStaff = User::where('status', '=', 1)
        ->count();
        $sessions = Session::all();
        $classes = Clazz::all();
        $terms = Term::all();

        $subjects = Subject::all();

        $noStudent = Student::where('status', '=', NULL)
            ->count();

        $noStaff = User::where('status', '=', 1)
            ->count();



        $topics =   \App\Models\Elearning::all();

        return view('elearning.welcome')->with(compact('noStudent', 'noStaff', 'sessions', 'terms', 'classes', 'subjects', 'topics', 'staffInfo'));
    }

    function all_notes($class, $term,  $subject)
    {


        $me = Auth::guard('user')->user(); // Use the user guard
        $staffInfo = User::where('id', $me->id)->first();

        $noStudent = Student::where('status', '=', NULL)
        ->count();
        $noStaff = User::where('status', '=', 1)
        ->count();

        $sessions = Session::all();
        $classes = Clazz::all();
        $terms = Term::all();

        $termID = Term::where('term', $term)->value('id');
        $subjectID = Subject::where('subject', $subject)->value('id');
        $classID = Clazz::where('class', $class)->value('id');


        $subjects = Subject::all();


        // Fetch all notes that belong to the specified subject
        $notes = \App\Models\Elearning::where('subject', $subjectID)
            ->where('term', $termID)
            ->where('class', $classID)
            ->get();


        return view('elearning.enotes')->with(compact('sessions', 'terms', 'classes', 'subjects', 'notes', 'staffInfo', 'noStudent', 'noStaff', ));
    }

    function process_all_notes(Request $request)
    {


        $subject = $request->subject;
        $term = $request->term;
        $class = $request->class;
        //$term = $request->term;


        return redirect("/elearning/notes/{$class}/{$term}/{$subject}");
    }


    /// edit notes


    function edit_note($id)
    {
        $sessions = Session::all();
        $classes = Clazz::all();
        $terms = Term::all();

        $me = Auth::guard('user')->user(); // Use the user guard
        $staffInfo = User::where('id', $me->id)->first();

        $noStudent = Student::where('status', '=', NULL)
        ->count();
        $noStaff = User::where('status', '=', 1)
        ->count();

        $subjects = Subject::all();

        $note = Enote::find($id);

        return view('elearning.edit-note')->with(compact('sessions', 'terms', 'classes', 'subjects', 'note', 'staffInfo', 'noStudent', 'noStaff'));
    }


    function update_enote(Request $request, $id)
    {
        $validatedData = $request->validate([
            'topic' => 'required|string|max:255',
            'content' => 'required|string',
            'file' => 'nullable|file|mimes:pdf|max:10240',
            'url' => 'nullable|url|max:255',
        ]);

        // Fetch the existing e-note
        $note = Enote::findOrFail($id);

        $filePath = $note->pdf_path; // Keep the existing file path by default
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = Str::slug($request->topic) . '-' . time() . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('enotes', $fileName, 'public');
        }



        $note->update([
            'topic' => $validatedData['topic'],
            'pdf_path' => $filePath, // Update only if a new file is uploaded
            'video' => $request->url,
            'note' => $request->content,
        ]);

        return redirect()->back()->with('success', 'E-Note updated successfully!');
    }

    function delete_enote($id)
    {
        $note = Enote::findOrFail($id);

        // Delete the file from storage if it exists
        if ($note->pdf_path) {
            Storage::disk('public')->delete($note->pdf_path);
        }

        // Delete the e-note record
        $note->delete();

        return redirect()->back()->with('success', 'E-Note deleted successfully!');
    }


    // student view enote
    public function viewLesson($id){

        
        $note = ELearning::where('id', $id)->first();
        $quizs = CBT::where('noteID', $id)->get();
       
        return view('student.view-lesson', compact('note', 'quizs'));
    }
}
