<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileController extends Controller
{
    public function index()
    {
        return view("home");
    }

    public function storageLocalCreate()
    {
        Storage::put("file1.txt", "conteúdo do ficheiro 1");
        Storage::disk("local")->put("file2.txt", "Conteudo do FIle 2");

    }
    
    public function storageLocalAppend()
    {
        // Storage::append("file3.txt", Str::random(100));
        Storage::disk("local")->append("file3.txt", Str::random(100));
        return redirect()->route("home");
    }

    public function storageLocalRead()
    {
        $content = Storage::get("file1.txt");
        // $content = Storage::disk("local")->get("file1.txt");
        echo $content;
    }

    public function storageLocalReadMulti()
    {
        $lines = Storage::get("file3.txt");
        $lines = explode(PHP_EOL, $lines);

        foreach($lines as $line){
            echo " <p>$line</p>";
        }
    }

    public function storageLocalCheckFile()
    {
        $exists = Storage::exists("file1.txt");

        if($exists){
            echo "O ficheiro existe";
        } else {
            echo "O ficheiro não existe";
        }

        echo "<br";

        if(Storage::missing("file1.txt")){
            echo "O ficheiro não existe";
        } else {
            echo "O ficheiro existe";
        }
    }

    public function storeJson()
    {
        $data = [
            [
                "name" => "joão",
                "email" => "joao@gmail.com",
            ],
            [
                "name" => "ana",
                "email" => "ana@gmail.com",
            ],
            [
                "name" => "carlos",
                "email" => "carlos@gmail.com",
            ],
        ];

        Storage::put("data.json", json_encode($data));
        echo "Ficheiro json criado";
    }

    public function readjson()
    {
        $data = Storage::json("data.json");
        echo "<pre>";
        print_r($data);
    }

    public function listFiles()
    {
        $files = Storage::files();

        echo "<pre>";
        print_r($files);
    }

    public function deleteFile()
    {
        Storage::delete("file1.txt");
        echo " ficheiro removido com sucesso! ";

        // delete all files
        // Storage::delete(Storage::files());

    }

    public function deleteFolder()
    {
        Storage::deleteDirectory("documents");
    }

    public function createFolder()
    {
        Storage::makeDirectory("documentos");
        Storage::makeDirectory("documentos/teste");
    }

    public function listFilesWithMetadata()
    {
        $list_files = Storage::allFiles();

        $files = [];

        foreach($list_files as $file)
        {
            $files[] = [
                "name" => $file,
                "size" => round(Storage::size($file) / 1024, 2) . "kb",
                "last_modified" => Carbon::createFromTimestamp(Storage::lastModified($file))->format("d-m-Y H:i:s"),
                "mime_type" => Storage::mimeType($file)
            ];
        }
        return view("list-files-with-metadata", compact("files"));
    }

    public function listFilesForDownload()
    {
        $list_files = Storage::allFiles();

        $files = [];

        foreach($list_files as $file)
        {
            $files[] = [
                "name" => $file,
                "size" => round(Storage::size($file) / 1024, 2) . "kb",
                "file" => basename($file),
            ];
        }
        return view("list-files-for-download", compact("files"));
    }

    // public function uploadFIle(Request $request)
    // {

    //     // solução para guardar o ficheiro na pasta storage/app/uploads
    //     $request->file("arquivo")->store();

    //     echo "ficheiro enviado com sucesso";
    // }
// app/Http/Controllers/FileController.php

    public function uploadFile(Request $request)
    {
        // ETAPA 1: Validar se o arquivo é válido (altamente recomendado)
        $request->validate([
            // 'arquivo' é o name do seu input
            // 'required' garante que o campo não está vazio
            // 'file' garante que é um arquivo
            // 'max:2048' define o tamanho máximo em kilobytes (2MB neste exemplo)
            'arquivo' => 'required|file|max:2048|mimes:jpg,jpeg,png,pdf'
        ]);

        // ETAPA 2: Remover ou comentar a linha de depuração
        // dd($request->file('arquivo'));

        // ETAPA 3: Salvar o arquivo.
        // Usar store('uploads') salva o arquivo em 'storage/app/uploads'
        // com um nome único para evitar conflitos.
        $caminho = $request->file('arquivo')->store('uploads');

        // ETAPA 4: Redirecionar de volta com uma mensagem de sucesso.
        return back()->with('success', 'Arquivo enviado com sucesso! Salvo em: ' . $caminho);
    }

} 
