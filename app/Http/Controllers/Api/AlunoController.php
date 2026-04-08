<?php

namespace App\Http\Controllers\Api;

use App\ContatoAluno;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class AlunoController extends Controller
{
    /**
     * Store a newly created aluno.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->only('nome', 'telefone', 'idUnidade'), [
            'nome' => 'required|string|max:100',
            'telefone' => 'required|string|max:25',
            'idUnidade' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        try {
            $codigo = Carbon::now()->format('ymdHis') . str_pad(mt_rand(0, 99), 2, '0', STR_PAD_LEFT);

            $telefoneLimpo = preg_replace('/\D+/', '', (string) $request->input('telefone'));
            $nome = trim((string) $request->input('nome'));
            $idUnidade = (int) $request->input('idUnidade');

            ContatoAluno::create([
                'codigo' => $codigo,
                'nome' => $nome,
                'foneCelular' => $telefoneLimpo,
                'idUnidade' => $idUnidade,
                'isAluno' => 'S',
            ]);

            return response()->json([
                'ra' => $codigo,
            ]);
        } catch (\Exception $e) {
            Log::error($e);

            return response()->json([
                'error' => 'Internal Server Error',
            ], 500);
        }
    }
}
