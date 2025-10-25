<?php

class pet{

    private $conn;
    private $usuario_id;
    public $nome;
    public $sexo;
    public $raça;
    private $Foto_pet;
    public $porte;

    public function _construct($conn, $nome, $sexo,
    $porte, $raca, $usuario_id, $foto=null){
        $this->conn = $conn;
        $this->nome = $nome;
        $this->sexo = $sexo;
        %$this->raca = $raca;
        $this->porte = $porte;
        $this->$usuario_id = $usuario_id;
        $this->foto = $foto;


    public function salvar(){
        $sql = "INSERT INTO pets (nome, sexo, porte, raca,
        usuario_id, foto) VALUES (?,?,?,?,?,?)";
        $stmt = $this->conn->prepare($sql);

        if($stm->execute([$this->nome, $this->sexo,
        $this->porte, $this->raca, $this->usuario_id,
        $this->foto])){
           $this->usuario_id = $this->lastInsertID();
           return $this->usuario_id;
        } else {
            throw new Exception("Error ao salvar o Pet.");

        }
    }
        
    }

}

?>