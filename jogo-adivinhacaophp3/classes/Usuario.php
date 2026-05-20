<?php
// classes/Usuario.php

class Usuario {

    private $conn;
    private $table_name = "usuarios";

    public $id;
    public $nome;
    public $email;
    public $senha;

    // Construtor
    public function __construct($db) {
        $this->conn = $db;
    }

    // Método para Cadastrar
    public function cadastrar() {
        // Query (O pedido para o banco)
        $query = "INSERT INTO " . $this->table_name . " (nome, email, senha) VALUES (:nome, :email, :senha)";

        // Prepara a execução com segurança
        $stmt = $this->conn->prepare($query);

        // Limpeza de segurança (Evita códigos maliciosos)
        $this->nome = htmlspecialchars(strip_tags($this->nome));
        $this->email = htmlspecialchars(strip_tags($this->email));

    
        $senha_criptografada = password_hash($this->senha, PASSWORD_DEFAULT);

        
        $stmt->bindParam(":nome", $this->nome);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":senha", $senha_criptografada);

        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    
    public function login($email_digitado, $senha_digitada) {
        $query = "SELECT id, nome, email, senha FROM " . $this->table_name . " WHERE email = :email LIMIT 0,1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $email_digitado);
        $stmt->execute();

        
        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            
            if(password_verify($senha_digitada, $row['senha'])) {
                
                $this->id = $row['id'];
                $this->nome = $row['nome'];
                return true;
            }
        }
        return false;
    }
}
?>