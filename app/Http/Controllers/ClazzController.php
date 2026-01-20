<?php

namespace App\Http\Controllers;

use App\Models\Clazz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class ClazzController extends Controller
{
    public function store(Request $request){
        $class = new Clazz;
        $validated = $request->validate([
            'class' => 'required'
        ]);

        $class->class = $request->class;
        $class->save();

        return Redirect::back()->with('succuess', ' Class Added');

    }
}
