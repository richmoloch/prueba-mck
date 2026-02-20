<!DOCTYPE html>
<html lang="es" data-bs-theme="dark" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=Ubuntu:300,500,600" rel="stylesheet" />

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

    </head>
    <body class="container bg-dark text-white">

        <div class="row justify-content-center text-center my-5">

            <div class="col-12 mb-5">
                <p class="h2 fw-light">Catálogo de estados mexicanos</p>
            </div>

            <div class="col-md-5">

                @if($records->isEmpty())
                    <p class="h3 fw-light mb-5">Base de datos vacía</p>
                    
                    <button id="llenar" class="btn btn-primary d-flex mx-auto fs-5">
                        <div class="spinner-border me-2 d-none" role="status"></div>
                        Llenar base de datos
                    </button>
                @else
                    <p class="text-md-end"><small>Última actualización<em> {{$lastDate}}</em></small></p>
                    <table class="table table-striped d-none" id="states">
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
                    <button id="actualizar" class="btn btn-info d-flex mx-auto mt-5">
                        <div class="spinner-border me-2 d-none" role="status"></div>
                        Actualizar base de datos
                    </button>
                @endif

            </div>

        </div>

        <div id="detallesEstado" class="modal" tabindex="-1">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header border-bottom-0 pb-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body px-4">
                <p><strong>Abreviatura:</strong> <span id="av"></span></p>
                <p><strong>Población:</strong> <span id="pob"></span></p>
                <p><strong>Población femenina:</strong> <span id="pob_f"></span></p>
                <p><strong>Población masculina:</strong> <span id="pob_m"></span></p>
                <p><strong>Viviendas habitadas:</strong> <span id="vv"></span></p>
              </div>
            </div>
          </div>
        </div>

        <script src="https://code.jquery.com/jquery-4.0.0.min.js" integrity="sha256-OaVG6prZf4v69dPg6PhVattBXkcOWQB62pdZ3ORyrao=" crossorigin="anonymous"></script>
        <script type="text/javascript">
        let $ = jQuery.noConflict(),
        /*info de estado*/
        details = function(state){
                let id = $(state).data('id');

                $.getJSON(`/getdetails/${id}`, function(details){
                    if(Object.keys(details).length){
                        $('#detallesEstado').modal('show');
                        $('#av').text(details.abreviacion);
                        $('#pob').text(details.poblacion);
                        $('#pob_f').text(details.poblacion_femenina);
                        $('#pob_m').text(details.poblacion_masculina);
                        $('#vv').text(details.viviendas_habitadas);
                    }
                });
            };

        $(document).ready(init);

        function init(){
            let table = new DataTable('#states',{
                language: {
                    url: '//cdn.datatables.net/plug-ins/2.3.7/i18n/es-ES.json',
                },
                initComplete: function (settings, json) {
                    $(this).removeClass('d-none');
                }
            });

            /*llenar BD*/
            $('#llenar').click(function(){
                let btn = $(this);
                btn.prop('disabled', true);
                btn.children('.spinner-border').removeClass('d-none');

                $.getJSON('/getstates', function(res){
                    if(res.success){
                        location.reload();
                    }else{
                        btn.text(res.text).prop('disabled', false);
                    }
                });
            });

            /*renovar BD*/
            $('#actualizar').click(function(){
                let btn = $(this);
                btn.prop('disabled', true);
                btn.children('.spinner-border').removeClass('d-none');

                $.getJSON('/updatestates', function(res){
                    if(res.success){
                        location.reload();
                    }else{
                        btn.text(res.text).prop('disabled', false);
                    }
                });
            });
        }
        </script>
    </body>
</html>
