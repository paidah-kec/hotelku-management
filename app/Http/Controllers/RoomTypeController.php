<?php

namespace App\Http\Controllers;

use App\Models\RoomType;
use Illuminate\Http\Request;

class RoomTypeController extends Controller {
    
    public function index() {
        // Mengambil semua tipe kamar beserta daftar kamar yang terkait
        return response()->json(RoomType::with('hotelRooms')->get());
    }

    public function store(Request $request) {
        // Membuat tipe kamar baru 
        $roomType = RoomType::create($request->all());
        return response()->json($roomType, 201);
    }

    public function show($id) {
        // Mengambil detail satu tipe kamar berdasarkan ID
        $roomType = RoomType::with('hotelRooms')->findOrFail($id);
        return response()->json($roomType);
    }

    public function update(Request $request, $id) {
        // Mengupdate data tipe kamar
        $roomType = RoomType::findOrFail($id);
        $roomType->update($request->all());
        return response()->json($roomType);
    }

    public function destroy($id) {
        // Menghapus tipe kamar
        RoomType::destroy($id);
        return response()->json(null, 204);
    }
}