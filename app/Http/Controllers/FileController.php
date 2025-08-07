<?php

namespace App\Http\Controllers;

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
}
