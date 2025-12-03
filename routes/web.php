<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\ClassSubjectController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/',[AuthController::class, 'login']);
Route::post('login',[AuthController::class, 'Authlogin']);
Route::get('logout',[AuthController::class, 'logout']);
Route::get('forget',[AuthController::class, 'forgetpassword']);
Route::post('forget',[AuthController::class, 'PostForgetPassword']);
Route::get('reset/{token}',[AuthController::class, 'reset']);
Route::post('reset/{token}',[AuthController::class, 'PostReset']);

Route::group(['middleware' => 'admin',],function () {
    Route::get('admin/dashboard',[DashboardController::class, 'login']);
    Route::get('admin/admin/list',[AdminController::class, 'list']);
    Route::get('admin/admin/add',[AdminController::class, 'add']);
    Route::post('admin/admin/add',[AdminController::class, 'insert']);
    Route::get('admin/admin/edit/{id}',[AdminController::class, 'edit']);
    Route::post('admin/admin/edit/{id}',[AdminController::class, 'update']);
    Route::get('admin/admin/delete/{id}',[AdminController::class, 'delete']);

    //class
    Route::get('admin/class/list',[ClassController::class, 'list']);
    Route::get('admin/class/add',[ClassController::class, 'add']);
    Route::post('admin/class/add',[ClassController::class, 'insert']);
    Route::get('admin/class/edit/{id}',[ClassController::class, 'edit']);
    Route::post('admin/class/edit/{id}',[ClassController::class, 'update']);
    Route::get('admin/class/delete/{id}',[ClassController   ::class, 'delete']);

    //Subject
    Route::get('admin/subject/list',[SubjectController::class, 'list']);
    Route::get('admin/subject/add',[SubjectController::class, 'add']);
    Route::post('admin/subject/add',[SubjectController::class, 'insert']);
    Route::get('admin/subject/edit/{id}',[SubjectController::class, 'edit']);
    Route::post('admin/subject/edit/{id}',[SubjectController::class, 'update']);
    Route::get('admin/subject/delete/{id}',[SubjectController   ::class, 'delete']);

    //assign_subject
    Route::get('admin/assign_subject/list',[ClassSubjectController::class, 'list']); 
    Route::get('admin/assign_subject/add',[ClassSubjectController::class, 'add']);
    Route::post('admin/assign_subject/add',[ClassSubjectController::class, 'insert']);
    Route::get('admin/assign_subject/edit/{id}',[ClassSubjectController::class, 'edit']);
    Route::post('admin/assign_subject/edit/{id}',[ClassSubjectController::class, 'update']);
    Route::get('admin/assign_subject/delete/{id}',[ClassSubjectController::class, 'delete']);

    //change password
    Route::get('admin/admin/change_password',[UserController::class, 'old']);
    Route::post('admin/change_password}',[UserController::class, 'new']);
    
});


Route::group([ 'middleware' => 'teacher'],function(){
    Route::get('teacher/dashboard',[DashboardController::class, 'login']);

    Route::get('teacher/class/list',[ClassController::class, 'tlist']);
    Route::get('teacher/subject/list',[SubjectController::class, 'tlist']);
    Route::get('teacher/assign_subject/list',[ClassSubjectController::class, 'tlist']); 

    //change password
    Route::get('teacher/change_password',[UserController::class, 'old']);
    Route::post('teacher/change_password}',[UserController::class, 'new']);
});

Route::group([ 'middleware' => 'student'],function(){
    Route::get('student/dashboard',[DashboardController::class, 'login']);

    Route::get('student/class/list',[ClassController::class, 'slist']);
    Route::get('student/subject/list',[SubjectController::class, 'slist']);
    Route::get('student/assign_subject/list',[ClassSubjectController::class, 'slist']); 

    //change passwordstudent
    Route::get('student/change_password',[UserController::class, 'change_password']);
    Route::post('student/change_password}',[UserController::class, 'changed_password']);
});

Route::group([ 'middleware' => 'parent'],function(){
    Route::get('parent/dashboard',[DashboardController::class, 'login']);

    Route::get('parent/class/list',[ClassController::class, 'plist']);
    Route::get('parent/subject/list',[SubjectController::class, 'plist']);
    Route::get('parent/assign_subject/list',[ClassSubjectController::class, 'plist']); 

    //change password
    Route::get('parent/change_password',[UserController::class, 'change_password']);
    Route::post('parent/change_password}',[UserController::class, 'changed_password']);
});
