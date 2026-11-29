<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Attitude extends Model { protected $fillable=['student_id','teacher_id','semester','discipline','responsibility','honesty','cooperation','note']; public function student(){return $this->belongsTo(Student::class);} public function teacher(){return $this->belongsTo(User::class,'teacher_id');} }