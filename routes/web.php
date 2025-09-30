<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});

route::get('/masterlist', [StudentController::class, 'studmasterlist'])->name('student.list'); 

route::post('/students/add', [StudentController::class, 'addstudent'])->name('students.add');

route::get('/student/edit/{index}', [StudentController::class, 'editstudent'])->name('student.edit');

route::post('/student/update/{index}', [StudentController::class, 'updatestudent'])->name('student.update'); 

route::delete('/student/delete/{index}', [StudentController::class, 'deletestudent'])->name('student.delete');