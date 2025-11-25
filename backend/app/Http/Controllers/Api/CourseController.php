<?php
namespace App\Http\Controllers\Api;

use App\Models\Course;
use App\Http\Controllers\Controller;

class CourseController extends Controller
{
    public function index()
    {
        return Course::all();
    }

    public function show($id)
    {
        return Course::findOrFail($id);
    }
}
