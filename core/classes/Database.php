<?php

namespace core\classes;

use Exception;
use PDO;
use PDOException;

class Database{

    private $ligacao;
   
    // ============================================================================
    //                     FUNÇÕES DE LIGAR/DESLIGAR BASE DE DADOS
   // =============================================================================

    private function ligar(){
        // ligar à base de dados
        $this->ligacao = new PDO(
            'mysql:'.
            'host='.MYSQL_SERVER.';'.
            'dbname='.MYSQL_DATABASE.';'.
            'charset='.MYSQL_CHARSET,
            MYSQL_USER,
            MYSQL_PASS,
            array(PDO::ATTR_PERSISTENT => true)
        );

        // debug
        $this->ligacao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_WARNING);
    }

    private function desligar(){
        // desliga-se da base de dados
        $this->ligacao = null;
    }

    
    // ============================================================================
    //                             FUNÇOES DO METODO CRUD
   // =============================================================================

    public function select($sql, $parametros = null, $limit = null, $offset = null) {
        $sql = trim($sql);
    
        // Verifica se é uma instrução SELECT
        if (!preg_match("/^SELECT/i", $sql)) {
            throw new Exception('Base de dados - Não é uma instrução SELECT.');
        }
    
        // Adiciona LIMIT e OFFSET se forem fornecidos
        if (is_numeric($limit) && is_numeric($offset)) {
            $sql .= " LIMIT :_limit OFFSET :_offset";
        } elseif (is_numeric($limit)) {
            $sql .= " LIMIT :_limit";
        }
    
        // Liga à base de dados
        $this->ligar();
    
        $resultados = null;
    
        try {
            $executar = $this->ligacao->prepare($sql);
    
            // Adiciona os parâmetros de paginação
            if (is_numeric($limit)) {
                $executar->bindValue(':_limit', (int)$limit, PDO::PARAM_INT);
            }
            if (is_numeric($offset)) {
                $executar->bindValue(':_offset', (int)$offset, PDO::PARAM_INT);
            }
    
            // Executa a consulta com os parâmetros normais
            if (!empty($parametros)) {
                foreach ($parametros as $key => $value) {
                    $executar->bindValue(is_int($key) ? $key + 1 : $key, $value);
                }
            }
    
            $executar->execute();
            $resultados = $executar->fetchAll(PDO::FETCH_CLASS);
        } catch (PDOException $e) {
            $this->desligar();
            return false;
        }
    
        // Desliga
        $this->desligar();
    
        return $resultados;
    }
    
    public function insert($sql, $parametros = null){

        $sql = trim($sql);

        // verifica se é uma instrução INSERT
        if(!preg_match("/^INSERT/i", $sql)){
            throw new Exception('Base de dados - Não é uma instrução INSERT.');
        }

        // liga
        $this->ligar();
        
        $resultado = false;

        // comunica
        try {
            // comunicação com a bd
            if(!empty($parametros)){
                $executar = $this->ligacao->prepare($sql);
                $resultado = $executar->execute($parametros);
            } else {
                $executar = $this->ligacao->prepare($sql);
                $resultado = $executar->execute();
            }
        } catch (PDOException $e) {
            // caso exista erro
            $this->desligar();
            return false;
        }

        // desliga da bd
        $this->desligar();
        
        return $resultado;
    }

    public function update($sql, $parametros = null){

        $sql = trim($sql);

        // verifica se é uma instrução UPDATE
        if(!preg_match("/^UPDATE/i", $sql)){
            throw new Exception('Base de dados - Não é uma instrução UPDATE.');
        }

        // liga
        $this->ligar();
        
        $resultado = false;

        // comunica
        try {
            // comunicação com a bd
            if(!empty($parametros)){
                $executar = $this->ligacao->prepare($sql);
                $resultado = $executar->execute($parametros);
            } else {
                $executar = $this->ligacao->prepare($sql);
                $resultado = $executar->execute();
            }
        } catch (PDOException $e) {
            // caso exista erro
            $this->desligar();
            return false;
        }

        // desliga da bd
        $this->desligar();
        
        return $resultado;
    }

    public function delete($sql, $parametros = null){

        $sql = trim($sql);

        // verifica se é uma instrução DELETE
        if(!preg_match("/^DELETE/i", $sql)){
            throw new Exception('Base de dados - Não é uma instrução DELETE.');
        }

        // liga
        $this->ligar();
        
        $resultado = false;

        // comunica
        try {
            // comunicação com a bd
            if(!empty($parametros)){
                $executar = $this->ligacao->prepare($sql);
                $resultado = $executar->execute($parametros);
            } else {
                $executar = $this->ligacao->prepare($sql);
                $resultado = $executar->execute();
            }
        } catch (PDOException $e) {
            // caso exista erro
            $this->desligar();
            return false;
        }

        // desliga da bd
        $this->desligar();
        
        return $resultado;
    }
 

    // ============================================================================
    //                        FUNÇÕES DO METODO DE TRANSAÇÃO
   // =============================================================================

    public function beginTransaction() {
        // Liga à base de dados se não estiver conectado
        if (!isset($this->ligacao)) {
            $this->ligar();
        }
        
        // Verifica se já existe uma transação ativa
        if (!$this->ligacao->inTransaction()) {
            return $this->ligacao->beginTransaction();
        }
        return true; // Já existe uma transação ativa
    }
    
    public function commit() {
        // Verifica se existe uma transação ativa antes de fazer commit
        if ($this->ligacao && $this->ligacao->inTransaction()) {
            $resultado = $this->ligacao->commit();
            // Desliga apenas se a transação foi confirmada com sucesso
            if ($resultado) {
                $this->desligar();
            }
            return $resultado;
        }
        return false; // Não existe transação ativa para fazer commit
    }
    
    public function rollback() {
        // Verifica se existe uma transação ativa antes de fazer rollback
        if ($this->ligacao && $this->ligacao->inTransaction()) {
            $resultado = $this->ligacao->rollback();
            // Desliga apenas se o rollback foi bem-sucedido
            if ($resultado) {
                $this->desligar();
            }
            return $resultado;
        }
        return false; // Não existe transação ativa para fazer rollback
    }
    
    public function inTransaction() {
        return $this->ligacao && $this->ligacao->inTransaction();
    }


    // ============================================================================
    //                             MÉTODOS GENÉRICOS 
   // =============================================================================

    public function statement($sql, $parametros = null){

        $sql = trim($sql);

        // verifica se é uma instrução diferente das anteriores
        if(preg_match("/^(SELECT|INSERT|UPDATE|DELETE)/i", $sql)){
            throw new Exception('Base de dados - Instrução inválida.');
        }

        // liga
        $this->ligar();
        
        $resultado = false;

        // comunica
        try {
            // comunicação com a bd
            if(!empty($parametros)){
                $executar = $this->ligacao->prepare($sql);
                $resultado = $executar->execute($parametros);
            } else {
                $executar = $this->ligacao->prepare($sql);
                $resultado = $executar->execute();
            }
        } catch (PDOException $e) {
            // caso exista erro
            $this->desligar();
            return false;
        }

        // desliga da bd
        $this->desligar();
        
        return $resultado;
    }

    public function affected_rows() {
        // Check if the connection exists
        if (!isset($this->ligacao)) {
            return 0;
        }
    
        // Return the number of rows affected by the last SQL statement
        return $this->ligacao->rowCount();
    }

    public function execute($sql, $parametros = null) {
        $sql = trim($sql);
        
        // Determina o tipo de operação
        if (preg_match("/^SELECT/i", $sql)) {
            return $this->select($sql, $parametros);
        } elseif (preg_match("/^INSERT/i", $sql)) {
            return $this->insert($sql, $parametros);
        } elseif (preg_match("/^UPDATE/i", $sql)) {
            return $this->update($sql, $parametros);
        } elseif (preg_match("/^DELETE/i", $sql)) {
            return $this->delete($sql, $parametros);
        } else {
            // Para outras operações SQL (CREATE, DROP, ALTER, etc.)
            return $this->statement($sql, $parametros);
        }
    }


    // ============================================================================
    //                           FUNÇÕES DE METODO QUERY
   // =============================================================================

    public function query($sql, $parametros = null) {
        $sql = trim($sql);

        // liga
        $this->ligar();

        $resultados = null;

        // comunica
        try {
            // comunicação com a bd
            if (!empty($parametros)) {
                $executar = $this->ligacao->prepare($sql);
                $executar->execute($parametros);
            } else {
                $executar = $this->ligacao->prepare($sql);
                $executar->execute();
            }
            
            // Verifica se é uma instrução SELECT
            if (preg_match("/^SELECT/i", $sql)) {
                $resultados = $executar->fetchAll(PDO::FETCH_CLASS);
            }
        } catch (PDOException $e) {
            // caso exista erro
            $this->desligar();
            return false;
        }

        // desliga da bd
        $this->desligar();

        // Retorna os resultados para consultas SELECT ou true para outras consultas bem-sucedidas
        return $resultados !== null ? $resultados : true;
    }
    

    // ============================================================================
    //                           MÉTODOS AUXILIARES ADICIONAIS
    // ============================================================================
   
    public function lastInsertId() {
        if (isset($this->ligacao)) {
            return $this->ligacao->lastInsertId();
        }
        return false;
    }
    
    public function isConnected() {
        return isset($this->ligacao) && $this->ligacao !== null;
    }

    
}