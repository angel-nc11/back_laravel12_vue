<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TareasModel;
use App\Models\Usuario;
use Illuminate\Http\Request;

class TareasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(TareasModel::all());
    }

    public function listByUser($userId)
{
    $tareas = TareasModel::where('usuario_id', $userId)->get();
    return response()->json($tareas);
}

// En routes/api.php

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    /**
     * Store a newly created resource in storage.
     */
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'usuario_id' => 'required|exists:usuarios,id',
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'estado' => 'required|in:pendiente,en_progreso,completada',
            'fecha_vencimiento' => 'nullable|date',
        ]);
       
         $tarea = TareasModel::create($validated);
        if (!$tarea) {
            return response()->json([
                'message' => 'Error al crear la tarea',
                'status' => false
            ], 500);    
        }
       if(!'usuario_id'){
        return response()->json([
            'message' => 'El usuario no existe.',
            'status' => false
        ], 404);    
       }

        return response()->json([
            'message' => 'Tarea creada con exito.',
            'status' => true
        ], 200);

    }
      

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
