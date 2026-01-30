<?php

namespace App\Http\Controllers;

use App\Models\Instalment;
use App\Models\Month;
use Illuminate\Http\Request;

class AdminInstalmentController extends Controller
{
    public function get()
    {
        $instalments = Instalment::with("available_month")->get();

        return response()->json($instalments, 200);
    }

    public function store(Request $request)
    {

        $imagePath = null;
        if ($request->hasFile("image")) {
            $imagePath = $request->file("image")->store("instalment", "public");
        }
        $instalment = Instalment::create([
            "car" => $request->car,
            "brand" => $request->brand,
            "description" => $request->description,
            "price" => $request->price,
            "image" => $imagePath
        ]);

        $instalment->available_month()->attach($request->months);

        return response()->json([
            "message" => "success create instalment"
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $imagePath = null;
        if ($request->hasFile("image")) {
            $imagePath = $request->file("image")->store("instalment", "public");
        }
        $instalment = Instalment::where("id", $id)->first();

        $instalment->car = $request->car ?? $instalment->car;
        $instalment->brand = $request->brand ?? $instalment->brand;
        $instalment->description = $request->description ?? $instalment->description;
        $instalment->price = $request->price ?? $instalment->price;
        $instalment->image = $imagePath ?? $instalment->image;
        $instalment->available_month()->sync($request->months);
        $instalment->save();

        return response()->json([
            "message" => "success update instalment"
        ], 200);
    }

    public function delete($id)
    {
        Instalment::where("id", $id)->delete();

        return response()->json([
            "message" => "success delete instalment"
        ], 200);
    }

    public function getMonth()
    {
        $month = Month::all();

        return response()->json($month, 200);
    }
}
