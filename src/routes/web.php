<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Models\Note;
use App\Models\Employee;
use App\Models\User;
use App\Http\Controllers\RecursoController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\ProductController;


Route::get('/', function () {
    return view('welcome');
});

Route::view('/', 'landing.index')-> name('index');
Route::view('/about', 'landing.about')-> name('about');
Route::view('/contact', 'landing.contact')->name('contact');
Route::view('/services', 'landing.services')->name('services');





Route::get('/crear-nota', function () {
    $note = new Note();
    $note->title = 'Mi primer nota';
    $note->description = 'Descripción de la nota';
    $note->done = false;
    $note->save();

    return 'Nota creada';
});


Route::get('/eliminar-nota', function () {
    
    $note = Note::first(); // Suponiendo que es la primera nota creada 
    /** $note = Note::find(3); Si queremos acceder a un ID concreto */ 
    if ($note) {    
    $note->delete();   
    return 'Nota eliminada con éxito';
    }
    
    return 'No hay notas para eliminar';
});




Route::get('/crear-empleado', function () {
    Employee::create([
        'emp_id'         => 101,
        'emp_firstname'  => 'Nojus',
        'emp_lastname'   => 'Sutkaitis',
        'emp_birth_date' => '2006-01-10',
        'emp_hire_date'  => '2023-09-01',
        'salary'         => 1850.00,
    ]);
    return 'Empleado creado';
});




Route::get('/users', [UserController::class, 'index'])->name('user.index');

Route::get('/create', [UserController::class, 'create'])->name('user.create');

Route::get('/filter', [UserController::class, 'filter'])->name('user.filter');




Route::get('/recursos', [RecursoController::class, 'index'])->name('recursos.index');
Route::get('/recursos/create/{id}', [RecursoController::class, 'createForUser'
        ])->name('recursos.createForUser');

Route::get('/usersWithResources', [UserController::class, 'usersWithResources'
        ])->name('users.withResources');



Route::get('/employees/by-id', [EmployeeController::class, 'byId'])->name('employees.byId');
Route::get('/employees/by-lastname', [EmployeeController::class, 'byLastName'])->name('employees.byLastName');
Route::get('/employees/filter-letter', [EmployeeController::class, 'lastNameStartsWith'])->name('employees.starts');
Route::get('/employees/filter-year', [EmployeeController::class, 'bornIn'])->name('employees.born');



Route::get('/nota/{id}', function ($id) {
    return "Mostrando la nota con ID: $id";
});

Route::get('/usuario/{id}/nota/{nota_id}', function ($id, $nota_id) {
    
return "Usuario $id - Nota $nota_id";
});

//Route::get('/note/{id}', [NoteController::class, 'show'])->name('note.show');



Route::get('/note', [NoteController::class, 'index'])->name('note.index');


Route::get('/note/create', [NoteController::class, 'create'])->name('note.create');

Route::post('/note/store', [NoteController::class, 'store'])->name('note.store');

Route::get('/note/edit/{note}', [NoteController::class, 'edit'])->name('note.edit');

Route::put('/note/update/{note}', [NoteController::class, 'update'])->name('note.update');

Route::get('/note/show/{note}', [NoteController::class, 'show'])->name('note.show');


Route::delete('/note/destroy/{note}', [NoteController::class, 'destroy'])->name('note.destroy');

Route::resource('product', ProductController::class);
