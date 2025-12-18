<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;

class CourseController extends Controller
{
    //
    public function getCourse()
    {
        return view('course');
    }

    public function getCourseById($id)
    {
        $course = Course::find($id);
        echo $course->name;
    }
    public function getAllCourses()
    {
        $courses = Course::all();
        foreach ($courses as $course) {
            echo $course->name . "<br>";
        }
    }
}
