<?php
namespace App\Http\Controllers;
use App\Models\{Score,Assessment,Attitude};
class PortalController { public function student(){ $s=auth()->user()->student; abort_unless($s,403);$scores=Score::where('student_id',$s->id)->with('assessment.subject')->latest()->get();$attitude=Attitude::where('student_id',$s->id)->latest()->first();return view('student.index',compact('s','scores','attitude'));} public function parent(){ $s=auth()->user()->child; abort_unless($s,403);$scores=Score::where('student_id',$s->id)->with('assessment.subject')->latest()->get();$attitude=Attitude::where('student_id',$s->id)->latest()->first();return view('parent.index',compact('s','scores','attitude'));}}
