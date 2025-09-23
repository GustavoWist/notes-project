<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(){

        return view('login');

    }

    public function logout(){

        echo 'logout';

    }

    public function loginSubmit(Request $request){

        // form validation
        $request->validate(
            // rules
            [
                'text_username' => 'required | email',
                'text_password' => 'required | min:8 | max:16'
            ], 
            // error messages
            [
                'text_username.required' => 'O username é obrigatório',
                'text_password.required' => 'A senha é obrigatória',
                'text_username.email' => 'Não é um email válido',
                'text_password.min' => 'A senha deve ter pelo menos :min caracteres',
                'text_password.max' => 'A senha deve ter no máximo :max caracteres'

            ]
        );

        // get user input 

        $username = $request->input('text_username');
        $password = $request->input('text_password');

        try{
            
            DB::connection()->getPdo();
            
            echo 'Connection is OK';
        
        } catch(\PDOException $e){
            echo 'Connection failed:' . $e->getMessage();
        }
    }
}
