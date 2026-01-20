<?php

namespace App\Http\Controllers;

use App\Models\ExamRecord;
use App\Models\Student;
use Illuminate\Http\Request;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

class DashboardController extends Controller
{
    // Recently Added student
    public function recently_added_student(){

    //    $recentStudents = Student::limit(5)->get();

      

        return view('welcome')->with(compact('recentStudents'));


    }
}
