<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(){

        return view('login');

    }

    public function logout(){

        // logout from the application

        session()->forget('user');
        return redirect()->to('/login');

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
    
        // get all the users from the database
        //$users= User::all()->toArray();

        $userModel= new User();
        $users = $userModel->all()->toArray();
        

        // check if user exists

        $user = User::where('username', $username)
                        ->where('deleted_at'. NULL)
                        ->first();
        
        if(!$user){
            return redirect()
                    ->back()
                    ->withInput()
                    ->with('loginError', 'Usuário ou Senha incorretos.');
        }

        // check if password is correct

        if(!password_verify($password, $user->password)){
            return redirect()
                    ->back()
                    ->withInput()
                    ->with('loginError', 'Senha incorreta.');
        }

        // update last login

        $user->last_login = date('Y-m-d H:i:s');
        $user->save();

        // login user

        session([
            'user' => [
                'id' => $user->id,
                'username' => $user->username
            ]
            ]);

        return redirect()->to('/');
        }
}
