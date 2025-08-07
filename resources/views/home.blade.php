<x-main-layout>

    <div class="container mt-5">
        <div class="row">
            <div class="col">
                <p class="text-center display-3">Laraboratorio de File System</p>

                <hr>

                <div class="d-flex gap-5 mb-5">
                    <a href="{{ route("storage.local.create")}}" class="btn btn-primary">Criar Arquivo no Storage Local</a>
                    <a href="{{ route("storage.local.append")}}" class="btn btn-primary">Acrescentar Conteúdo no Storage Local</a>
                    <a href="{{ route("storage.local.read")}}" class="btn btn-primary">Ler conteudo do Storage local</a>
                    <a href="{{ route("storage.local.read.multi")}}" class="btn btn-primary">Ler Arquivo com Múltiplas Linhas</a>
                </div>
                <div class="d-flex gap-5 mb-5">
                    <a href="{{ route("storage.local.check.file")}}" class="btn btn-primary">Verificar a Existência de Arquivo</a>
                    
                    <a href="{{ route("storage_local_check_json")}}" class="btn btn-primary">Guardar Json</a>
                    <a href="{{ route("storage_local_read_json")}}" class="btn btn-primary">Ler Json</a>
                    <a href="{{ route("storage_local_list")}}" class="btn btn-primary">Listar Arquivos</a>
                    <a href="{{ route("storage.local.delete")}}" class="btn btn-primary">Eliminar Arquivo</a>
                    
                </div>
                
                <div class="d-flex gap-5">
                    {{-- folders --}}
                    <a href="{{ route("storage.local.create.folder")}}" class="btn btn-primary">Criar Pasta</a>
                    <a href="{{ route("storage.local.delete.folder")}}" class="btn btn-primary">Deletar Pasta</a>

                </div>
            </div>
        </div>
    </div>

</x-main-layout>