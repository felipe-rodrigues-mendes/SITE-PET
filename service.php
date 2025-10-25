<?php
     class CadastroService{

      
        public function salvarFoto($filesArray, $index){
            if(!isset($filesArray['name'][$index])
            || $filesArray['error'][$index]
            !== UPLOAD_ERR_OK){
                return null; // Caso nao envie a foto
            }
            $uploadDir = __DIR__. "/uploads/";
            if (!is_dir($uploadDir)){
                mkdir($uploadDir, 0777, true);
                
            }
           $nomeArquivo = uniqid() ."_". basename
           ($filesArray['name'][$index]);

           if(move_uploaded_file($filesArray
           ['tmp_name[$index'], $destino)){
                 return "uploads/" .
                 $nomeArquivo;// salva a foto
           }else
                return null;

        }
    

     }



?>