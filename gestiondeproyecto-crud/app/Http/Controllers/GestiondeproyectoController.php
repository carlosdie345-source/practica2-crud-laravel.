<?php

namespace App\Http\Controllers;

use App\Models\gestiondeproyecto;
use Illuminate\Http\Request;

class GestiondeproyectoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $gestiondeproyectos = gestiondeproyecto::latest()->paginate(10);
        return view('gestiondeproyectos.index', compact('gestiondeproyectos'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('gestiondeproyectos.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
         $request->validate([
            'nombre_proyecto' => 'required|string',
            'presupuesto' => 'required|numeric',
            'estado' => 'required|in:pendiente,prosceso,finalizado',
    
        ]);

        Gestiondeproyecto::create($request->all());

        return redirect()->route('gestiondeproyectos.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\gestiondeproyecto  $gestiondeproyecto
     * @return \Illuminate\Http\Response
     */
    public function show(gestiondeproyecto $gestiondeproyecto)
    {
        return view('gestiondeproyectos.show', compact('gestiondeproyecto'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\gestiondeproyecto  $gestiondeproyecto
     * @return \Illuminate\Http\Response
     */
    public function edit(gestiondeproyecto $gestiondeproyecto)
    {
        return view('gestiondeproyectos.edit', compact('gestiondeproyecto'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\gestiondeproyecto  $gestiondeproyecto
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, gestiondeproyecto $gestiondeproyecto)
    {
        $request->validate([
            'nombre_proyecto' => 'required|string',
            'presupuesto' => 'required|numeric',
            'estado' => 'required|in:pendiente,prosceso,finalizado',
    
        ]);

        $gestiondeproyecto->update($request->all());

        return redirect()->route('gestiondeproyectos.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\gestiondeproyecto  $gestiondeproyecto
     * @return \Illuminate\Http\Response
     */
    public function destroy(gestiondeproyecto $gestiondeproyecto)
    {
        $gestiondeproyecto->delete();
        return redirect ()->route('gestiondeproyectos.index');
    
    }
}
