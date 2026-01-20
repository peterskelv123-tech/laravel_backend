<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class SubjectController extends Controller
{
    public function store(Request $request){

        //link the model
        $subject = new Subject;
        // validate input field
        $validated = $request->validate([
            'subject' => 'required'
        ]);

        // check if subject exixts
        if (Subject::where('subject', $request->subject)->exists()) {
            return Redirect::back()->with('fail', 'Oops! Process failed');
        }

        //store user input field in a variable
        $subject->subject = $request->subject;
        $subject->dept = $request->dept;
        $subject->type = $request->type;
        $subject->save();
        return Redirect::back()->with('success', 'Subject Addded');

    }
}
