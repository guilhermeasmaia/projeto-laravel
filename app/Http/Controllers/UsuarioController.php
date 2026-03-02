<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Models\Perfil;

class UsuarioController extends Controller
{
    // Listar todos os usuários com perfil
    public function index()
    {
        return Usuario::with('perfil')->get();
    }

    // Criar usuário + perfil
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string',
            'email' => 'required|email|unique:usuarios,email',
            'senha' => 'required|string',
            'perfil_nome' => 'required|string',
        ]);

        $perfil = Perfil::create([
            'perfil_nome' => $request->perfil_nome
        ]);

        $usuario = Usuario::create([
            'nome' => $request->nome,
            'email' => $request->email,
            'senha' => $request->senha,
            'perfil_id' => $perfil->id
        ]);

        return response()->json($usuario->load('perfil'), 201);
    }

    // Mostrar um usuário
    public function show($id)
    {
        $usuario = Usuario::with('perfil')->findOrFail($id);
        return $usuario;
    }

    // Atualizar usuário + perfil
    public function update(Request $request, $id)
    {
        $usuario = Usuario::findOrFail($id);
        $request->validate([
            'nome' => 'sometimes|string',
            'email' => 'sometimes|email|unique:usuarios,email,'.$id,
            'senha' => 'sometimes|string',
            'perfil_nome' => 'sometimes|string',
        ]);

        if ($request->has('perfil_nome')) {
            $usuario->perfil->update(['perfil_nome' => $request->perfil_nome]);
        }

        $usuario->update($request->only(['nome','email','senha']));
        return $usuario->load('perfil');
    }

    // Deletar usuário (perfil deletado automaticamente)
    public function destroy($id)
    {
        $usuario = Usuario::findOrFail($id);
        $usuario->delete();

        return response()->json(['message' => 'Usuário deletado com sucesso']);
    }
}