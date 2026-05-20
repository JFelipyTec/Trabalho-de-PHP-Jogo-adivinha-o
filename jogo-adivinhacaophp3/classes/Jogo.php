<?php


class Jogo {
    private $conn; 
    private $numeroSecreto;
    private $tentativas;

    
    public function __construct($db) {
        $this->conn = $db; 
        
        if (!isset($_SESSION['numero_secreto'])) {
            $this->novoJogo();
        } else {
            $this->numeroSecreto = $_SESSION['numero_secreto'];
            $this->tentativas = $_SESSION['tentativas'];
        }
    }

    public function novoJogo() {
        $this->numeroSecreto = rand(1, 100);
        $this->tentativas = 0;
        $_SESSION['numero_secreto'] = $this->numeroSecreto;
        $_SESSION['tentativas'] = $this->tentativas;
    }

    public function darPalpite($palpite) {
        $this->tentativas++;
        $_SESSION['tentativas'] = $this->tentativas;

        if ($palpite < $this->numeroSecreto) {
            return "MAIOR";
        } elseif ($palpite > $this->numeroSecreto) {
            return "MENOR";
        } else {
            
            $this->salvarVitoria(); 
            return "ACERTOU";
        }
    }

    
    private function salvarVitoria() {
        $query = "INSERT INTO historico (usuario_id, numero_secreto, tentativas) VALUES (:u_id, :n_sec, :tent)";
        
        $stmt = $this->conn->prepare($query);

        // Pega os dados que estão guardados na "memória" do jogo e da sessão
        $stmt->bindParam(":u_id", $_SESSION['usuario_id']);
        $stmt->bindParam(":n_sec", $this->numeroSecreto);
        $stmt->bindParam(":tent", $this->tentativas);

        $stmt->execute();
    }

    public function getTentativas() {
        return $this->tentativas;
    }
}