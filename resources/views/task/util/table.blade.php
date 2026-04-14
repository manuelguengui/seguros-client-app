<table class="table table-hover table-sm table-bordered table-condensed table-striped">
    <thead class="table-dark">
        <tr>
            <th>Tarefa</th>
            <th>tipo</th>
            <th>Nome</th>
            <th>Telefone</th>
            <th>Criado em</th>
            <th>Data d`entraga</th>
            <th class="text-center">acção</th>
        </tr>
    </thead>



    <tbody>
        @forelse ($tasks as $task)
            <tr class="text-center">
                <td>{{ $task->task }}</td>
                <td>{{ $task->task }}</td>
                <td>{{ $task->client }}</td>
                <td>{{ $task->tel }}</td>
                <td>{{ $task->created_at }}</td>
                <td>{{ $task->date }}</td>
                <td>

                    @if ($task->statu)
                        <a href=""> <i class="bi bi-arrow-repeat text-warning"></i></a>
                        
                      
                    @else
                        <a href="{{route('task.done_store', $task->id)}}"><i class="bi bi-pencil-square text-success"></i></a>
                        <a href=""><i class="bi bi-check2-circle text-success"></i></a>
                        
                    @endif
                    <a href=""><i class="bi bi-trash-fill text-danger"></i></a>
                </td>
            </tr>
        @empty
            <tr>
                <td class="alert alert-danger text-center text-bg-danger" colspan="10">Nenhum registro
                    encontrado</td>
            </tr>
        @endforelse


    </tbody>
</table>
{{ $tasks->links() }}
