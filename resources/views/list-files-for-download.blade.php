<x-main-layout>
    <div class="container">
        <p class="display-6 mt-5">Ficheiros/Arquivos para Download</p>
        <div class="row">
            @foreach ($files as $file)
                <div class="col-12 card-p-2">
                    <ul>
                        <li><strong>Name: {{$file["name"]}}</strong></li>
                        <li><strong>Size: {{$file["size"]}}</strong></li>
                        <li>Download: <a href="{{ route("download", ["file" => $file["file"] ]) }}">Download</a></li>
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
</x-main-layout>