<?php namespace core\models;

use core\classes\Database;
use core\classes\Store;

class Produtos {
    
    // ===========================================================
    public function lista_produtos_disponiveis($categoria = null, $limite = 16, $pagina = 1, $ordem = 'nome_asc', $termo_busca = '') {
        // Verificar e converter parâmetros
        $limite = max(1, (int)$limite); // Garantir que limite seja pelo menos 1
        $pagina = max(1, (int)$pagina); // Garantir que página seja pelo menos 1
        
        $bd = new Database();
        $categorias = $this->lista_categorias();
        
        // Calcular o offset para paginação
        $offset = ($pagina - 1) * $limite;
        
        $sql = "SELECT * FROM produtos WHERE visivel = 1 ";
        $parametros = [];
        
        // Filtragem por categoria quando aplicável
        if ($categoria !== null && in_array($categoria, $categorias)) {
            $sql .= "AND categoria = :categoria ";
            $parametros[':categoria'] = $categoria;
        }
        
        // Filtragem por termo de busca
        if (!empty($termo_busca)) {
            $sql .= "AND (nome_produto LIKE :termo OR descricao LIKE :termo) ";
            $parametros[':termo'] = "%$termo_busca%";
        }
        
        // Adicionar ordenação antes da paginação
        switch ($ordem) {
            case 'preco_asc':
                $sql .= "ORDER BY preco ASC ";
                break;
            case 'preco_desc':
                $sql .= "ORDER BY preco ASC ";
                break;
            case 'nome_asc':
                $sql .= "ORDER BY nome_produto ASC ";
                break;
            case 'nome_desc':
                $sql .= "ORDER BY nome_produto DESC ";
                break;
            case 'estoque_desc':
                $sql .= "ORDER BY stock DESC ";
                break;
            default: // id_asc
                $sql .= "ORDER BY id_produto ASC ";
        }
        
        // CORREÇÃO: Concatenar LIMIT e OFFSET diretamente na string SQL
        // já que os valores são inteiros validados e seguros
        $sql .= "LIMIT $limite OFFSET $offset";
        
        // Executar a consulta e retornar os resultados
        return $bd->select($sql, $parametros);
    }
    
    // ===========================================================
    public function lista_categorias() {
        $bd = new Database();
        $resultados = $bd->select("SELECT DISTINCT categoria FROM produtos WHERE visivel = 1 ORDER BY categoria");
        
        $categorias = [];
        foreach ($resultados as $resultado) {
            if (!empty($resultado->categoria)) { // Verificar se categoria não está vazia
                $categorias[] = $resultado->categoria; // Usar [] em vez de array_push
            }
        }
        
        return $categorias;
    }
    
    // ===========================================================
    public function lista_paginas($limite = 16, $categoria = null, $termo_busca = '', $apenas_promocao = false) {
        $limite = max(1, (int)$limite);
        $bd = new Database();
        
        $sql = "SELECT COUNT(*) AS total FROM produtos p";
        
        // NOVO: Join com promoções se filtro ativo
        if ($apenas_promocao) {
            $sql .= " INNER JOIN promocoes pr ON p.id_produto = pr.id_produto 
                    AND pr.ativo = 1 
                    AND CURDATE() BETWEEN pr.data_inicio AND pr.data_fim";
        }
        
        $sql .= " WHERE p.visivel = 1";
        $parametros = [];
        
        if ($categoria !== null && $categoria != 'todos') {
            $categorias = $this->lista_categorias();
            if (in_array($categoria, $categorias)) {
                $sql .= " AND p.categoria = :categoria";
                $parametros[':categoria'] = $categoria;
            }
        }
        
        if (!empty($termo_busca)) {
            $sql .= " AND (p.nome_produto LIKE :termo OR p.descricao LIKE :termo)";
            $parametros[':termo'] = "%$termo_busca%";
        }
        
        $resultado = $bd->select($sql, $parametros);
        
        if (empty($resultado)) {
            return 1;
        }
        
        $total = (int)$resultado[0]->total;
        $total_paginas = ceil($total / $limite);
        
        return max(1, $total_paginas);
    }
    
