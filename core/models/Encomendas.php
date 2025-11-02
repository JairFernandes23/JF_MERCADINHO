<?php

namespace core\models;

use core\classes\Database;
use core\classes\Store;

class Encomendas
{
    // ================================================================ 
    public function guardar_encomenda($dados_encomenda, $dados_produtos){

        $bd = new Database();

        // -----------------------------------------------------
        // guardar os dados da encomenda
        $parametros = [
            ':id_cliente' => $_SESSION['cliente'],
            ':morada' => $dados_encomenda['morada'],
            ':cidade' => $dados_encomenda['cidade'],
            ':email' => $dados_encomenda['email'],
            ':telefone' => $dados_encomenda['telefone'],
            ':codigo_encomenda' => $dados_encomenda['codigo_encomenda'],
            ':estado' => $dados_encomenda['estado'],
            ':mensagem' => $dados_encomenda['mensagem'],
            ':horario_entrega' => $dados_encomenda['horario_entrega']
        ];
        
        $bd->insert("
            INSERT INTO encomendas VALUES(
                0,
                :id_cliente,
                NOW(),
                :morada,
                :cidade,
                :email,
                :telefone,
                :codigo_encomenda,
                :estado,
                :mensagem,
                :horario_entrega,
                NOW(),
                NOW()
            )
        ", $parametros);

        // buscar o id_encomenda
        $id_encomenda = $bd->select("
            SELECT MAX(id_encomenda) id_encomenda 
            FROM encomendas
        ")[0]->id_encomenda;

        // -----------------------------------------------
        // guardar os dados dos produtos
        foreach ($dados_produtos as $produto) {
            $parametros = [
                ':id_encomenda' => $id_encomenda,
                ':designacao_produto' => $produto['designacao_produto'],
                ':preco_unidade' => $produto['preco_unidade'],
                ':quantidade' => $produto['quantidade'],
            ];

            $bd->insert("
            INSERT INTO encomenda_produto VALUES(
                0,
                :id_encomenda,
                :designacao_produto,
                :preco_unidade,
                :quantidade,
                NOW()
            )", $parametros);
        }
        
        // ✅ RETORNAR O ID DA ENCOMENDA
        return $id_encomenda;
    }

    // ================================================================
    public function buscar_historico_encomendas($id_cliente){
        // buscar o histório de encomendas do cliente = id_cliente
        $parametros = [
            ':id_cliente' => $id_cliente
        ];

        $bd = new Database();
        $resultados = $bd->select("
            SELECT id_encomenda, data_encomenda, codigo_encomenda, estado
            FROM encomendas
            WHERE id_cliente = :id_cliente
            ORDER BY data_encomenda DESC
        ", $parametros);

        return $resultados;
    }

    // ================================================================
    public function verificar_encomenda_cliente($id_cliente, $id_encomenda){
        // verificar se a encomenda pertence ao cliente identificado
        $parametros = [
            ':id_cliente' => $id_cliente,
            ':id_encomenda' => $id_encomenda
        ];

        $bd = new Database();
        $resultado = $bd->select("
            SELECT id_encomenda
            FROM encomendas
            WHERE id_encomenda = :id_encomenda
            AND id_cliente = :id_cliente
        ", $parametros);

        return count($resultado) == 0 ? false : true;
    }

    // ================================================================
    public function detalhes_de_encomenda($id_cliente, $id_encomenda) {
        $bd = new Database();
        
        // Buscar dados gerais da encomenda
        $parametros = [
            ':id_cliente' => $id_cliente,
            ':id_encomenda' => $id_encomenda
        ];
        
        $dados_encomenda = $bd->select("
            SELECT * FROM encomendas
            WHERE id_cliente = :id_cliente
            AND id_encomenda = :id_encomenda
        ", $parametros)[0];
        
        // ✅ NOVA QUERY: Buscar produtos COM dados da tabela promocoes_clientes
        $parametros = [':id_encomenda' => $id_encomenda];
        
        $produtos_encomenda = $bd->select("
            SELECT 
                ep.id_encomenda_produto,
                ep.id_encomenda,
                ep.designacao_produto,
                ep.preco_unidade,
                ep.quantidade,
                e.data_encomenda,
                p.id_produto,
                
                -- Dados da promoção (se existir registro em promocoes_clientes)
                pc.id_promocao,
                pc.preco_original,
                pc.desconto_percentual,
                pc.preco_com_desconto,
                pc.valor_economizado,
                
                -- Verificar se produto foi comprado em promoção
                CASE 
                    WHEN pc.id_promocao_cliente IS NOT NULL THEN 1
                    ELSE 0
                END as tem_promocao,
                
                -- Usar preço original da tabela promocoes_clientes se existir
                CASE 
                    WHEN pc.preco_original IS NOT NULL THEN pc.preco_original
                    ELSE ep.preco_unidade
                END as preco_sem_promocao,
                
                -- Calcular economia por unidade
                CASE 
                    WHEN pc.valor_economizado IS NOT NULL 
                    THEN pc.valor_economizado / pc.quantidade
                    ELSE 0
                END as economia_unitaria
                
            FROM encomenda_produto ep
            INNER JOIN encomendas e ON ep.id_encomenda = e.id_encomenda
            LEFT JOIN produtos p ON ep.designacao_produto = p.nome_produto
            
            -- ✅ JOIN com promocoes_clientes para pegar dados reais da promoção
            LEFT JOIN promocoes_clientes pc ON pc.id_encomenda = ep.id_encomenda
                AND pc.id_produto = p.id_produto
                
            WHERE ep.id_encomenda = :id_encomenda
            ORDER BY ep.id_encomenda_produto
        ", $parametros);
        
        return [
            'dados_encomenda' => $dados_encomenda,
            'produtos_encomenda' => $produtos_encomenda
        ];
    }

    // ================================================================
    public function efetuar_pagamento($codigo_encomenda){
        $parametros = [
            ':codigo_encomenda' => $codigo_encomenda
        ];

        $bd = new Database();
        $resultado = $bd->select("
            SELECT * FROM encomendas 
            WHERE codigo_encomenda = :codigo_encomenda 
            AND estado = 'PENDENTE'", $parametros);

        if(count($resultado) == 0){
            return false;
        }

        // efetuar a alteração do estado da encomenda indicada
        $bd->update("
            UPDATE encomendas
            SET estado = 'EM PROCESSAMENTO',
            atualizado_em = NOW()
            WHERE codigo_encomenda = :codigo_encomenda
        ", $parametros);

        return true;
    }

    // ================================================================
    public function buscar_encomendas_paginadas($id_cliente, $pagina, $itens_por_pagina, $termo_pesquisa = '', $filtro_estado = ''){
        // Calcular o OFFSET para a consulta
        $offset = ($pagina - 1) * $itens_por_pagina;
        
        // Construir a consulta SQL base
        $sql_base = "SELECT 
                        e.id_encomenda,
                        e.codigo_encomenda,
                        DATE_FORMAT(e.data_encomenda, '%d/%m/%Y %H:%i:%s') AS data_encomenda,
                        e.estado
                    FROM encomendas e
                    WHERE id_cliente = :id_cliente";
        
        $parametros = [
            ':id_cliente' => $id_cliente
        ];
        
        // Adicionar condições de pesquisa se necessário
        if (!empty($termo_pesquisa)) {
            $sql_base .= " AND (e.codigo_encomenda LIKE :termo_pesquisa 
                        OR DATE_FORMAT(e.data_encomenda, '%d/%m/%Y') LIKE :termo_pesquisa)";
            $parametros[':termo_pesquisa'] = "%{$termo_pesquisa}%";
        }
        
        if (!empty($filtro_estado)) {
            $sql_base .= " AND LOWER(e.estado) = :estado";
            $parametros[':estado'] = strtolower($filtro_estado);
        }
        
        // SQL para contar o total de registros
        $sql_total = "SELECT COUNT(*) AS total FROM ({$sql_base}) AS subquery";
        
        // Executar a consulta para obter o total
        $bd = new Database();
        $resultado_total = $bd->select($sql_total, $parametros);
        $total_encomendas = $resultado_total[0]->total;
        
        // Calcular total de páginas
        $total_paginas = ceil($total_encomendas / $itens_por_pagina);
        
        // SQL final com paginação
        $sql_base .= " ORDER BY e.data_encomenda DESC LIMIT {$itens_por_pagina} OFFSET {$offset}";
        
        // Executar a consulta para obter os registros paginados
        $encomendas_paginadas = $bd->select($sql_base, $parametros);
        
        return [
            'encomendas' => $encomendas_paginadas,
            'total' => $total_encomendas,
            'total_paginas' => $total_paginas
        ];
    }
    
}