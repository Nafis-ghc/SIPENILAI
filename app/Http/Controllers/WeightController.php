<?php
namespace App\Http\Controllers;
use App\Models\{Weight,School}; use Illuminate\Http\Request;
class WeightController extends Controller { public function index(){ $u=auth()->user();$schoolId=$u->school_id; if(!$schoolId)$schoolId=School::value('id');$weights=Weight::where('school_id',$schoolId)->orderBy('type')->get();$types=['Tugas','Kuis','Ulangan','PTS','PAS/SAS','Praktik','Proyek','Portofolio'];return view('weights.index',compact('weights','types','schoolId'));} public function store(Request $r){$d=$r->validate(['school_id'=>'required|exists:schools,id','type'=>'required','weight'=>'required|numeric|min:0|max:100']);Weight::updateOrCreate(['school_id'=>$d['school_id'],'type'=>$d['type']],['weight'=>$d['weight']]);return back()->with('success','Bobot disimpan.');}}
