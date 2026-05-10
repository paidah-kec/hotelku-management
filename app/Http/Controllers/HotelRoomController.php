<?php

namespace App\Http\Controllers;

use App\Models\HotelRoom;
use Illuminate\Http\Request;

class HotelRoomController extends Controller {
    
    public function index() {
        // Mengambil semua unit kamar beserta info tipe kamarnya
        return response()->json(HotelRoom::with('roomType')->get());
    }

    public function store(Request $request) {
        // Input: room_number, floor, is_available, room_type_id 
        $hotelRoom = HotelRoom::create($request->all());
        return response()->json($hotelRoom, 201);
    }

    public function show($id) {
        // Mengambil detail satu unit kamar
        $hotelRoom = HotelRoom::with('roomType')->findOrFail($id);
        return response()->json($hotelRoom);
    }

    public function update(Request $request, $id) {
        // Mengupdate status atau info unit kamar
        $hotelRoom = HotelRoom::findOrFail($id);
        $hotelRoom->update($request->all());
        return response()->json($hotelRoom);
    }

    public function destroy($id) {
        // Menghapus unit kamar
        HotelRoom::destroy($id);
        return response()->json(null, 204);
    }
}