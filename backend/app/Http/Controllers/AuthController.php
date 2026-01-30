<?php

namespace App\Http\Controllers;

use App\Models\Society;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request) {
        $society = Society::where("id_card_number", $request->id_card_number)->first();

        if(!$society || !Hash::check($request->password, $society->password)) {
            return response()->json([
                "message" => "Id Card Number or Password Incorect"
            ], 401);
        }

        $token = $society->createToken("token")->plainTextToken;
        $society->token = $token;
        $society->save();

        return response()->json([
            "message"=> "login success",
            "token" => $token
        ], 200);
    }
}
