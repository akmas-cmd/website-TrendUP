<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()

{
    return SiswaResource::collection(
        Siswa::with('kelas')->get()
    );
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)

{
    $request->validate([
        'nis' => 'required',
        'nama' => 'required',
        'kelas_id' => 'required'
    ]);
    $siswa = Siswa::create($request->all());
    return new SiswaResource($siswa);
}

    /**
     * Display the specified resource.
     */
    public function show(Siswa $siswa)
{
    return new SiswaResource($siswa);
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Siswa $siswa)
{
    $siswa->update($request->all());
    return new SiswaResource($siswa);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Siswa $siswa)
{
    $siswa->delete();
    return response()->json([
        'message' => 'Data berhasil dihapus'
    ]);
}
}