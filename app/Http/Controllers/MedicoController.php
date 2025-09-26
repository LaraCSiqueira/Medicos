<?php

namespace App\Http\Controllers;

use App\Models\Medico;
use Illuminate\Http\Request;

class MedicoController extends Controller
{
     public function index() {
	$medico = Medico::all();
      return response()->json ($medico);
    }

    public function store(Request $request) {
       $medico = Medico::create([
       'nome_completo' => $request->nome_completo,
       'especialidade' => $request->especialidade,
       'registro_profissional' => $request->registro_profissional,
       'data_nascimento' => $request->data_nascimento,
       'cpf' => $request->cpf,
       'email_telefone' => $request->email_telefone,
       'horarios_disponiveis'=> $request-> horarios_disponiveis

       ]);

      return response()->json($medico);
    }

    public function update(Request $request, $id){
        $medico = Medico::find($id);

        if (!$medico) {
            return response()->json('Médico não encontrado');
        }

        if (isset($request -> nome_completo)){
            $medico->nome_completo = $request -> nome_completo;

            return response()->json($medico);
        }

       if (isset($request -> especialidades)){
            $medico -> especialidades = $request -> especialidades;

            return response()->json($medico);
        }

         if (isset($request -> registro_profissional)){
            $medico-> registro_profissional = $request-> registro_funcionalidades;

            return response()->json($medico);
        }

         if (isset($request -> data_nascimento)){
            $medico-> data_nascimento = $request-> data_nascimento;

            return response()->json($medico);
        }

         if (isset($request -> cpf)){
            $medico-> cpf = $request-> cpf;

            return response()->json($medico);
        }

         if (isset($request -> email_telefone)){
            $medico-> email_telefone = $request-> email_telefone;

            return response()->json($medico);
        }

         if (isset($request -> horarios_disponiveis)){
            $medico-> horarios_disponiveis = $request-> horarios_disponiveis;

            return response()->json($medico);
        }
        
        return response()->json($medico);
    }

     public function delete($id){
        $medico = Medico::find($id);

        if (!$medico) {
            return response()->json('Médico não encontrado');
        }

        $medico->delete();

        return response()->json('Médico excluido com sucesso');
    }

    

}
