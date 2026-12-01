<?php

use Illuminate\Support\Facades\Route;
use App\Models\Note;
use App\Models\Employee;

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
        'emp_id'         => 1,
        'emp_firstname'  => 'Nojus',
        'emp_lastname'   => 'Sutkaitis',
        'emp_birth_date' => '2006-01-10',
        'emp_hire_date'  => '2023-09-01',
        'salary'         => 1850.00,
    ]);
    return 'Empleado creado';
});