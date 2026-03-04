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
