<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;


class UserController extends Controller
{
    function getUser($id)
    {
        $user = User::where("id", $id)->sole();
        return view('user', ['user' => $user]);
    }
}
