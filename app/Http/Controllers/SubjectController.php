<?php
namespace App\Http\Controllers;
use App\Models\{Subject,School}; use Illuminate\Http\Request;
class SubjectController extends Controller { public function index(){ $u=auth()->user();$q=Subject::with('school');if($u->school_id)$q->where('school_id',$u->school_id);$subjects=$q->orderBy('name')->paginate(15);$schools=School::all();return view('subjects.index',compact('subjects','schools'));} public function store(Request $r){$d=$r->validate(['school_id'=>'required|exists:schools,id','code'=>'required','name'=>'required']);Subject::create($d);return back()->with('success','Mata pelajaran ditambahkan.');} }
