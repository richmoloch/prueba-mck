<?php

use Livewire\Component;
use App\Models\States;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Number;

new class extends Component
{
    public int $count = 0;
    public $records;
    public string $lastDate = '';
    public string $errorDB = '';

    public function mount(){
        $this->loadRecords();
    }

    public function loadRecords(){
        $this->records = States::get(['clave_agee','nombre_agee','created_at']);
        $this->lastDate = $this->records->first() ? optional($this->records->first())->created_at : '';
    }

    public function fillDatabase(){
        $baseApiUrl = "https://gaia.inegi.org.mx/wscatgeo/mgee/";
        $response = Http::get($baseApiUrl);
        $errors = 0;
        $result = [];

        $this->dispatch("fillInit");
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
                $this->loadRecords();
                $this->dispatch('DBFilled');
            }catch (Exception $e) {
                //$errors++;
                $this->errorDB = "Error al llenar la BD.";
            }
        } else {
            $this->errorDB = back()->withErrors(['apiError' => 'Error al consultar API.']);
        }
    }

    public function updateDB(){
        States::truncate();

        return $this->fillDatabase();
    }
};
?>

<div>

    <div class="row justify-content-center text-center my-5">

        <div class="col-12 mb-5">
            <p class="h2 fw-light">Catálogo de estados mexicanos</p>
        </div>

        <div class="col-md-5">

            @if($records->isEmpty())
                <p class="h3 fw-light mb-5">Base de datos vacía</p>

                @if($errorDB)
                    <p class="text-warning">Hubo un error al llenar la base de datos.</p>
                @endif

                <button id="fillDatabase" wire:click="fillDatabase" class="btn btn-primary d-flex mx-auto fs-5">
                    <div wire:loading class="spinner-border me-2" role="status"></div>
                    Llenar base de datos
                </button>
            @else
                <p class="text-md-end"><small>Última actualización<em> {{$lastDate}}</em></small></p>
                <table class="table table-striped" id="states">
                    <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Nombre</th>
                    </tr>
                    </thead>
                    <tbody class="bg-dark">

                    @foreach($records as $state)
                        <tr onclick="details(this)" data-id="{{$state['clave_agee']}}">
                            <th scope="row">{{$state['clave_agee']}}</th>
                            <td>{{$state['nombre_agee']}}</td>
                        </tr>
                    @endforeach

                    </tbody>
                </table>
                <button wire:click="updateDB" class="btn btn-info d-flex mx-auto mt-5">
                    <div wire:loading class="spinner-border me-2" role="status"></div>
                    Actualizar base de datos
                </button>

                @script
                <script>
                    //table init and livewire load
                    function table(){
                        new DataTable('#states', {
                            language: {
                                url: '//cdn.datatables.net/plug-ins/2.3.7/i18n/es-ES.json',
                            },
                            initComplete: function (settings, json) {
                                console.log('DataTables initialized');
                            }
                        });
                    }
                    table();
                    Livewire.on('DBFilled', table);

                </script>
                @endscript
            @endif

        </div>

    </div>

</div>
