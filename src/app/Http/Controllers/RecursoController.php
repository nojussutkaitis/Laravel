<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Recurso;
class RecursoController extends Controller
{
    public function index()
{
    
$recursos = Recurso::with('user')->get();

    
return view('recursos.index', compact('recursos'));
}

public function createForUser($id)
{
    
$user = User::findOrFail($id);

    
Recurso::create([
        
'user_id' => $user->id,
        
'titulo' => 'Recurso de ejemplo',
        
'descripcion' => 'Texto demostrativo para el alumno'
    
]);

    
return redirect()->route('recursos.index');
}

}