    // ===========================================================
    public function verificar_stock_produto($id_produto) {
        $bd = new Database();
        $parametros = [':id_produto' => (int)$id_produto]; // Cast para int
        
        $resultados = $bd->select("
            SELECT stock FROM produtos
            WHERE id_produto = :id_produto
            AND visivel = 1
            AND stock > 0
        ", $parametros);
        
        return count($resultados) > 0;
    }
    
    // ===========================================================
    public function obter_stock_produto($id_produto) {
        $bd = new Database();
        $parametros = [':id_produto' => (int)$id_produto]; // Cast para int
        
        $resultado = $bd->select("
            SELECT stock FROM produtos
            WHERE id_produto = :id_produto
            AND visivel = 1
        ", $parametros);
        
        if (empty($resultado)) {
            return 0;
        }
        
        return (int)$resultado[0]->stock;
    }
    
    // ===========================================================
    public function atualizar_stock_produto($id_produto, $quantidade) {
        $id_produto = (int)$id_produto;
        $quantidade = (int)$quantidade;
        
        $bd = new Database();
        
        try {
            // Iniciar transação para garantir consistência de dados
            $bd->beginTransaction();
            
            // Verificar se produto existe
            $produto_existe = $bd->select("
                SELECT id_produto FROM produtos 
                WHERE id_produto = :id_produto AND visivel = 1
            ", [':id_produto' => $id_produto]);
            
            if (empty($produto_existe)) {
                throw new \Exception('Produto não encontrado');
            }
            
            // Verificar estoque atual do produto
            $stock_atual = $this->obter_stock_produto($id_produto);
            
            // Calcular novo estoque
            $novo_stock = max(0, $stock_atual + $quantidade);
            
            // Atualizar o estoque
            $parametros = [
                ':id_produto' => $id_produto,
                ':novo_stock' => $novo_stock
            ];
            
            $resultado = $bd->update("
                UPDATE produtos
                SET stock = :novo_stock
                WHERE id_produto = :id_produto
            ", $parametros);
            
            // Verificar se a atualização foi bem-sucedida
            if ($resultado === false) {
                throw new \Exception('Falha ao atualizar o estoque');
            }
            
            // Confirmar transação
            $bd->commit();
            
            return [
                'status' => 'success',
                'estoque_anterior' => $stock_atual,
                'estoque_atual' => $novo_stock,
                'alteracao' => $quantidade
            ];
            
        } catch (\Exception $e) {
            // Reverter transação em caso de erro
            $bd->rollback();
            
            return [
                'status' => 'error',
                'mensagem' => 'Erro ao atualizar estoque: ' . $e->getMessage()
            ];
        }
    }
    
    // ===========================================================
    public function reduzir_stock_apos_compra($produtos_carrinho) {
        if (empty($produtos_carrinho)) {
            return ['status' => 'success', 'message' => 'Nenhum produto para atualizar'];
        }
        
        $bd = new Database();
        $resultados = [];
        
        try {
            // Iniciar transação para garantir consistência de dados
            $bd->beginTransaction();
            
            // Primeiro, verificar se há estoque suficiente para todos os produtos
            if (!$this->verificar_stock_carrinho($produtos_carrinho)) {
                throw new \Exception('Estoque insuficiente para um ou mais produtos');
            }
            
            foreach ($produtos_carrinho as $produto) {
                if (!isset($produto->id_produto) || !isset($produto->quantidade)) {
                    continue;
                }
                
                $id_produto = (int)$produto->id_produto;
                $quantidade = (int)$produto->quantidade;
                
                if ($quantidade <= 0) {
                    continue; // Pular produtos com quantidade inválida
                }
                
                // Obter estoque atual
                $stock_atual = $this->obter_stock_produto($id_produto);
                
                // Calcular novo estoque
                $novo_stock = max(0, $stock_atual - $quantidade);
                
                // Atualizar o estoque
                $parametros = [
                    ':id_produto' => $id_produto,
                    ':novo_stock' => $novo_stock
                ];
                
                $resultado = $bd->update("
                    UPDATE produtos 
                    SET stock = :novo_stock
                    WHERE id_produto = :id_produto
                ", $parametros);
                
                if ($resultado === false) {
                    throw new \Exception("Falha ao atualizar estoque do produto ID: $id_produto");
                }
                
                // Registrar resultado
                $resultados[$id_produto] = [
                    'estoque_anterior' => $stock_atual,
                    'estoque_atual' => $novo_stock,
                    'reducao' => $quantidade
                ];
            }
            
            // Confirmar transação
            $bd->commit();
            
            return [
                'status' => 'success',
                'message' => 'Estoque atualizado com sucesso',
                'detalhes' => $resultados
            ];
            
        } catch (\Exception $e) {
            // Reverter transação em caso de erro
            $bd->rollback();
            
            return [
                'status' => 'error',
                'message' => 'Erro ao atualizar estoque: ' . $e->getMessage()
            ];
        }
    }
    
    // ===========================================================
    public function verificar_stock_carrinho($produtos_carrinho) {
        if (empty($produtos_carrinho)) {
            return true;
        }
        
        $bd = new Database();
        
        foreach ($produtos_carrinho as $produto) {
            if (!isset($produto->id_produto) || !isset($produto->quantidade)) {
                return false; // Dados do produto inválidos
            }
            
            $id_produto = (int)$produto->id_produto;
            $quantidade = (int)$produto->quantidade;
            
            if ($quantidade <= 0) {
                return false; // Quantidade inválida
            }
            
            $parametros = [':id_produto' => $id_produto];
            
            $resultado = $bd->select("
                SELECT stock FROM produtos
                WHERE id_produto = :id_produto
                AND visivel = 1
            ", $parametros);
            
            if (empty($resultado)) {
                return false; // Produto não encontrado
            }
            
            if ((int)$resultado[0]->stock < $quantidade) {
                return false; // Estoque insuficiente
            }
        }
        
        return true;
    }
    
    // ===========================================================
    public function listar_produtos_estoque_baixo($limite_estoque = 10) {
        $bd = new Database();
        $parametros = [':limite' => (int)$limite_estoque];
        
        return $bd->select("
            SELECT id_produto, nome_produto, stock, categoria
            FROM produtos
            WHERE visivel = 1
            AND stock <= :limite
            ORDER BY stock ASC, nome_produto ASC
        ", $parametros);
    }
    
    // ===========================================================
    public function buscar_produtos_por_ids($ids) {
        if (empty($ids)) {
            return [];
        }
        
        // Garantir que todos os IDs sejam inteiros
        if (is_array($ids)) {
            $ids = array_map('intval', $ids);
            $ids = array_filter($ids, function($id) { return $id > 0; });
            $ids_string = implode(',', $ids);
        } else {
            $ids_array = explode(',', $ids);
            $ids_array = array_map('intval', $ids_array);
            $ids_array = array_filter($ids_array, function($id) { return $id > 0; });
            $ids_string = implode(',', $ids_array);
        }
        
        if (empty($ids_string)) {
            return [];
        }
        
        $bd = new Database();
        return $bd->select("
            SELECT * FROM produtos
            WHERE id_produto IN ($ids_string)
            AND visivel = 1
        ");
    }
    
    // ===========================================================
    public function obter_produto_por_id($id_produto) {
        $bd = new Database();
        $parametros = [':id_produto' => (int)$id_produto];
        
        $resultados = $bd->select("
            SELECT * FROM produtos
            WHERE id_produto = :id_produto
            AND visivel = 1
        ", $parametros);
        
        return !empty($resultados) ? $resultados[0] : null;
    }
    
    // ===========================================================
    public function registrar_notificacao_estoque($id_produto, $email) {
        $id_produto = (int)$id_produto;
        $email = trim($email);
        
        // Verificar se o produto existe
        $produto = $this->obter_produto_por_id($id_produto);
        if (!$produto) {
            return ['status' => 'error', 'message' => 'Produto não encontrado'];
        }
        
        // Verificar se o e-mail é válido
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['status' => 'error', 'message' => 'E-mail inválido'];
        }
        
        $bd = new Database();
        
        try {
            // Verificar se já existe uma notificação para este email e produto
            $parametros = [
                ':id_produto' => $id_produto,
                ':email' => $email
            ];
            
            $resultados = $bd->select("
                SELECT id FROM notificacoes_estoque
                WHERE id_produto = :id_produto
                AND email = :email
                AND ativo = 1
            ", $parametros);
            
            if (!empty($resultados)) {
                return ['status' => 'error', 'message' => 'Você já está na lista de notificações para este produto'];
            }
            
            // Registrar a notificação
            $parametros = [
                ':id_produto' => $id_produto,
                ':email' => $email,
                ':data_registo' => date('Y-m-d H:i:s')
            ];
            
            $resultado = $bd->insert("
                INSERT INTO notificacoes_estoque
                (id_produto, email, data_registo, ativo)
                VALUES
                (:id_produto, :email, :data_registo, 1)
            ", $parametros);
            
            if ($resultado === false) {
                throw new \Exception('Falha ao registrar notificação');
            }
            
            return ['status' => 'success', 'message' => 'Notificação registrada com sucesso'];
            
        } catch (\Exception $e) {
            return ['status' => 'error', 'message' => 'Erro ao registrar notificação: ' . $e->getMessage()];
        }
    }


    // ===========================================================
    //                  MÉTODOS DE FAVORITOS
    // ===========================================================

    public function adicionar_favorito($id_cliente, $id_produto) {
        $id_cliente = (int)$id_cliente;
        $id_produto = (int)$id_produto;
        
        // Verificar se o produto existe e está visível
        $produto = $this->obter_produto_por_id($id_produto);
        if (!$produto) {
            return ['status' => 'error', 'message' => 'Produto não encontrado'];
        }
        
        $bd = new Database();
        
        try {
            // Verificar se já existe nos favoritos
            $parametros = [
                ':id_cliente' => $id_cliente,
                ':id_produto' => $id_produto
            ];
            
            $existe = $bd->select("
                SELECT id FROM favoritos
                WHERE id_cliente = :id_cliente
                AND id_produto = :id_produto
            ", $parametros);
            
            if (!empty($existe)) {
                return ['status' => 'error', 'message' => 'Produto já está nos favoritos'];
            }
            
            // Adicionar aos favoritos
            $resultado = $bd->insert("
                INSERT INTO favoritos (id_cliente, id_produto, criado_em)
                VALUES (:id_cliente, :id_produto, NOW())
            ", $parametros);
            
            if ($resultado === false) {
                throw new \Exception('Falha ao adicionar favorito');
            }
            
            return ['status' => 'success', 'message' => 'Produto adicionado aos favoritos'];
            
        } catch (\Exception $e) {
            return ['status' => 'error', 'message' => 'Erro ao adicionar favorito: ' . $e->getMessage()];
        }
    }

    // ===========================================================
    public function remover_favorito($id_cliente, $id_produto) {
        $id_cliente = (int)$id_cliente;
        $id_produto = (int)$id_produto;
        
        $bd = new Database();
        
        try {
            $parametros = [
                ':id_cliente' => $id_cliente,
                ':id_produto' => $id_produto
            ];
            
            $resultado = $bd->delete("
                DELETE FROM favoritos
                WHERE id_cliente = :id_cliente
                AND id_produto = :id_produto
            ", $parametros);
            
            if ($resultado === false) {
                throw new \Exception('Falha ao remover favorito');
            }
            
            return ['status' => 'success', 'message' => 'Produto removido dos favoritos'];
            
        } catch (\Exception $e) {
            return ['status' => 'error', 'message' => 'Erro ao remover favorito: ' . $e->getMessage()];
        }
    }

    // ===========================================================
    public function verificar_favorito($id_cliente, $id_produto) {
        $bd = new Database();
        $parametros = [
            ':id_cliente' => (int)$id_cliente,
            ':id_produto' => (int)$id_produto
        ];
        
        $resultados = $bd->select("
            SELECT id FROM favoritos
            WHERE id_cliente = :id_cliente
            AND id_produto = :id_produto
        ", $parametros);
        
        return count($resultados) > 0;
    }

    // ===========================================================
    public function listar_favoritos($id_cliente) {
        $bd = new Database();
        $parametros = [':id_cliente' => (int)$id_cliente];
        
        return $bd->select("
            SELECT 
                p.*,
                f.criado_em as data_favorito
            FROM favoritos f
            INNER JOIN produtos p ON f.id_produto = p.id_produto
            WHERE f.id_cliente = :id_cliente
            AND p.visivel = 1
            ORDER BY f.criado_em DESC
        ", $parametros);
    }

    // ===========================================================
    public function contar_favoritos($id_cliente) {
        $bd = new Database();
        $parametros = [':id_cliente' => (int)$id_cliente];
        
        $resultado = $bd->select("
            SELECT COUNT(*) as total
            FROM favoritos f
            INNER JOIN produtos p ON f.id_produto = p.id_produto
            WHERE f.id_cliente = :id_cliente
            AND p.visivel = 1
        ", $parametros);
        
        return !empty($resultado) ? (int)$resultado[0]->total : 0;
    }

    
    // ===========================================================
    //             VERIFICAR SE PRODUTO TEM PROMOÇÃO ATIVA
    // ===========================================================

    public function verificar_promocao_ativa($id_produto) {
        $bd = new Database();
        $parametros = [':id_produto' => (int)$id_produto];
        
        $resultado = $bd->select("
            SELECT 
                id_promocao,
                desconto_percentual,
                data_inicio,
                data_fim
            FROM promocoes
            WHERE id_produto = :id_produto
            AND ativo = 1
            AND CURDATE() BETWEEN data_inicio AND data_fim
            LIMIT 1
        ", $parametros);
        
        return !empty($resultado) ? $resultado[0] : null;
    }

    // ===========================================================
    //                  CALCULAR PREÇO COM DESCONTO
    // ===========================================================

    public function calcular_preco_com_desconto($preco_original, $desconto_percentual) {
        $desconto = ($preco_original * $desconto_percentual) / 100;
        return $preco_original - $desconto;
    }

    // ===========================================================
    //              LISTAR PRODUTOS COM PROMOÇÕES (COM FILTRO)
    // ===========================================================

    public function lista_produtos_com_promocoes($categoria = null, $limite = 16, $pagina = 1, $ordem = 'nome_asc', $termo_busca = '', $apenas_promocao = false) {
        $limite = max(1, (int)$limite);
        $pagina = max(1, (int)$pagina);
        $offset = ($pagina - 1) * $limite;
        
        $bd = new Database();
        $categorias = $this->lista_categorias();
        
        $sql = "
            SELECT 
                p.*,
                pr.id_promocao,
                pr.desconto_percentual,
                pr.data_inicio,
                pr.data_fim,
                CASE 
                    WHEN pr.id_promocao IS NOT NULL THEN 
                        p.preco - (p.preco * pr.desconto_percentual / 100)
                    ELSE p.preco
                END as preco_final
            FROM produtos p
            LEFT JOIN promocoes pr ON p.id_produto = pr.id_produto 
                AND pr.ativo = 1 
                AND CURDATE() BETWEEN pr.data_inicio AND pr.data_fim
            WHERE p.visivel = 1
        ";
        
        $parametros = [];
        
        // NOVO: Filtro para apenas produtos em promoção
        if ($apenas_promocao) {
            $sql .= " AND pr.id_promocao IS NOT NULL";
        }
        
        // Filtro por categoria
        if ($categoria !== null && in_array($categoria, $categorias)) {
            $sql .= " AND p.categoria = :categoria";
            $parametros[':categoria'] = $categoria;
        }
        
        // Filtro por termo de busca
        if (!empty($termo_busca)) {
            $sql .= " AND (p.nome_produto LIKE :termo OR p.descricao LIKE :termo)";
            $parametros[':termo'] = "%$termo_busca%";
        }
        
        // Ordenação
        switch ($ordem) {
            case 'preco_asc':
                $sql .= " ORDER BY preco_final ASC";
                break;
            case 'preco_desc':
                $sql .= " ORDER BY preco_final DESC";
                break;
            case 'nome_asc':
                $sql .= " ORDER BY p.nome_produto ASC";
                break;
            case 'nome_desc':
                $sql .= " ORDER BY p.nome_produto DESC";
                break;
            case 'estoque_desc':
                $sql .= " ORDER BY p.stock DESC";
                break;
            default: // Produtos com promoção primeiro
                $sql .= " ORDER BY pr.id_promocao DESC, p.nome_produto ASC";
        }
        
        $sql .= " LIMIT $limite OFFSET $offset";
        
        return $bd->select($sql, $parametros);
    }

    

    // ===========================================================
    //               OBTER PRODUTO COM PROMOÇÃO
    // ===========================================================

    public function obter_produto_com_promocao($id_produto) {
        $bd = new Database();
        $parametros = [':id_produto' => (int)$id_produto];
        
        $resultado = $bd->select("
            SELECT 
                p.*,
                pr.id_promocao,
                pr.desconto_percentual,
                pr.data_inicio,
                pr.data_fim,
                CASE 
                    WHEN pr.id_promocao IS NOT NULL THEN 
                        p.preco - (p.preco * pr.desconto_percentual / 100)
                    ELSE p.preco
                END as preco_final
            FROM produtos p
            LEFT JOIN promocoes pr ON p.id_produto = pr.id_produto 
                AND pr.ativo = 1 
                AND CURDATE() BETWEEN pr.data_inicio AND pr.data_fim
            WHERE p.id_produto = :id_produto
            AND p.visivel = 1
        ", $parametros);
        
        return !empty($resultado) ? $resultado[0] : null;
    }

    // ===========================================================
    //              LISTAR APENAS PRODUTOS EM PROMOÇÃO
    // ===========================================================

    public function listar_produtos_em_promocao($limite = 10) {
        $bd = new Database();
        
        return $bd->select("
            SELECT 
                p.*,
                pr.desconto_percentual,
                pr.data_inicio,
                pr.data_fim,
                p.preco - (p.preco * pr.desconto_percentual / 100) as preco_final
            FROM produtos p
            INNER JOIN promocoes pr ON p.id_produto = pr.id_produto
            WHERE p.visivel = 1
            AND pr.ativo = 1
            AND CURDATE() BETWEEN pr.data_inicio AND pr.data_fim
            ORDER BY pr.desconto_percentual DESC
            LIMIT $limite
        ");
    }
        
    // ===========================================================
    public function debug_paginacao($categoria = null, $limite = 10, $pagina = 1, $termo_busca = '') {
        $limite = max(1, (int)$limite);
        $pagina = max(1, (int)$pagina);
        $total = $this->lista_paginas($limite, $categoria, $termo_busca);
        $offset = ($pagina - 1) * $limite;
        
        return [
            'pagina_atual' => $pagina,
            'limite_por_pagina' => $limite,
            'offset' => $offset,
            'total_paginas' => $total,
            'categoria' => $categoria,
            'termo_busca' => $termo_busca
        ];
    }    

}