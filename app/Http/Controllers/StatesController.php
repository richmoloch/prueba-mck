<?php

namespace App\Http\Controllers;

#use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Number;
use App\Models\States;


class StatesController extends Controller{

    public function consult(){
        $records = States::get(['clave_agee','nombre_agee','created_at']);
        $lastDate = optional($records->first())->created_at;

        return view('prueba', compact('records','lastDate'));
    }

    public function getStates(){

        $baseApiUrl = "https://gaia.inegi.org.mx/wscatgeo/mgee/";
        $response = Http::get($baseApiUrl);
        $errors = 0;
        $result = [];

        if ($response->successful()) {

            $states = $response->json();

            try {
                foreach ($states['datos'] as $state) {
                    States::create([
                        'clave_agee' => $state['cve_agee'],
                        'nombre_agee' => $state['nom_agee'],
                        'abreviacion' => $state['nom_abrev'],
                        'poblacion' => $state['pob'],
                        'poblacion_masculina' => $state['pob_fem'],
                        'poblacion_femenina' => $state['pob_mas'],
                        'viviendas_habitadas' => $state['viv']
                    ]);
                }
            }catch (\InvalidArgumentException $e){
                $errors++;
            }

            if($errors){
                $result['text'] = "Ha habido $errors errores.";
            }else{
                $result['text'] = "Completado";
                $result['success'] = true;
            }

            return json_encode($result);
        } else {
            return back()->withErrors(['apiError' => 'Error al consultar API.']);
        }
    }


    public function updateStates(){
        States::truncate();

        return $this->getStates();
    }

    public function getDetails(string $id){
        $details = States::where('clave_agee', $id)->first();

        $details->poblacion = Number::format($details->poblacion);
        $details->poblacion_femenina = Number::format($details->poblacion_femenina);
        $details->poblacion_masculina = Number::format($details->poblacion_masculina);
        $details->viviendas_habitadas = Number::format($details->viviendas_habitadas);
     
        return $details; 
    }
}
