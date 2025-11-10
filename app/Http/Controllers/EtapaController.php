<?php

namespace App\Http\Controllers;

use App\Enums\FreteStatus;
use App\Models\Etapa;
use App\Models\Frete;
use Illuminate\Http\Request;
use App\Http\Requests\StoreEtapaRequest;
use Illuminate\Http\JsonResponse;
use Termwind\Components\Dd;

class EtapaController extends Controller
{
    public function store(StoreEtapaRequest $request) : JsonResponse | Etapa
    {
        $frete = Frete::find($request->validated('frete_id'));
        if($frete->status == FreteStatus::ENTREGUE)
        {
          return  response()->json([
            'message' => 'Não é possível adicionar etapa a uma frete que já foi entrege'
          ],400);  
        }
        $etapa = Etapa::create($request->validated());
        $tipoFreteStatus = FreteStatus::fromName($request->validated('tipo_etapa'));
        $frete->update(['status' => $tipoFreteStatus ]);
        return $etapa;
    }
}
