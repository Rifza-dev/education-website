<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\SchoolAuthController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherExamController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/auto-login/{user}', [AuthController::class, 'autoLogin'])
    ->name('auto-login')
    ->middleware('signed');

Route::get('/',[AdminController::class, 'index'])->name('homepage.index');

Route::middleware('guest')->group(function () {
Route::get('/login', [SchoolAuthController::class, 'showLoginForm'])->name('school.login');
Route::get('/teacherLogin', [SchoolAuthController::class, 'teacherLogin'])->name('teacherLogin');
Route::post('/login', [SchoolAuthController::class, 'login'])->name('login');
Route::post('register', [SchoolAuthController::class, 'register'])->name('register');
});
Route::middleware('auth')->group(function () {
Route::get('/dashboavrd', [TeacherExamController::class, 'index'])->name('teacher.dashboard');
Route::get('/get-books/{classId}', [BookController::class, 'getBooks'])->name('get.books');
Route::get('/get-test/class/{classId}/book/{bookId}', [BookController::class, 'getTests'])->name('get.books');
Route::get('filter-tests', [BookController::class, 'getTests'])->name('tests.filter');


Route::get('/filter/{subject}', [TeacherExamController::class, 'filter'])->name('filter');
Route::get('/class/{batch}', [TeacherExamController::class, 'studentClass'])->name('student-class');
Route::get('/create/{subject}', [TeacherExamController::class, 'create'])->name('create');
Route::post('/test_name', [TeacherExamController::class, 'testName'])->name('test_name');
Route::post('/store', [TeacherExamController::class, 'store'])->name('store');
Route::get('/tests_show', [TeacherExamController::class, 'show'])->name('tests_show');
Route::get('/all_tests_show', [TeacherExamController::class, 'allTestShow'])->name('all_tests_show');
Route::get('/tests/{id}/view', [TeacherExamController::class, 'view'])->name('tests.show');
Route::get('/tests/{id}/print', [TeacherExamController::class, 'print'])->name('tests.print');
Route::get('/questions/filter', [TeacherExamController::class, 'filterQuestions']);
Route::get('/tests/{test}/download', [TeacherExamController::class, 'downloadPdf'])->name('tests.download');
Route::delete('/delete/{test}/test', [TeacherExamController::class, 'deleteTest'])->name('delete.test');

Route::get('/admin_login', [AdminController::class, 'login'])->name('admin-login');
Route::post('/admin/login', [AdminController::class, 'AdminLogin'])->name('admin.login');

Route::resource('users', UserController::class)->only(['edit', 'update', 'destroy']);
Route::resource('schools', App\Http\Controllers\Admin\SchoolController::class);
Route::prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::get('admin/start', [AdminController::class, 'getStarted'])->name('admin.getStarted');

    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::delete('/user/delete/{classId}', [AdminController::class, 'deleteUser'])->name('admin.user.delete');
    Route::get('/classes', [ClassController::class, 'index'])->name('admin.classes');
    Route::get('/class/create', [ClassController::class, 'create'])->name('class.create');
    Route::post('/class/store', [ClassController::class, 'store'])->name('admin.class.store');
    Route::get('/class/edit/{classId}', [ClassController::class, 'edit'])->name('admin.class.edit');
    Route::put('/class/update/{classId}', [ClassController::class, 'update'])
        ->name('admin.class.update');;
    Route::delete('/class/delete/{classId}', [ClassController::class, 'delete'])->name('admin.class.delete');
    Route::get('/subjects', [SubjectController::class, 'index'])->name('admin.subjects');
    Route::get('/subjects/create', [SubjectController::class, 'create'])->name('admin.subject.create');
    Route::post('/subjects/store', [SubjectController::class, 'store'])->name('admin.subject.store');
    Route::get('/subjects/edit/{id}', [SubjectController::class, 'edit'])->name('admin.subject.edit');
    Route::put('/subjects/update/{id}', [SubjectController::class, 'update'])->name('admin.subject.update');
    Route::delete('/subjects/delete/{id}', [SubjectController::class, 'delete'])->name('admin.subject.delete');
    Route::get('/schools', [AdminController::class, 'schools'])->name('admin.allSchools');
    Route::get('/tests', [TestController::class, 'index'])->name('admin.allTests');
    Route::get('/create/tests', [TestController::class, 'create'])->name('admin.createTests');
    Route::get('admin/test/{subject}', [TestController::class, 'subjectCreate'])->name('admin.test.create');
    Route::post('admin/test/name', [TestController::class, 'testName'])->name('admin.test.name');
    Route::post('admin/test/store', [TestController::class, 'store'])->name('admin.test.store');
    Route::get('/admin/class/{batch}', [TestController::class, 'AdminStudentClass'])->name('admin-student-class');
    Route::delete('/test/delete/{testId}', [TestController::class, 'delete'])->name('admin.test.delete');
});
Route::get('admin/homepage', function () {
    return view('admin.homepage');
})->name('admin.homepage');
Route::get('admin.logout', [SchoolAuthController::class, 'loginOut'])->name('admin.logout');
});
