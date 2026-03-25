<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Auth;

class UserController extends Controller
{
    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function users()
    {   
        return view('users.users');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function tableUsers()
    {   
        return view('users.table_users');        
    }

    /**
     * 
     *
     * @return \Illuminate\Http\Response
     */
    public function get_list_users()
    {
        $users = array();

        $userModel = User::where('id', '!=' , Auth::user()->id)->get();

        foreach($userModel as $ur){
            array_push($users,[
                "id" => $ur->id,
                "name" => $ur->name,
                "email" => $ur->email,
                "institution" => $ur->institution,
                "phonenumber" => $ur->phonenumber,
                "created_at" => $ur->created_at,
                "role" => $ur->role,
                "status" => $ur->status
            ]);
        }
        
        return json_encode($users);
    }
}
