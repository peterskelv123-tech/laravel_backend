<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\CBT;
use Illuminate\Http\Request;

class QuizController extends Controller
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
                'term'  => $request->term,
                'class'    => $request->class,
                'subject'  => $request->subject,
                'noteID'   => $request->noteID,
                'question' => $question,
                'optionA'  => $request->optionA[$index],
                'optionB'  => $request->optionB[$index],
                'optionC'  => $request->optionC[$index],
                'optionD'  => $request->optionD[$index],
                'answer'   => $request->answer[$index],
                'exam_type' => 'Quiz',
            ]);
        }



        // Redirect back with a success message
        return redirect()->back()->with('success', 'Question saved successfully!');
    }
}

