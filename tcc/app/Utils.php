<?php 

namespace App;

class Utils
{
    
    public static function salvarImagem($file, $pastaNome)
    {
        $ext = pathinfo($file['foto']['name'], PATHINFO_EXTENSION);
        $fotoNome = uniqid("barbearia_", true) . "." . $ext;
        
        $pasta = "../uploads/$pastaNome/";
        
        if (!is_dir($pasta)) {
            mkdir($pasta, 0777, true);
        }
        
        move_uploaded_file($file['foto']['tmp_name'], $pasta . $fotoNome);
        return $fotoNome;
    }
}