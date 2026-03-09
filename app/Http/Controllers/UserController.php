<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display the specified user.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        // For demo purposes return a simple string. In real apps you'd fetch a model.
        return response()->json([
            'id' => (int) $id,
            'name' => "User $id",
        ]);
    }
}
