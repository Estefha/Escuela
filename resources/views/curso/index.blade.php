<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-4">
    <table class="table table-striped table-bordered table-hover">
        <thead class="table-primary">
            <tr> 
                <th>Grado</th>
                <th>Nombre</th>
                <th>Edad</th>
                <th>Telefono</th>
                <th>Dirección</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($alumnos as $alumno)
                <tr>
                    <td>{{ $alumno->grade}}</td> 
                    <td>{{ $alumno->name }}</td>
                    <td>{{ $alumno->age }}</td>
                    <td>{{ $alumno->phone }}</td>
                    <td>{{ $alumno->address }}</td>
                </tr>           
            @endforeach
        </tbody>
    </table>             
</div>   

