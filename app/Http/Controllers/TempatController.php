<?php

namespace App\Http\Controllers;

use App\Models\tempat;
use GrahamCampbell\ResultType\Success;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use function PHPUnit\Framework\returnArgument;

class TempatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $data=tempat::latest()->get();


       $data->map(function($data) {
            $data->photo_url = $data->photo ? url(Storage::url($data->photo)) : null;
            return $data; 
        });

        return response()->json(
            [
                'success'=>true,
        'data'=> $data
        
            ]
            );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul'=>'required|string',
            'tujuan'=>'required|string',
            'tanggal'=>'nullable|date',

            'catatan'=>'required|string',
            'photo'=>'nullable|image',
        ]);
        $data =$request->all();
        if ($request->hasFile('photo')) {
        $path = $request->file('photo')->store('travel_photos', 'public');
        
        $data['photo'] = $path;
         $hasil=tempat::create($data);
        return response()->json([
            'success' => true,
            'message' => 'Catatan berhasil dibuat',
            'data'    => $hasil
        ], 201);
    }
}

    /**
     * Display the specified resource.
     */
    public function show(tempat $tempat)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(tempat $tempat)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
 public function update(Request $request, tempat $tempat)
{
    $request->validate([
        'judul'   => 'sometimes|string',
        'tujuan'  => 'sometimes|string',
        'tanggal' => 'sometimes|date',
        'catatan' => 'sometimes|string',
    ]);

    $data = $request->only(['judul', 'tujuan', 'tanggal', 'catatan']);

    if ($request->hasFile('photo')) {
        if ($tempat->photo) {
            Storage::disk('public')->delete($tempat->photo);
        }

        $data['photo'] = $request->file('photo')->store('travel_photos', 'public');
    }

    $tempat->update($data);

    return response()->json([
        'success' => true,
        'message' => 'Data berhasil diperbarui!',
        'data'    => $tempat
    ], 200);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(tempat $tempat)
    {
       if ($tempat->photo){
        Storage::disk('public')->delete($tempat->photo);
       }
       $tempat->delete();

    return response()->json([
        'success' => true,
        'message' => 'Data dan foto berhasil dihapus selamanya!'
    ], 200);
    }
}
