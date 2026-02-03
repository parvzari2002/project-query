<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function showUsers()
    {
        $users = DB::table('users')

            ->get();
        // return $users;   
        return view('allusers', ['data' => $users]);
    }
    public function singleUser(string $id)
    {
        $user = DB::table('users')->where('id', $id)->get();
        return view('user', ['data' => $user]);
    }


    public function addUser()
    {
        $user = DB::table('users')
            ->upsert([
                [
                    'name' => 'Ravi Kumar',
                    'email' => 'ravi@example.com',
                    'age' => 18,
                    'city' => 'Delhi',
                 ]
            ]);

        if ($user) {
            echo "<h1>data successfully Added.</h1>";
        }else{
            echo "<h1>data not Added.</h1>";
        }
    }
}
