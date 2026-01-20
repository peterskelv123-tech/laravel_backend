<?php

namespace App\Http\Controllers;

use App\Models\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class SessionController extends Controller
{
    public function show() {
        
        $sessions = Session::all();

        return view('welcome', ['sessions' => $sessions]);

        
    }

    public function store(Request $request){
        $session = new Session;
        $validated = $request->validate([
            'session' => 'required|regex:/^[0-9-]+$/u'
        ]);
        
        $session->session = $request->session;
       $sessionSaved =  $session->save();
       if ($sessionSaved) 
       {
        return Redirect::back()->with('success', 'Session Added');
       }
       else
       {
        return Redirect::back()->with('failed', 'Oops! An error occur');
       }
        

    }
}
