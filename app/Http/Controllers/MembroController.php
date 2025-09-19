<?php

namespace App\Http\Controllers;

use App\Models\Membro;
use Illuminate\Http\Request;

class MembroController extends Controller
{
     public function store(Request $request)
    {
        $membro = Membro::create([
            'nome_completo' => $request->nome_completo,
            'endereco' => $request->endereco,
            'telefone' => $request->telefone,
            'data_cadastro' => $request->data_cadastro
        ]);

        return response()->json($membro);
    }

    public function index()
    {
        $membro = Membro::all();

        return response()->json($membro);
    }
     public function update(Request $request)
    {
        //buscar a tefa que sera atualizada
        $membros = membro::find($request->id);

        //verificar se a tarefa existe
        if ($membros == null) {
            return response()->json([
                'erro' => 'membros não encontrada'
            ]);
        }

        //verificar se o campo existe na request
        if (isset($request->nome_completo)) {
            $membros->nome_completo = $request->nome_completo;
        }
        //verificar se o campo data_hora existe na request
        if (isset($request->endereco)) {
            $membros->endereco  = $request->endereco;
        }
        //verificar se o campo dscricao existe na request
        if (isset($request->telefone)) {
            $membros->telefone = $request->telefone;
        }
            if (isset($request->data_cadastro)) {
            $membros->edata_cadastro  = $request->data_cadastro;
        }
        $membros->update();

        return response()->json([
            'mensagem' => 'atualizada'
        ]);
    }

    public function show($id)
    {
        //select* from tarefas where id = 1

        //pesquisa da tarefa por id
        $membro = membro::find($id);

        //verifica se a tarefa existe ou se a variavel tarefa é nula
        if ($membro == null) {
            return response()->json([
                'erro' => 'membros não encontrada'
            ]);
        }
        return response()->json($membro);
    }

    public function delete($id)
    {
        $membros = membro::find($id);

        if ($membros == null) {
            return response()->json([
                'erro' => 'membros não encontrada'
            ]);
        }
        $membros->delete();

        return response()->json([
            'mensagem' => 'excluindo'
        ]);
    }
}


