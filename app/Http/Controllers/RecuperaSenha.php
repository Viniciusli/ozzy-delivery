<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RecuperaSenha extends Controller
{
    public function recuperaSenha()
    {
        return view('recupera-senha');
    }

    public function postRecuperaSenha(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        $senha = Hash::make($request->senha);

        $user->update(['password' => $senha]);

        // Logic to handle password recovery
        die('Senha alterada com sucesso!');
    }
}
