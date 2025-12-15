<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller {
    
   
    public function getProfile(Request $request) {

        return response()->json([
            "id" => $request->user()->id,
            "name" => $request->user()->name,
            "email" => $request->user()->email
        ]);
    }

    
    public function setProfile(Request $request) {

        $user = $request->user();
        $user->email = $request["email"];
        $user->save();

        return response()->json([
            "message" => " email módosítva"
        ]);
    }

    
    public function changePassword(Request $request) {

        $user = $request->user();
        $user->password = bcrypt($request["password"]);
        $user->save();

        return response()->json([
            "message" => "Jelszó módosítva"
        ]);
    }

   
    public function destroyAccount(Request $request) {

        $user = $request->user();
        $user->tokens()->delete();
        $user->delete();

        return response()->json([
            "message" => "Fiók törölve"
        ]);
    }
}
