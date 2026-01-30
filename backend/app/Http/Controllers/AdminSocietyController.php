<?php

namespace App\Http\Controllers;

use App\Models\Society;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminSocietyController extends Controller
{
    public function store(Request $request) {

        Society::create([
            "id_card_number" => $request->id_card_number,
            "password" => Hash::make($request->password),
            "name" => $request->name,
            "born_date" => $request->born_date,
            "gender" => $request->gender,
            "address" => $request->address,
            "regional_id" => $request->regional_id
        ]);

        return response()->json([
            "message" => "success"
        ], 200);
    }

    public function get() {
        $societies = Society::with("regional")->get();

        return response()->json($societies, 200);
    }

    public function update(Request $request, $id) {
        $society = Society::where("id", $id)->first();
        $society->name = $request->name ?? $society->name;
        $society->id_card_number = $request->id_card_number ?? $society->id_card_number;
        $society->born_date = $request->born_date ?? $society->born_date;
        $society->gender = $request->gender ?? $society->gender;
        $society->address = $request->address ?? $society->address;
        $society->regional_id = $request->regional_id ?? $society->regional_id;
        $society->save();

         return response()->json([
            "message" => "success"
        ], 200);
    }

    public function getById($id) {
        $society = Society::with("regional")->where("id", $id)->first();

        return response()->json($society, 200);
    }

    public function delete($id) {
        Society::where("id", $id)->delete();
          return response()->json([
            "message" => "success"
        ], 200);
    }
}
