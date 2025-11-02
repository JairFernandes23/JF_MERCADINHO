<?php

namespace core\models;

use core\classes\Database;
use core\classes\Store;

class AdminModel
{
    // ============================================================================
    //                              VALIDAÇÃO DO LOGIN
    // ============================================================================

    public function validar_login($usuario_admin, $senha){

        // verificar se o login é válido
        $parametros = [
            ':usuario_admin' => $usuario_admin
        ];

        $bd = new Database();
        $resultados = $bd->select("
            SELECT * FROM admins 
            WHERE usuario = :usuario_admin 
            AND apagado_em IS NULL
        ", $parametros);

        if (count($resultados) != 1) {
            // não existe usuário admin
            return false;
        } else {

            // temos usuário admin. Vamos ver a sua password
            $usuario_admin = $resultados[0];

            // verificar a password
            if (!password_verify($senha, $usuario_admin->senha)) {

                // password inválida
                return false;

            } else {

                // login válido
                return $usuario_admin;
            }
        }
    }


    // ============================================================================
    //                        PAGINA PARA VER OS DADOS DO ADMIN
    // ============================================================================

    public function buscar_dados_admin($id_admin){

        $parametros = [
            'id_admin' => $id_admin
        ];

        $bd = new Database();
        $resultados = $bd->select("
            SELECT 
                usuario,
                nome_admin
            FROM admins 
            WHERE id_admin = :id_admin
        ", $parametros);
        return $resultados[0];
    }

    public function verificar_se_email_existe_noutra_conta_admin($id_admin, $usuario){          
        // verificar se existe a conta de email noutra conta de admin         
        $parametros = [             
            ':usuario' => $usuario,             
            ':id_admin' => $id_admin         
        ];          

        $bd = new Database();                  

        $resultados = $bd->select("             
            SELECT id_admin             
            FROM admins             
            WHERE id_admin <> :id_admin             
            AND usuario = :usuario         
        ", $parametros);          

        if(count($resultados) != 0){             
            return true;         
        } else {             
            return false;         
        }     
    }

    public function atualizar_dados_admin( $usuario, $nome_admin){

        // atualiza os dados do admin na base de dados
        $parametros = [
            ':id_admin' => $_SESSION['admin'],
            ':usuario' => $usuario,
            ':nome_admin' => $nome_admin
        ];

        $bd = new Database();

        $bd->update("
            UPDATE admins
            SET
                usuario = :usuario,
                nome_admin = :nome_admin,
                atualizado_em = NOW()
            WHERE id_admin = :id_admin
        ", $parametros);
    }

    public function ver_se_senha_esta_correta_admin($id_admin, $senha_atual){

        // verifica se a senha atual está correta (de acordo com o que está na base de dados)
        $parametros = [
            ':id_admin' => $id_admin
        ];

        $bd = new Database();

        $senha_na_bd = $bd->select("
            SELECT senha 
            FROM admins 
            WHERE id_admin = :id_admin
        ", $parametros)[0]->senha;

        // verificar se a senha corresponde à senha atualmente na bd
        return password_verify($senha_atual, $senha_na_bd);
    }

    public function atualizar_a_nova_senha_admin($id_admin, $nova_senha){

        // atualização da senha do cliente
        $parametros = [
            ':id_admin' => $id_admin,
            ':nova_senha' => password_hash($nova_senha, PASSWORD_DEFAULT)
        ];

        $bd = new Database();
        $bd->update("
            UPDATE admins
            SET
                senha = :nova_senha,
                atualizado_em = NOW()
            WHERE id_admin = :id_admin
        ", $parametros);
    }


    // ============================================================================
    //                           PAGINA PARA VER OS PRODUTOS
    // ============================================================================

    public function perfil_produtos(){
        // vai buscar todos os clientes registados na base de dados
        $bd = new Database();
        $resultados = $bd->select("
            SELECT 
                produtos.id_produto,
                produtos.categoria,
                produtos.nome_produto,
                produtos.descricao,
                produtos.imagem,
                produtos.preco,
                produtos.stock,
                produtos.visivel,
                produtos.criado_em,
                produtos.atualizado_em,
            COUNT(encomendas.id_encomenda) total_encomendas
            FROM produtos LEFT JOIN encomendas
            ON produtos.id_produto = encomendas.id_cliente
            GROUP BY produtos.id_produto
        ");
        return $resultados;
    }

    public function buscar_dados_produtos($id_produto){

        $parametros = [
            'id_produto' => $id_produto
        ];

        $bd = new Database();
        $resultados = $bd->select("
            SELECT 
                categoria,
                nome_produto,
                imagem,
                preco,
                stock,
                visivel
            FROM produtos 
            WHERE id_produto = :id_produto
        ", $parametros);
        return $resultados[0];
    }

    public function buscar_produtos($id_produto){
        $parametros = [
            'id_produto' => $id_produto
        ];

        $bd = new Database();
        $resultados = $bd->select("
                SELECT 
                    *
                FROM produtos 
                WHERE id_produto = :id_produto
            ", $parametros);
        return $resultados[0];
    }

    public function atualizar_dados_produtos($id_produto, $categoria, $nome_produto, $imagem, $preco, $stock, $visivel) {
        // Atualiza os dados do produto na base de dados
        $parametros = [
            ':id_produto' => $id_produto,
            ':categoria' => $categoria,
            ':nome_produto' => $nome_produto,
            ':imagem' => $imagem,
            ':preco' => $preco,
            ':stock' => $stock,
            ':visivel' => $visivel
        ];
        
        $bd = new Database();
        $bd->update("
            UPDATE produtos
            SET 
                categoria = :categoria,
                nome_produto = :nome_produto,
                imagem = :imagem,
                preco = :preco,
                stock = :stock,
                visivel = :visivel,
                atualizado_em = NOW()
            WHERE id_produto = :id_produto
        ", $parametros);
    }

    public function adicionar_produtos($categoria, $nome_produto, $descricao, $imagem, $preco, $stock, $visivel, $destaque){
        // Preparar a data atual para os campos de timestamp
        $data_atual = date('Y-m-d H:i:s');
            
        // Verificar se o stock é válido
        $stock = is_numeric($stock) ? (int)$stock : 0;
        
        // Validar o preço (garantir formato decimal)
        $preco = str_replace(',', '.', $preco); // Substituir vírgula por ponto
        $preco = is_numeric($preco) ? (float)$preco : 0;
        
        // database
        $bd = new Database();
          
        // parameters
        $parametros = [
            ':categoria' => $categoria,
            ':nome_produto' => $nome_produto,
            ':descricao' => $descricao,
            ':imagem' => $imagem,
            ':preco' => $preco,
            ':stock' => $stock,
            ':visivel' => $visivel,   // Agora passando 'sim' ou 'nao'
            ':destaque' => $destaque, // Agora passando 'sim' ou 'nao'
            ':criado_em' => $data_atual,
            ':atualizado_em' => $data_atual
        ];
            
        // insert the new product
        $bd->insert("
            INSERT INTO produtos(categoria, nome_produto, descricao, imagem, preco, stock, visivel, destaque, criado_em, atualizado_em)
            VALUES(:categoria, :nome_produto, :descricao, :imagem, :preco, :stock, :visivel, :destaque, :criado_em, :atualizado_em)
        ", $parametros);
        
        // Retornar true para indicar sucesso
        return true;
    }

    public function apagar_produtos($id_produto){
        $bd = new Database();
        
        // Verificar se o produto existe
        $parametros = [
            ':id_produto' => $id_produto
        ];
        
        $resultado = $bd->select("
            SELECT * FROM produtos 
            WHERE id_produto = :id_produto
        ", $parametros);
        
        if(count($resultado) == 0){
            return false;
        }
        
        // Apagar o produto da base de dados
        $bd->delete("
            DELETE FROM produtos 
            WHERE id_produto = :id_produto
        ", $parametros);
        
        return true;
    }


    // ============================================================================
    //                    PAGINA PARA VER AS PROMOÇÕES
    // ============================================================================

    public function listar_promocoes(){
        $bd = new Database();
        
        return $bd->select("
            SELECT 
                pr.*,
                p.nome_produto,
                p.preco,
                p.preco - (p.preco * pr.desconto_percentual / 100) as preco_com_desconto,
                CASE 
                    WHEN CURDATE() < pr.data_inicio THEN 'Agendada'
                    WHEN CURDATE() BETWEEN pr.data_inicio AND pr.data_fim THEN 'Ativa'
                    WHEN CURDATE() > pr.data_fim THEN 'Expirada'
                    ELSE 'Inativa'
                END as status_promocao
            FROM promocoes pr
            INNER JOIN produtos p ON pr.id_produto = p.id_produto
            ORDER BY pr.data_inicio DESC, pr.ativo DESC
        ");
    }

    public function buscar_promocao($id_promocao){
        $bd = new Database();
        $parametros = [':id_promocao' => $id_promocao];
        
        $resultado = $bd->select("
            SELECT 
                pr.*,
                p.nome_produto,
                p.preco
            FROM promocoes pr
            INNER JOIN produtos p ON pr.id_produto = p.id_produto
            WHERE pr.id_promocao = :id_promocao
        ", $parametros);
        
        return !empty($resultado) ? $resultado[0] : null;
    }

    public function adicionar_promocao($id_produto, $desconto_percentual, $data_inicio, $data_fim){
        // Validações
        if($desconto_percentual <= 0 || $desconto_percentual > 100){
            return ['success' => false, 'message' => 'Desconto deve estar entre 1% e 100%'];
        }
        
        if(strtotime($data_fim) < strtotime($data_inicio)){
            return ['success' => false, 'message' => 'Data de fim deve ser posterior à data de início'];
        }
        
        // Verificar se já existe promoção ativa para o produto no período
        $bd = new Database();
        $parametros = [
            ':id_produto' => $id_produto,
            ':data_inicio' => $data_inicio,
            ':data_fim' => $data_fim
        ];
        
        $conflito = $bd->select("
            SELECT id_promocao 
            FROM promocoes 
            WHERE id_produto = :id_produto
            AND ativo = 1
            AND (
                (:data_inicio BETWEEN data_inicio AND data_fim)
                OR (:data_fim BETWEEN data_inicio AND data_fim)
                OR (data_inicio BETWEEN :data_inicio AND :data_fim)
            )
        ", $parametros);
        
        if(!empty($conflito)){
            return ['success' => false, 'message' => 'Já existe uma promoção ativa para este produto no período selecionado'];
        }
        
        // Inserir promoção
        $parametros = [
            ':id_produto' => $id_produto,
            ':desconto_percentual' => $desconto_percentual,
            ':data_inicio' => $data_inicio,
            ':data_fim' => $data_fim
        ];
        
        $bd->insert("
            INSERT INTO promocoes (id_produto, desconto_percentual, data_inicio, data_fim, ativo)
            VALUES (:id_produto, :desconto_percentual, :data_inicio, :data_fim, 1)
        ", $parametros);
        
        return ['success' => true, 'message' => 'Promoção criada com sucesso'];
    }

    public function atualizar_promocao($id_promocao, $desconto_percentual, $data_inicio, $data_fim, $ativo){
        // Validações
        if($desconto_percentual <= 0 || $desconto_percentual > 100){
            return ['success' => false, 'message' => 'Desconto deve estar entre 1% e 100%'];
        }
        
        if(strtotime($data_fim) < strtotime($data_inicio)){
            return ['success' => false, 'message' => 'Data de fim deve ser posterior à data de início'];
        }
        
        $bd = new Database();
        $parametros = [
            ':id_promocao' => $id_promocao,
            ':desconto_percentual' => $desconto_percentual,
            ':data_inicio' => $data_inicio,
            ':data_fim' => $data_fim,
            ':ativo' => $ativo
        ];
        
        $bd->update("
            UPDATE promocoes
            SET 
                desconto_percentual = :desconto_percentual,
                data_inicio = :data_inicio,
                data_fim = :data_fim,
                ativo = :ativo,
                atualizado_em = NOW()
            WHERE id_promocao = :id_promocao
        ", $parametros);
        
        return ['success' => true, 'message' => 'Promoção atualizada com sucesso'];
    }

    public function desativar_promocao($id_promocao){
        $bd = new Database();
        $parametros = [':id_promocao' => $id_promocao];
        
        $bd->update("
            UPDATE promocoes
            SET ativo = 0, atualizado_em = NOW()
            WHERE id_promocao = :id_promocao
        ", $parametros);
        
        return true;
    }

    public function ativar_promocao($id_promocao){
        $bd = new Database();
        $parametros = [':id_promocao' => $id_promocao];
        
        $bd->update("
            UPDATE promocoes
            SET ativo = 1, atualizado_em = NOW()
            WHERE id_promocao = :id_promocao
        ", $parametros);
        
        return true;
    }

    public function apagar_promocao($id_promocao){
        $bd = new Database();
        $parametros = [':id_promocao' => $id_promocao];
        
        $bd->delete("
            DELETE FROM promocoes
            WHERE id_promocao = :id_promocao
        ", $parametros);
        
        return true;
    }

    public function total_promocoes_ativas(){
        $bd = new Database();
        
        $resultado = $bd->select("
            SELECT COUNT(*) as total 
            FROM promocoes 
            WHERE ativo = 1 
            AND CURDATE() BETWEEN data_inicio AND data_fim
        ");
        
        return $resultado[0]->total;
    }


    
    // ============================================================================
    //              MÉTODOS PARA GERENCIAR PROMOÇÕES DE CLIENTES
    // ============================================================================

    public function registrar_compra_promocional($id_cliente, $id_produto, $id_promocao, $id_encomenda, $dados_produto) {
        $bd = new Database();
        
        try {
            // Buscar informações da promoção
            $parametros_promo = [':id_promocao' => $id_promocao];
            $promocao = $bd->select("
                SELECT desconto_percentual 
                FROM promocoes 
                WHERE id_promocao = :id_promocao
            ", $parametros_promo);
            
            if (empty($promocao)) {
                return false;
            }
            
            $desconto = $promocao[0]->desconto_percentual;
            $preco_original = $dados_produto['preco_original'];
            $preco_com_desconto = $dados_produto['preco_com_desconto'];
            $quantidade = $dados_produto['quantidade'];
            $valor_economizado = ($preco_original - $preco_com_desconto) * $quantidade;
            
            // Inserir registro na tabela promocoes_clientes
            $parametros = [
                ':id_cliente' => $id_cliente,
                ':id_produto' => $id_produto,
                ':id_promocao' => $id_promocao,
                ':id_encomenda' => $id_encomenda,
                ':nome_produto' => $dados_produto['nome_produto'],
                ':preco_original' => $preco_original,
                ':desconto_percentual' => $desconto,
                ':preco_com_desconto' => $preco_com_desconto,
                ':valor_economizado' => $valor_economizado,
                ':quantidade' => $quantidade,
                ':data_compra' => date('Y-m-d H:i:s')
            ];
            
            $bd->insert("
                INSERT INTO promocoes_clientes (
                    id_cliente, id_produto, id_promocao, id_encomenda,
                    nome_produto, preco_original, desconto_percentual,
                    preco_com_desconto, valor_economizado, quantidade,
                    data_compra, criado_em
                ) VALUES (
                    :id_cliente, :id_produto, :id_promocao, :id_encomenda,
                    :nome_produto, :preco_original, :desconto_percentual,
                    :preco_com_desconto, :valor_economizado, :quantidade,
                    :data_compra, NOW()
                )
            ", $parametros);
            
            return true;
            
        } catch (\Exception $e) {
            error_log("Erro ao registrar compra promocional: " . $e->getMessage());
            return false;
        }
    }

    // ============================================================================
    public function listar_compras_promocionais($filtros = []) {
        $bd = new Database();
        
        $sql = "
            SELECT 
                pc.*,
                c.nome_completo,
                c.email,
                p.categoria,
                p.imagem,
                e.codigo_encomenda,
                e.estado as estado_encomenda,
                pr.data_inicio as promocao_inicio,
                pr.data_fim as promocao_fim
            FROM promocoes_clientes pc
            INNER JOIN clientes c ON pc.id_cliente = c.id_cliente
            INNER JOIN produtos p ON pc.id_produto = p.id_produto
            INNER JOIN encomendas e ON pc.id_encomenda = e.id_encomenda
            INNER JOIN promocoes pr ON pc.id_promocao = pr.id_promocao
            WHERE 1=1
        ";
        
        $parametros = [];
        
        // Filtro por cliente
        if (!empty($filtros['id_cliente'])) {
            $sql .= " AND pc.id_cliente = :id_cliente";
            $parametros[':id_cliente'] = $filtros['id_cliente'];
        }
        
        // Filtro por produto
        if (!empty($filtros['id_produto'])) {
            $sql .= " AND pc.id_produto = :id_produto";
            $parametros[':id_produto'] = $filtros['id_produto'];
        }
        
        // Filtro por promoção
        if (!empty($filtros['id_promocao'])) {
            $sql .= " AND pc.id_promocao = :id_promocao";
            $parametros[':id_promocao'] = $filtros['id_promocao'];
        }
        
        // Filtro por período
        if (!empty($filtros['data_inicio'])) {
            $sql .= " AND pc.data_compra >= :data_inicio";
            $parametros[':data_inicio'] = $filtros['data_inicio'];
        }
        
        if (!empty($filtros['data_fim'])) {
            $sql .= " AND pc.data_compra <= :data_fim";
            $parametros[':data_fim'] = $filtros['data_fim'];
        }
        
        $sql .= " ORDER BY pc.data_compra DESC";
        
        return $bd->select($sql, $parametros);
    }

    // ============================================================================
    public function estatisticas_compras_promocionais($filtros = []) {
        $bd = new Database();
        
        $sql = "
            SELECT 
                COUNT(DISTINCT pc.id_cliente) as total_clientes,
                COUNT(DISTINCT pc.id_produto) as total_produtos_diferentes,
                COUNT(pc.id_promocao_cliente) as total_compras,
                SUM(pc.quantidade) as total_unidades_vendidas,
                SUM(pc.valor_economizado) as economia_total_clientes,
                AVG(pc.desconto_percentual) as desconto_medio,
                SUM(pc.preco_com_desconto * pc.quantidade) as receita_com_desconto,
                SUM(pc.preco_original * pc.quantidade) as receita_sem_desconto
            FROM promocoes_clientes pc
            WHERE 1=1
        ";
        
        $parametros = [];
        
        if (!empty($filtros['data_inicio'])) {
            $sql .= " AND pc.data_compra >= :data_inicio";
            $parametros[':data_inicio'] = $filtros['data_inicio'];
        }
        
        if (!empty($filtros['data_fim'])) {
            $sql .= " AND pc.data_compra <= :data_fim";
            $parametros[':data_fim'] = $filtros['data_fim'];
        }
        
        $resultado = $bd->select($sql, $parametros);
        return !empty($resultado) ? $resultado[0] : null;
    }

    // ============================================================================
    public function top_clientes_promocoes($limite = 10, $data_inicio = null, $data_fim = null) {
        $bd = new Database();
        
        $sql = "
            SELECT 
                c.id_cliente,
                c.nome_completo,
                c.email,
                COUNT(pc.id_promocao_cliente) as total_compras_promocionais,
                SUM(pc.quantidade) as total_produtos,
                SUM(pc.valor_economizado) as economia_total,
                SUM(pc.preco_com_desconto * pc.quantidade) as valor_gasto
            FROM clientes c
            INNER JOIN promocoes_clientes pc ON c.id_cliente = pc.id_cliente
            WHERE 1=1
        ";
        
        $parametros = [];
        
        if ($data_inicio) {
            $sql .= " AND pc.data_compra >= :data_inicio";
            $parametros[':data_inicio'] = $data_inicio;
        }
        
        if ($data_fim) {
            $sql .= " AND pc.data_compra <= :data_fim";
            $parametros[':data_fim'] = $data_fim;
        }
        
        $sql .= " 
            GROUP BY c.id_cliente, c.nome_completo, c.email
            ORDER BY economia_total DESC
            LIMIT " . (int)$limite;
        
        return $bd->select($sql, $parametros);
    }

    // ============================================================================
    public function produtos_mais_vendidos_promocoes($limite = 10, $data_inicio = null, $data_fim = null) {
        $bd = new Database();
        
        $sql = "
            SELECT 
                p.id_produto,
                p.nome_produto,
                p.categoria,
                p.imagem,
                COUNT(pc.id_promocao_cliente) as vezes_comprado,
                SUM(pc.quantidade) as total_vendido,
                AVG(pc.desconto_percentual) as desconto_medio,
                SUM(pc.valor_economizado) as economia_total,
                SUM(pc.preco_com_desconto * pc.quantidade) as receita_gerada
            FROM produtos p
            INNER JOIN promocoes_clientes pc ON p.id_produto = pc.id_produto
            WHERE 1=1
        ";
        
        $parametros = [];
        
        if ($data_inicio) {
            $sql .= " AND pc.data_compra >= :data_inicio";
            $parametros[':data_inicio'] = $data_inicio;
        }
        
        if ($data_fim) {
            $sql .= " AND pc.data_compra <= :data_fim";
            $parametros[':data_fim'] = $data_fim;
        }
        
        $sql .= " 
            GROUP BY p.id_produto, p.nome_produto, p.categoria, p.imagem
            ORDER BY total_vendido DESC
            LIMIT " . (int)$limite;
        
        return $bd->select($sql, $parametros);
    }

    // ============================================================================
    public function historico_promocoes_cliente($id_cliente) {
        $bd = new Database();
        $parametros = [':id_cliente' => $id_cliente];
        
        return $bd->select("
            SELECT 
                pc.*,
                p.categoria,
                p.imagem,
                e.codigo_encomenda,
                e.estado as estado_encomenda,
                pr.data_inicio,
                pr.data_fim
            FROM promocoes_clientes pc
            INNER JOIN produtos p ON pc.id_produto = p.id_produto
            INNER JOIN encomendas e ON pc.id_encomenda = e.id_encomenda
            INNER JOIN promocoes pr ON pc.id_promocao = pr.id_promocao
            WHERE pc.id_cliente = :id_cliente
            ORDER BY pc.data_compra DESC
        ", $parametros);
    }

    // ============================================================================
    public function economia_total_cliente($id_cliente, $data_inicio = null, $data_fim = null) {
        $bd = new Database();
        
        $sql = "
            SELECT 
                SUM(valor_economizado) as economia_total,
                COUNT(id_promocao_cliente) as total_compras,
                AVG(desconto_percentual) as desconto_medio
            FROM promocoes_clientes
            WHERE id_cliente = :id_cliente
        ";
        
        $parametros = [':id_cliente' => $id_cliente];
        
        if ($data_inicio) {
            $sql .= " AND data_compra >= :data_inicio";
            $parametros[':data_inicio'] = $data_inicio;
        }
        
        if ($data_fim) {
            $sql .= " AND data_compra <= :data_fim";
            $parametros[':data_fim'] = $data_fim;
        }
        
        $resultado = $bd->select($sql, $parametros);
        return !empty($resultado) ? $resultado[0] : null;
    }

    // ============================================================================
    public function exportar_compras_promocionais_csv($filtros = []) {
        $compras = $this->listar_compras_promocionais($filtros);
        
        $filename = "compras_promocionais_" . date('Y-m-d_His') . ".csv";
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        fputcsv($output, [
            'ID',
            'Cliente',
            'Email',
            'Produto',
            'Categoria',
            'Quantidade',
            'Preço Original (Akz)',
            'Desconto %',
            'Preço com Desconto (Akz)',
            'Economia (Akz)',
            'Total (Akz)',
            'Código Encomenda',
            'Data Compra'
        ], ';');
        
        foreach ($compras as $compra) {
            fputcsv($output, [
                $compra->id_promocao_cliente,
                $compra->nome_completo,
                $compra->email,
                $compra->nome_produto,
                $compra->categoria,
                $compra->quantidade,
                number_format($compra->preco_original, 2, ',', '.'),
                number_format($compra->desconto_percentual, 1, ',', '.'),
                number_format($compra->preco_com_desconto, 2, ',', '.'),
                number_format($compra->valor_economizado, 2, ',', '.'),
                number_format($compra->preco_com_desconto * $compra->quantidade, 2, ',', '.'),
                $compra->codigo_encomenda,
                date('d/m/Y H:i', strtotime($compra->data_compra))
            ], ';');
        }
        
        fclose($output);
        exit();
    }

  
    // ============================================================================
    //                         PAGINA PARA VER OS ADMINITRADORES
    // ============================================================================

    public function lista_admins(){
        // vai buscar todos os clientes registados na base de dados
        $bd = new Database();
        $resultados = $bd->select("
            SELECT 
                admins.id_admin,
                admins.nome_admin,
                admins.usuario,
                admins.senha,
                admins.criado_em,
                admins.atualizado_em,
                admins.apagado_em,
                CASE 
                    WHEN apagado_em IS NULL THEN 'Ativo' 
                    ELSE 'Desativado' 
                END as status, 
              
            COUNT(encomendas.id_encomenda) total_encomendas
            FROM admins LEFT JOIN encomendas
            ON admins.id_admin = encomendas.id_cliente
            GROUP BY admins.id_admin
        ");
        return $resultados;
    }

    public function verificar_se_email_existe($email){
        // database
        $bd = new Database();
        
        // search for admin with the provided email
        $parametros = [
            ':usuario' => $email
        ];
        
        $resultados = $bd->select("
            SELECT id_admin 
            FROM admins 
            WHERE usuario = :usuario
        ", $parametros);
        
        // if there's a result, the email already exists
        return count($resultados) != 0;
    }
    
    public function adicionar_admin($usuario, $nome_admin, $senha){
        // database
        $bd = new Database();
        
        // parameters
        $parametros = [
            ':usuario' => $usuario,
            ':senha' => password_hash($senha, PASSWORD_DEFAULT),
            ':nome_admin' => $nome_admin,
            ':criado_em' => date('Y-m-d H:i:s'),
            ':atualizado_em' => date('Y-m-d H:i:s')
        ];
        
        // insert the new admin
        $bd->insert("
            INSERT INTO admins(usuario, senha, nome_admin, criado_em, atualizado_em)
            VALUES(:usuario, :senha, :nome_admin, :criado_em, :atualizado_em)
        ", $parametros);
    }

    public function atualizar_dados_admin_sem_senha($id_admin, $usuario, $nome_admin) {
        // Atualiza os dados do admin na base de dados (sem alterar a senha)
        $parametros = [
            ':id_admin' => $id_admin,
            ':usuario' => $usuario,
            ':nome_admin' => $nome_admin
        ];

        $bd = new Database();

        $bd->update("
            UPDATE admins
            SET
                usuario = :usuario,
                nome_admin = :nome_admin,
                atualizado_em = NOW()
            WHERE id_admin = :id_admin
        ", $parametros);
        
        return true;
    }

    public function atualizar_dados_admin_com_senha($id_admin, $usuario, $nome_admin, $nova_senha) {
        // Atualiza os dados do admin na base de dados (incluindo nova senha)
        $parametros = [
            ':id_admin' => $id_admin,
            ':usuario' => $usuario,
            ':nome_admin' => $nome_admin,
            ':nova_senha' => password_hash($nova_senha, PASSWORD_DEFAULT)
        ];

        $bd = new Database();

        $bd->update("
            UPDATE admins
            SET
                usuario = :usuario,
                nome_admin = :nome_admin,
                senha = :nova_senha,
                atualizado_em = NOW()
            WHERE id_admin = :id_admin
        ", $parametros);
        
        return true;
    }

    public function desativar_admin($id_admin){
        $db = new Database();
        
        // Query para definir a data/hora atual no campo apagado_em
        $query = "UPDATE admins SET apagado_em = NOW() WHERE id_admin = :id_admin AND apagado_em IS NULL";
        
        $parametros = [
            ':id_admin' => $id_admin
        ];
        
        try {
            $result = $db->update($query, $parametros);
            
            // Verifica se algum registro foi afetado
            return $result !== false;
            
        } catch (\Exception $e) {
            // Log do erro para debug
            error_log("Erro ao desativar administrador ID $id_admin: " . $e->getMessage());
            return false;
        }
    }

    public function ativar_admin($id_admin){
        $db = new Database();
        
        // Query para definir NULL no campo apagado_em (ativando o admin)
        $query = "UPDATE admins SET apagado_em = NULL WHERE id_admin = :id_admin AND apagado_em IS NOT NULL";
        
        $parametros = [
            ':id_admin' => $id_admin
        ];
        
        try {
            $result = $db->update($query, $parametros);
            
            // Verifica se algum registro foi afetado
            return $result !== false;
            
        } catch (\Exception $e) {
            // Log do erro para debug
            error_log("Erro ao ativar administrador ID $id_admin: " . $e->getMessage());
            return false;
        }
    }

    public function admin_esta_ativo($id_admin){
        $db = new Database();
        
        $query = "SELECT id_admin FROM admins WHERE id_admin = :id_admin AND apagado_em IS NULL";
        
        $parametros = [
            ':id_admin' => $id_admin
        ];
        
        try {
            $resultado = $db->select($query, $parametros);
            return !empty($resultado);
            
        } catch (\Exception $e) {
            error_log("Erro ao verificar status do administrador ID $id_admin: " . $e->getMessage());
            return false;
        }
    }

    public function apagar_admin($id_admin) {
        $db = new \core\classes\Database();
        
        // Verifica se o administrador existe antes de tentar excluir
        $params = [
            ':id_admin' => $id_admin
        ];
        
        $resultados = $db->select("SELECT id_admin FROM admins WHERE id_admin = :id_admin", $params);
        
        if (count($resultados) == 0) {
            return false;
        }
        
        // Verificação antes da exclusão - para debug
        $admin_antes = $db->select("SELECT COUNT(*) as total FROM admins WHERE id_admin = :id_admin", $params)[0]->total;
        
        // Executa a exclusão
        $db->delete("DELETE FROM admins WHERE id_admin = :id_admin", $params);
        
        // Verificação após a exclusão para garantir que foi removido
        $admin_depois = $db->select("SELECT COUNT(*) as total FROM admins WHERE id_admin = :id_admin", $params)[0]->total;
        
        // Se o admin não existe mais após o delete, então foi bem-sucedido
        return ($admin_antes > 0 && $admin_depois == 0);
    }
    
             
    // ============================================================================
    //                          PAGINA PARA VER OS CLIENTES
    // ============================================================================

    public function lista_clientes(){
        $bd = new Database();
        $resultados = $bd->select("
            SELECT 
                c.*,
                COALESCE(e.total_encomendas, 0) as total_encomendas,
                COALESCE(f.total_favoritos, 0) as total_favoritos
            FROM clientes c
            LEFT JOIN (
                SELECT id_cliente, COUNT(*) as total_encomendas 
                FROM encomendas 
                GROUP BY id_cliente
            ) e ON c.id_cliente = e.id_cliente
            LEFT JOIN (
                SELECT id_cliente, COUNT(*) as total_favoritos 
                FROM favoritos 
                GROUP BY id_cliente
            ) f ON c.id_cliente = f.id_cliente
            ORDER BY c.nome_completo ASC
        ");
        return $resultados;
    }

    public function buscar_cliente($id_cliente){
        $parametros = [
            'id_cliente' => $id_cliente
        ];

        $bd = new Database();
        $resultados = $bd->select("
                SELECT 
                    *
                FROM clientes 
                WHERE id_cliente = :id_cliente
            ", $parametros);
        return $resultados[0];
    }

    public function buscar_encomendas_cliente($id_cliente){
        // buscar todas as encomendas do cliente indicado
        $parametros = [
            ':id_cliente' => $id_cliente
        ];
        $bd = new Database();
        return $bd->select("
            SELECT * FROM encomendas WHERE id_cliente = :id_cliente
        ", $parametros);
    }

    public function total_encomendas_cliente($id_cliente){
        $parametros = [
            'id_cliente' => $id_cliente
        ];
        $bd = new Database();
        return $bd->select("
            SELECT COUNT(*) total 
            FROM encomendas 
            WHERE id_cliente = :id_cliente
        ", $parametros)[0]->total;
    }

    public function verificar_se_email_cliente_existe_noutra_conta($id_cliente, $email){
        $parametros = [
            ':email' => $email,
            ':id_cliente' => $id_cliente
        ];
        
        $bd = new Database();
        $resultados = $bd->select("
            SELECT COUNT(*) as total 
            FROM clientes 
            WHERE email = :email 
            AND id_cliente != :id_cliente 
            AND apagado_em IS NULL
        ", $parametros);
        
        return ($resultados[0]->total > 0);
    }

    public function atualizar_dados_cliente($id_cliente, $email, $nome_completo, $telefone = null, $morada = null, $cidade = null, $activo = 1){
        try {
            $parametros = [
                ':email' => $email,
                ':nome_completo' => $nome_completo,
                ':telefone' => $telefone,
                ':morada' => $morada,
                ':cidade' => $cidade,
                ':activo' => $activo,
                ':id_cliente' => $id_cliente
            ];
            
            $bd = new Database();
            $bd->update("
                UPDATE clientes 
                SET 
                    email = :email,
                    nome_completo = :nome_completo,
                    telefone = :telefone,
                    morada = :morada,
                    cidade = :cidade,
                    activo = :activo,
                    atualizado_em = NOW()
                WHERE id_cliente = :id_cliente 
                AND apagado_em IS NULL
            ", $parametros);
            
            return true;
            
        } catch (\Exception $e) {
            // Log do erro
            error_log("Erro ao atualizar dados do cliente: " . $e->getMessage());
            return false;
        }
    }

    public function buscar_dados_cliente_completos($id_cliente){
        $parametros = [
            ':id_cliente' => $id_cliente
        ];
        
        $bd = new Database();
        $resultados = $bd->select("
            SELECT 
                id_cliente,
                email,
                nome_completo,
                telefone,
                morada,
                cidade,
                activo,
                criado_em,
                atualizado_em
            FROM clientes 
            WHERE id_cliente = :id_cliente 
            AND apagado_em IS NULL
        ", $parametros);
        
        return (!empty($resultados)) ? $resultados[0] : false;
    }

    public function desativar_cliente($id_cliente){
        // Prepara os parâmetros para a query
        $parametros = [
            ':id_cliente' => $id_cliente
        ];
        
        // Instancia o objeto de banco de dados
        $bd = new Database();
        
        // Primeiro, verificamos o estado atual do cliente
        $cliente = $bd->select("
            SELECT activo 
            FROM clientes 
            WHERE id_cliente = :id_cliente
        ", $parametros);
        
        // Se o cliente já estiver inativo, retornamos true (operação bem-sucedida)
        if (count($cliente) > 0 && $cliente[0]->activo == 0) {
            return true;
        }
        
        // Parâmetros para a atualização
        $parametros = [
            ':id_cliente' => $id_cliente,
            ':activo' => 0 // 0 para inativo
        ];
        
        // Atualiza o status do cliente para inativo
        $bd->update("
            UPDATE clientes 
            SET activo = :activo,
                atualizado_em = NOW()
            WHERE id_cliente = :id_cliente
        ", $parametros);
        
        return true;
    }
    
    public function ativar_cliente($id_cliente){
        // Prepara os parâmetros para a query
        $parametros = [
            ':id_cliente' => $id_cliente
        ];
        
        // Instancia o objeto de banco de dados
        $bd = new Database();
        
        // Primeiro, verificamos o estado atual do cliente
        $cliente = $bd->select("
            SELECT activo 
            FROM clientes 
            WHERE id_cliente = :id_cliente
        ", $parametros);
        
        // Se o cliente já estiver ativo, retornamos true (operação bem-sucedida)
        if (count($cliente) > 0 && $cliente[0]->activo == 1) {
            return true;
        }
        
        // Parâmetros para a atualização
        $parametros = [
            ':id_cliente' => $id_cliente,
            ':activo' => 1 // 1 para ativo
        ];
        
        // Atualiza o status do cliente para ativo
        $bd->update("
            UPDATE clientes 
            SET activo = :activo,
                atualizado_em = NOW()
            WHERE id_cliente = :id_cliente
        ", $parametros);
        
        return true;
    }

    public function apagar_cliente($id_cliente){
        // conexão à base de dados
        $bd = new Database();
        
        // verificar se o cliente existe
        $parametros = [
            ':id_cliente' => $id_cliente
        ];
        
        $resultado = $bd->select("
            SELECT id_cliente FROM clientes 
            WHERE id_cliente = :id_cliente
        ", $parametros);
        
        if(count($resultado) == 0){
            return false;
        }
        
        // verificar se o cliente tem encomendas associadas (redundância para segurança)
        $resultado = $bd->select("
            SELECT id_encomenda FROM encomendas 
            WHERE id_cliente = :id_cliente
        ", $parametros);
        
        if(count($resultado) > 0){
            return false; // cliente tem encomendas, não deve ser removido
        }
        
        // eliminar o cliente
        $bd->delete("
            DELETE FROM clientes 
            WHERE id_cliente = :id_cliente
        ", $parametros);
        
        return true;
    }
    

    // ============================================================================
    //                        PAGINA PARA VER OS ENCOMENDAS
   // =============================================================================

    public function lista_encomendas($filtro, $id_cliente){
        $bd = new Database();
        $sql = "SELECT e.*, c.nome_completo FROM encomendas e LEFT JOIN clientes c ON e.id_cliente = c.id_cliente WHERE 1";
        if ($filtro != '') {
            $sql .= " AND e.estado = '$filtro'";
        }
        if(!empty($id_cliente)){
            $sql .= " AND e.id_cliente = $id_cliente";
        }
        $sql .= " ORDER BY e.id_encomenda DESC";
        return $bd->select($sql);
    }

    public function buscar_detalhes_encomenda($id_encomenda){
        // vai buscar os detalhes de uma encomenda
        $bd = new Database();

        $parametros = [
            ':id_encomenda' => $id_encomenda
        ];

        // buscar os dados da encomenda
        $dados_encomenda = $bd->select("
            SELECT clientes.nome_completo, encomendas.* 
            FROM clientes, encomendas 
            WHERE encomendas.id_encomenda = :id_encomenda
            AND clientes.id_cliente = encomendas.id_cliente
        ", $parametros);

        // ✅ NOVA QUERY: lista de produtos com informações de promoção
        $lista_produtos = $bd->select("
            SELECT 
                ep.*,
                p.id_produto,
                p.preco as preco_original_produto,
                pr.id_promocao,
                pr.desconto_percentual,
                pr.data_inicio as promocao_data_inicio,
                pr.data_fim as promocao_data_fim,
                CASE 
                    WHEN pr.id_promocao IS NOT NULL 
                    AND pr.ativo = 1 
                    AND :data_encomenda BETWEEN pr.data_inicio AND pr.data_fim 
                    THEN 1 
                    ELSE 0 
                END as tem_promocao,
                CASE 
                    WHEN pr.id_promocao IS NOT NULL 
                    AND pr.ativo = 1 
                    AND :data_encomenda BETWEEN pr.data_inicio AND pr.data_fim 
                    THEN p.preco
                    ELSE NULL
                END as preco_sem_promocao,
                CASE 
                    WHEN pr.id_promocao IS NOT NULL 
                    AND pr.ativo = 1 
                    AND :data_encomenda BETWEEN pr.data_inicio AND pr.data_fim 
                    THEN (p.preco * pr.desconto_percentual / 100)
                    ELSE 0
                END as valor_desconto
            FROM encomenda_produto ep
            LEFT JOIN produtos p ON ep.designacao_produto = p.nome_produto
            LEFT JOIN promocoes pr ON p.id_produto = pr.id_produto
            WHERE ep.id_encomenda = :id_encomenda
            ORDER BY ep.id_encomenda
        ", array_merge($parametros, [':data_encomenda' => $dados_encomenda[0]->data_encomenda]));
        
        return [
            'encomenda' => $dados_encomenda[0],
            'lista_produtos' => $lista_produtos
        ];
    }

    public function atualizar_status_encomenda($id_encomenda, $estado){
      // atualizar o estado da encomenda
      $bd = new Database();

      $parametros = [
          ':id_encomenda' => $id_encomenda,
          ':estado' => $estado
      ];

      $bd->update("
          UPDATE encomendas
          SET
              estado = :estado,
              atualizado_em = NOW()
          WHERE id_encomenda = :id_encomenda
      ", $parametros);
    }

    public function apagar_encomendas($id_encomenda){
        // Instancia o objeto de banco de dados
        $bd = new Database();
        
        // Verificar se a encomenda existe
        $parametros = [
            ':id_encomenda' => $id_encomenda
        ];
        
        $resultado = $bd->select("
            SELECT id_encomenda, estado FROM encomendas 
            WHERE id_encomenda = :id_encomenda
        ", $parametros);
        
        if(count($resultado) == 0){
            return false; // Encomenda não existe
        }
        
        // Verificar se a encomenda pode ser apagada (apenas encomendas canceladas)
        if($resultado[0]->estado != 'CANCELADA'){
            return false; // Só pode apagar encomendas canceladas
        }
        
        try {
            // Transação para garantir a integridade do processo
            $bd->beginTransaction();
            
            // Primeiro, remover os produtos da encomenda
            $bd->delete("
                DELETE FROM encomenda_produto 
                WHERE id_encomenda = :id_encomenda
            ", $parametros);
            
            // Depois, remover a encomenda
            $bd->delete("
                DELETE FROM encomendas 
                WHERE id_encomenda = :id_encomenda
            ", $parametros);
            
            // Confirmar transação
            $bd->commit();
            
            return true;
        } catch (\Exception $e) {
            // Em caso de erro, desfazer alterações
            $bd->rollback();
            return false;
        }
    }


    // ============================================================================
    //                         PAGINA PARA VER OS FAVORITOS
    // ============================================================================

    public function lista_favoritos(){
        // vai buscar todos os favoritos com dados do cliente e produto
        $bd = new Database();
        $resultados = $bd->select("
            SELECT 
                f.id_favorito,
                f.id_cliente,
                f.id_produto,
                f.criado_em,
                c.nome_completo,
                c.email,
                c.telefone,
                c.activo as cliente_ativo,
                p.nome_produto,
                p.categoria,
                p.preco,
                p.imagem,
                p.stock,
                p.visivel as produto_visivel
            FROM favoritos f
            INNER JOIN clientes c ON f.id_cliente = c.id_cliente
            INNER JOIN produtos p ON f.id_produto = p.id_produto
            WHERE c.apagado_em IS NULL
            ORDER BY f.criado_em DESC
        ");
        return $resultados;
    }

    public function buscar_favorito($id_favorito){
        $parametros = [
            ':id_favorito' => $id_favorito
        ];

        $bd = new Database();
        $resultados = $bd->select("
            SELECT 
                f.*,
                c.nome_completo,
                c.email,
                c.telefone,
                c.morada,
                c.cidade,
                c.activo as cliente_ativo,
                p.nome_produto,
                p.descricao,
                p.categoria,
                p.preco,
                p.imagem,
                p.stock,
                p.visivel as produto_visivel
            FROM favoritos f
            INNER JOIN clientes c ON f.id_cliente = c.id_cliente
            INNER JOIN produtos p ON f.id_produto = p.id_produto
            WHERE f.id_favorito = :id_favorito
        ", $parametros);
        
        return !empty($resultados) ? $resultados[0] : false;
    }

    public function buscar_favoritos_por_cliente($id_cliente){
        // buscar todos os favoritos de um cliente específico
        $parametros = [
            ':id_cliente' => $id_cliente
        ];
        
        $bd = new Database();
        return $bd->select("
            SELECT 
                f.id_favorito,
                f.criado_em,
                p.id_produto,
                p.nome_produto,
                p.categoria,
                p.preco,
                p.imagem,
                p.stock,
                p.visivel
            FROM favoritos f
            INNER JOIN produtos p ON f.id_produto = p.id_produto
            WHERE f.id_cliente = :id_cliente
            ORDER BY f.criado_em DESC
        ", $parametros);
    }

    public function buscar_favoritos_por_produto($id_produto){
        // buscar todos os clientes que favoritaram um produto específico
        $parametros = [
            ':id_produto' => $id_produto
        ];
        
        $bd = new Database();
        return $bd->select("
            SELECT 
                f.id_favorito,
                f.criado_em,
                c.id_cliente,
                c.nome_completo,
                c.email,
                c.telefone,
                c.activo
            FROM favoritos f
            INNER JOIN clientes c ON f.id_cliente = c.id_cliente
            WHERE f.id_produto = :id_produto
            AND c.apagado_em IS NULL
            ORDER BY f.criado_em DESC
        ", $parametros);
    }

    public function total_favoritos(){
        // vai buscar a quantidade total de favoritos
        $bd = new Database();
        $resultados = $bd->select("
            SELECT COUNT(*) total FROM favoritos
        ");
        return $resultados[0]->total;
    }

    public function total_favoritos_por_cliente($id_cliente){
        $parametros = [
            ':id_cliente' => $id_cliente
        ];
        
        $bd = new Database();
        $resultados = $bd->select("
            SELECT COUNT(*) total 
            FROM favoritos 
            WHERE id_cliente = :id_cliente
        ", $parametros);
        
        return $resultados[0]->total;
    }

    public function total_favoritos_por_produto($id_produto){
        $parametros = [
            ':id_produto' => $id_produto
        ];
        
        $bd = new Database();
        $resultados = $bd->select("
            SELECT COUNT(*) total 
            FROM favoritos 
            WHERE id_produto = :id_produto
        ", $parametros);
        
        return $resultados[0]->total;
    }

    public function produtos_mais_favoritados($limite = 5){
        // retorna os produtos mais favoritados
        // Converter para inteiro para prevenir SQL injection
        $limite = (int)$limite;
        
        $bd = new Database();
        return $bd->select("
            SELECT 
                p.id_produto,
                p.nome_produto,
                p.categoria,
                p.preco,
                p.imagem,
                COUNT(f.id_favorito) as total_favoritos
            FROM produtos p
            INNER JOIN favoritos f ON p.id_produto = f.id_produto
            GROUP BY p.id_produto, p.nome_produto, p.categoria, p.preco, p.imagem
            ORDER BY total_favoritos DESC
            LIMIT {$limite}
        ");
    }

    public function apagar_favorito($id_favorito){
        $bd = new Database();
        
        // Verificar se o favorito existe
        $parametros = [
            ':id_favorito' => $id_favorito
        ];
        
        $resultado = $bd->select("
            SELECT * FROM favoritos 
            WHERE id_favorito = :id_favorito
        ", $parametros);
        
        if(count($resultado) == 0){
            return false;
        }
        
        // Apagar o favorito da base de dados
        $bd->delete("
            DELETE FROM favoritos 
            WHERE id_favorito = :id_favorito
        ", $parametros);
        
        return true;
    }
 
    
    // ============================================================================
    //             PAGINA PARA VER ESTATÍSTICAS E RELATÓRIOS DE ENCOMENDAS
    // ============================================================================

    public function estatisticas_encomendas_por_periodo($ano = null, $mes = null){
        $bd = new Database();
        
        // Se não for especificado ano, usa o ano atual
        if($ano === null) {
            $ano = date('Y');
        }
        
        $parametros = [':ano' => $ano];
        $where_mes = '';
        
        // Se o mês for especificado, adiciona ao filtro
        if($mes !== null) {
            $where_mes = 'AND MONTH(e.data_encomenda) = :mes';
            $parametros[':mes'] = $mes;
        }
        
        $resultados = $bd->select("
            SELECT 
                DATE(e.data_encomenda) as data,
                COUNT(e.id_encomenda) as total_encomendas,
                SUM(ep.quantidade * ep.preco_unidade) as valor_total,
                e.estado
            FROM encomendas e
            JOIN encomenda_produto ep ON e.id_encomenda = ep.id_encomenda
            WHERE YEAR(e.data_encomenda) = :ano
            $where_mes
            GROUP BY DATE(e.data_encomenda), e.estado
            ORDER BY data DESC
        ", $parametros);
        
        return $resultados;
    }

    public function estatisticas_por_mes($ano = null){
        $bd = new Database();
        
        if($ano === null) {
            $ano = date('Y');
        }
        
        $parametros = [':ano' => $ano];
        
        $resultados = $bd->select("
            SELECT 
                MONTH(e.data_encomenda) as mes,
                MONTHNAME(e.data_encomenda) as nome_mes,
                COUNT(e.id_encomenda) as total_encomendas,
                SUM(ep.quantidade * ep.preco_unidade) as valor_total,
                COUNT(DISTINCT e.id_cliente) as clientes_unicos,
                AVG(ep.quantidade * ep.preco_unidade) as valor_medio
            FROM encomendas e
            JOIN encomenda_produto ep ON e.id_encomenda = ep.id_encomenda
            WHERE YEAR(e.data_encomenda) = :ano
            GROUP BY MONTH(e.data_encomenda), MONTHNAME(e.data_encomenda)
            ORDER BY mes ASC
        ", $parametros);
        
        return $resultados;
    }

    public function estatisticas_por_ano(){
        $bd = new Database();
        
        $resultados = $bd->select("
            SELECT 
                YEAR(e.data_encomenda) as ano,
                COUNT(e.id_encomenda) as total_encomendas,
                SUM(ep.quantidade * ep.preco_unidade) as valor_total,
                COUNT(DISTINCT e.id_cliente) as clientes_unicos,
                AVG(ep.quantidade * ep.preco_unidade) as valor_medio
            FROM encomendas e
            JOIN encomenda_produto ep ON e.id_encomenda = ep.id_encomenda
            GROUP BY YEAR(e.data_encomenda)
            ORDER BY ano DESC
        ");
        
        return $resultados;
    }

    public function estatisticas_produtos_mais_vendidos($ano = null, $mes = null, $limite = 10){
        $bd = new Database();
        
        $parametros = [];
        $where = '';
        
        if($ano !== null) {
            $where .= 'WHERE YEAR(e.data_encomenda) = :ano ';
            $parametros[':ano'] = $ano;
        }
        
        if($mes !== null) {
            $where .= ($where ? 'AND ' : 'WHERE ') . 'MONTH(e.data_encomenda) = :mes ';
            $parametros[':mes'] = $mes;
        }
        
        // Garantir que o limite é um inteiro
        $limite = (int)$limite;
        
        $resultados = $bd->select("
            SELECT 
                p.id_produto,
                p.nome_produto,
                p.categoria,
                p.imagem,
                SUM(ep.quantidade) as total_vendido,
                SUM(ep.quantidade * ep.preco_unidade) as receita_total,
                COUNT(DISTINCT e.id_encomenda) as numero_encomendas
                FROM encomenda_produto ep
            JOIN produtos p ON p.nome_produto = ep.designacao_produto
            JOIN encomendas e ON ep.id_encomenda = e.id_encomenda
            $where
            GROUP BY p.id_produto, p.nome_produto, p.categoria, p.imagem
            ORDER BY total_vendido DESC
            LIMIT $limite
        ", $parametros);
        
        return $resultados;
    }

    public function estatisticas_por_estado($ano = null, $mes = null){
        $bd = new Database();
        
        $parametros = [];
        $where = '';
        
        if($ano !== null) {
            $where .= 'WHERE YEAR(e.data_encomenda) = :ano ';
            $parametros[':ano'] = $ano;
        }
        
        if($mes !== null) {
            $where .= ($where ? 'AND ' : 'WHERE ') . 'MONTH(e.data_encomenda) = :mes ';
            $parametros[':mes'] = $mes;
        }
        
        $resultados = $bd->select("
            SELECT 
                e.estado,
                COUNT(e.id_encomenda) as total,
                SUM(ep.quantidade * ep.preco_unidade) as valor_total
            FROM encomendas e
            JOIN encomenda_produto ep ON e.id_encomenda = ep.id_encomenda
            $where
            GROUP BY e.estado
            ORDER BY total DESC
        ", $parametros);

        
        
        return $resultados;
    }

    public function estatisticas_clientes_top($ano = null, $mes = null, $limite = 10){
        $bd = new Database();
        
        $parametros = [];
        $where = '';
        
        if($ano !== null) {
            $where .= 'WHERE YEAR(e.data_encomenda) = :ano ';
            $parametros[':ano'] = $ano;
        }
        
        if($mes !== null) {
            $where .= ($where ? 'AND ' : 'WHERE ') . 'MONTH(e.data_encomenda) = :mes ';
            $parametros[':mes'] = $mes;
        }
        
        $limite = (int)$limite;
        
        $resultados = $bd->select("
            SELECT 
                c.id_cliente,
                c.nome_completo,
                c.email,
                COUNT(e.id_encomenda) as total_encomendas,
                SUM(ep.quantidade * ep.preco_unidade) as valor_total
            FROM clientes c
            JOIN encomendas e ON c.id_cliente = e.id_cliente
            JOIN encomenda_produto ep ON e.id_encomenda = ep.id_encomenda
            $where
            GROUP BY c.id_cliente, c.nome_completo, c.email
            ORDER BY valor_total DESC
            LIMIT $limite
        ", $parametros);
        
        return $resultados;
    }

    public function anos_disponiveis(){
        $bd = new Database();
        
        $resultados = $bd->select("
            SELECT DISTINCT YEAR(data_encomenda) as ano
            FROM encomendas
            ORDER BY ano DESC
        ");
        
        return $resultados;
    }



    // ============================================================================
    //                     PAGINA PARA VER ESTATÍSTICAS DE PROMOÇÕES
    // ============================================================================

    public function estatisticas_promocoes_periodo($ano = null, $mes = null){
        $bd = new Database();
        
        $parametros = [];
        $where_promocoes = 'WHERE pr.ativo = 1 ';
        
        if($ano !== null) {
            $where_promocoes .= 'AND (YEAR(pr.data_inicio) = :ano OR YEAR(pr.data_fim) = :ano) ';
            $parametros[':ano'] = $ano;
        }
        
        if($mes !== null) {
            $where_promocoes .= 'AND (MONTH(pr.data_inicio) = :mes OR MONTH(pr.data_fim) = :mes) ';
            $parametros[':mes'] = $mes;
        }
        
        return $bd->select("
            SELECT 
                pr.*,
                p.id_produto,
                p.nome_produto,
                p.categoria,
                p.preco,
                p.preco - (p.preco * pr.desconto_percentual / 100) as preco_promocional,
                (p.preco * pr.desconto_percentual / 100) as valor_desconto,
                DATEDIFF(pr.data_fim, pr.data_inicio) + 1 as dias_duracao,
                CASE 
                    WHEN CURDATE() < pr.data_inicio THEN 'Agendada'
                    WHEN CURDATE() BETWEEN pr.data_inicio AND pr.data_fim THEN 'Ativa'
                    WHEN CURDATE() > pr.data_fim THEN 'Expirada'
                END as status_promocao,
                0 as produtos_vendidos,
                0.00 as receita_durante_promocao
            FROM promocoes pr
            INNER JOIN produtos p ON pr.id_produto = p.id_produto
            $where_promocoes
            ORDER BY pr.data_inicio DESC
        ", $parametros);
    }

    public function resumo_promocoes_ativas(){
        $bd = new Database();
        
        $resultado = $bd->select("
            SELECT 
                COUNT(*) as total_promocoes,
                AVG(desconto_percentual) as desconto_medio,
                SUM(
                    (SELECT preco FROM produtos WHERE id_produto = promocoes.id_produto) * 
                    desconto_percentual / 100
                ) as economia_total_potencial,
                COUNT(CASE WHEN CURDATE() BETWEEN data_inicio AND data_fim THEN 1 END) as promocoes_ativas_agora
            FROM promocoes
            WHERE ativo = 1
        ");
        
        return $resultado[0];
    }

    public function promocoes_por_categoria(){
        $bd = new Database();
        
        return $bd->select("
            SELECT 
                p.categoria,
                COUNT(pr.id_promocao) as total_promocoes,
                AVG(pr.desconto_percentual) as desconto_medio,
                SUM(p.preco * pr.desconto_percentual / 100) as economia_total
            FROM promocoes pr
            INNER JOIN produtos p ON pr.id_produto = p.id_produto
            WHERE pr.ativo = 1
            GROUP BY p.categoria
            ORDER BY total_promocoes DESC
        ");
    }

    public function produtos_mais_promovidos($limite = 10){
        $bd = new Database();
        $limite = (int)$limite;
        
        return $bd->select("
            SELECT 
                p.id_produto,
                p.nome_produto,
                p.categoria,
                p.imagem,
                p.preco,
                COUNT(pr.id_promocao) as vezes_promovido,
                AVG(pr.desconto_percentual) as desconto_medio,
                MAX(pr.desconto_percentual) as maior_desconto,
                SUM(DATEDIFF(pr.data_fim, pr.data_inicio) + 1) as total_dias_em_promocao
            FROM produtos p
            INNER JOIN promocoes pr ON p.id_produto = pr.id_produto
            WHERE pr.ativo = 1
            GROUP BY p.id_produto, p.nome_produto, p.categoria, p.imagem, p.preco
            ORDER BY vezes_promovido DESC, desconto_medio DESC
            LIMIT $limite
        ");
    }

    public function efetividade_promocoes($ano = null, $mes = null){
        $bd = new Database();
        
        $parametros = [];
        $where_promocoes = 'WHERE pr.ativo = 1 ';
        
        if($ano !== null) {
            $where_promocoes .= 'AND (YEAR(pr.data_inicio) = :ano OR YEAR(pr.data_fim) = :ano) ';
            $parametros[':ano'] = $ano;
        }
        
        if($mes !== null) {
            $where_promocoes .= 'AND (MONTH(pr.data_inicio) = :mes OR MONTH(pr.data_fim) = :mes) ';
            $parametros[':mes'] = $mes;
        }
        
        return $bd->select("
            SELECT 
                pr.id_promocao,
                p.nome_produto,
                p.categoria,
                pr.desconto_percentual,
                pr.data_inicio,
                pr.data_fim,
                p.preco as preco_original,
                p.preco - (p.preco * pr.desconto_percentual / 100) as preco_promocional,
                0 as vendidos_durante_promocao,
                0.00 as receita_gerada,
                0.00 as perda_desconto
            FROM promocoes pr
            INNER JOIN produtos p ON pr.id_produto = p.id_produto
            $where_promocoes
            ORDER BY pr.data_inicio DESC
        ", $parametros);
    }

    public function calendario_promocoes($ano = null){
        $bd = new Database();
        
        if($ano === null) {
            $ano = date('Y');
        }
        
        $parametros = [':ano' => $ano];
        
        return $bd->select("
            SELECT 
                pr.id_promocao,
                p.nome_produto,
                p.categoria,
                pr.desconto_percentual,
                pr.data_inicio,
                pr.data_fim,
                pr.ativo,
                DATEDIFF(pr.data_fim, pr.data_inicio) + 1 as duracao_dias,
                CASE 
                    WHEN CURDATE() < pr.data_inicio THEN 'Futura'
                    WHEN CURDATE() BETWEEN pr.data_inicio AND pr.data_fim THEN 'Em Andamento'
                    WHEN CURDATE() > pr.data_fim THEN 'Finalizada'
                END as status
            FROM promocoes pr
            INNER JOIN produtos p ON pr.id_produto = p.id_produto
            WHERE YEAR(pr.data_inicio) = :ano OR YEAR(pr.data_fim) = :ano
            ORDER BY pr.data_inicio ASC
        ", $parametros);
    }

    public function estatisticas_basicas_periodo($ano = null, $mes = null){
        $bd = new Database();
        
        $parametros = [];
        $where = 'WHERE pr.ativo = 1 ';
        
        if($ano !== null) {
            $where .= 'AND (YEAR(pr.data_inicio) = :ano OR YEAR(pr.data_fim) = :ano) ';
            $parametros[':ano'] = $ano;
        }
        
        if($mes !== null) {
            $where .= 'AND (MONTH(pr.data_inicio) = :mes OR MONTH(pr.data_fim) = :mes) ';
            $parametros[':mes'] = $mes;
        }
        
        $resultado = $bd->select("
            SELECT 
                COUNT(pr.id_promocao) as total_promocoes_periodo,
                AVG(pr.desconto_percentual) as desconto_medio_periodo,
                SUM(p.preco * pr.desconto_percentual / 100) as economia_potencial_periodo,
                COUNT(CASE WHEN CURDATE() BETWEEN pr.data_inicio AND pr.data_fim THEN 1 END) as promocoes_ativas_agora_periodo
            FROM promocoes pr
            INNER JOIN produtos p ON pr.id_produto = p.id_produto
            $where
        ", $parametros);
        
        return !empty($resultado) ? $resultado[0] : null;
    }

    private function tabelaPromocoesClientesExiste() {
        $bd = new Database();
        try {
            $resultado = $bd->select("SHOW TABLES LIKE 'promocoes_clientes'");
            return !empty($resultado);
        } catch (\Exception $e) {
            return false;
        }
    }
    

    // ============================================================================
    //                    MÉTODOS PARA PÁGINA DE GRÁFICOS
    // ============================================================================

    public function dados_dashboard_graficos(){
        $bd = new Database();
        
        // 1. Estatísticas gerais
        $stats_gerais = $bd->select("
            SELECT 
                (SELECT COUNT(*) FROM clientes WHERE apagado_em IS NULL) as total_clientes,
                (SELECT COUNT(*) FROM clientes WHERE apagado_em IS NULL AND activo = 1) as clientes_ativos,
                (SELECT COUNT(*) FROM produtos) as total_produtos,
                (SELECT COUNT(*) FROM produtos WHERE stock > 0) as produtos_com_stock,
                (SELECT COUNT(*) FROM encomendas) as total_encomendas,
                (SELECT COUNT(*) FROM favoritos) as total_favoritos,
                (SELECT COUNT(*) FROM admins WHERE apagado_em IS NULL) as total_admins
        ")[0];
        
        return $stats_gerais;
    }

    public function grafico_encomendas_por_estado(){
        $bd = new Database();
        
        $resultados = $bd->select("
            SELECT 
                estado,
                COUNT(*) as total,
                SUM(
                    (SELECT SUM(quantidade * preco_unidade) 
                    FROM encomenda_produto 
                    WHERE encomenda_produto.id_encomenda = encomendas.id_encomenda)
                ) as valor_total
            FROM encomendas
            GROUP BY estado
            ORDER BY total DESC
        ");
        
        return $resultados;
    }

    public function grafico_vendas_ultimos_meses($meses = 6){
        $bd = new Database();
        
        $resultados = $bd->select("
            SELECT 
                DATE_FORMAT(e.data_encomenda, '%Y-%m') as mes,
                DATE_FORMAT(e.data_encomenda, '%M %Y') as mes_nome,
                COUNT(DISTINCT e.id_encomenda) as total_encomendas,
                SUM(ep.quantidade * ep.preco_unidade) as valor_total,
                COUNT(DISTINCT e.id_cliente) as clientes_unicos
            FROM encomendas e
            JOIN encomenda_produto ep ON e.id_encomenda = ep.id_encomenda
            WHERE e.data_encomenda >= DATE_SUB(CURDATE(), INTERVAL $meses MONTH)
            GROUP BY DATE_FORMAT(e.data_encomenda, '%Y-%m'), 
                    DATE_FORMAT(e.data_encomenda, '%M %Y')
            ORDER BY mes ASC
        ");
        
        return $resultados;
    }

    public function grafico_produtos_por_categoria(){
        $bd = new Database();
        
        $resultados = $bd->select("
            SELECT 
                categoria,
                COUNT(*) as total_produtos,
                SUM(stock) as stock_total,
                AVG(preco) as preco_medio
            FROM produtos
            GROUP BY categoria
            ORDER BY total_produtos DESC
        ");
        
        return $resultados;
    }

    public function grafico_top_produtos_vendidos($limite = 10){
        $bd = new Database();
        
        $resultados = $bd->select("
            SELECT 
                p.nome_produto,
                p.categoria,
                p.preco,
                p.stock,
                SUM(ep.quantidade) as quantidade_vendida,
                SUM(ep.quantidade * ep.preco_unidade) as receita_total,
                COUNT(DISTINCT ep.id_encomenda) as numero_encomendas
            FROM produtos p
            JOIN encomenda_produto ep ON p.nome_produto = ep.designacao_produto
            GROUP BY p.id_produto, p.nome_produto, p.categoria, p.preco, p.stock
            ORDER BY quantidade_vendida DESC
            LIMIT $limite
        ");
        
        return $resultados;
    }

    public function grafico_clientes_ativos_vs_inativos(){
        $bd = new Database();
        
        $resultados = $bd->select("
            SELECT 
                CASE 
                    WHEN activo = 1 THEN 'Ativos'
                    ELSE 'Inativos'
                END as status,
                COUNT(*) as total
            FROM clientes
            WHERE apagado_em IS NULL
            GROUP BY activo
        ");
        
        return $resultados;
    }

    public function grafico_evolucao_clientes($meses = 12){
        $bd = new Database();
        
        $resultados = $bd->select("
            SELECT 
                DATE_FORMAT(criado_em, '%Y-%m') as mes,
                DATE_FORMAT(criado_em, '%M %Y') as mes_nome,
                COUNT(*) as novos_clientes
            FROM clientes
            WHERE criado_em >= DATE_SUB(CURDATE(), INTERVAL $meses MONTH)
            GROUP BY DATE_FORMAT(criado_em, '%Y-%m'), DATE_FORMAT(criado_em, '%M %Y')
            ORDER BY mes ASC
        ");
        
        return $resultados;
    }

    public function grafico_favoritos_por_categoria(){
        $bd = new Database();
        
        $resultados = $bd->select("
            SELECT 
                p.categoria,
                COUNT(f.id_favorito) as total_favoritos
            FROM favoritos f
            JOIN produtos p ON f.id_produto = p.id_produto
            GROUP BY p.categoria
            ORDER BY total_favoritos DESC
        ");
        
        return $resultados;
    }

    public function grafico_performance_mensal_atual(){
        $bd = new Database();
        
        $ano_atual = date('Y');
        $mes_atual = date('m');
        
        $resultados = $bd->select("
            SELECT 
                DAY(e.data_encomenda) as dia,
                COUNT(e.id_encomenda) as total_encomendas,
                SUM(ep.quantidade * ep.preco_unidade) as valor_total
            FROM encomendas e
            JOIN encomenda_produto ep ON e.id_encomenda = ep.id_encomenda
            WHERE YEAR(e.data_encomenda) = $ano_atual
            AND MONTH(e.data_encomenda) = $mes_atual
            GROUP BY DAY(e.data_encomenda)
            ORDER BY dia ASC
        ");
        
        return $resultados;
    }

    public function grafico_stock_produtos(){
        $bd = new Database();
        
        $resultados = $bd->select("
            SELECT 
                CASE 
                    WHEN stock = 0 THEN 'Sem Stock'
                    WHEN stock > 0 AND stock <= 10 THEN 'Stock Baixo (1-10)'
                    WHEN stock > 10 AND stock <= 50 THEN 'Stock Médio (11-50)'
                    ELSE 'Stock Alto (50+)'
                END as nivel_stock,
                COUNT(*) as total_produtos
            FROM produtos
            GROUP BY 
                CASE 
                    WHEN stock = 0 THEN 'Sem Stock'
                    WHEN stock > 0 AND stock <= 10 THEN 'Stock Baixo (1-10)'
                    WHEN stock > 10 AND stock <= 50 THEN 'Stock Médio (11-50)'
                    ELSE 'Stock Alto (50+)'
                END
            ORDER BY 
                CASE 
                    WHEN stock = 0 THEN 1
                    WHEN stock > 0 AND stock <= 10 THEN 2
                    WHEN stock > 10 AND stock <= 50 THEN 3
                    ELSE 4
                END
        ");
        
        return $resultados;
    }

    public function grafico_comparacao_anual(){
        $bd = new Database();
        
        $ano_atual = date('Y');
        $ano_anterior = $ano_atual - 1;
        
        $resultados = $bd->select("
            SELECT 
                MONTH(e.data_encomenda) as mes,
                YEAR(e.data_encomenda) as ano,
                COUNT(e.id_encomenda) as total_encomendas,
                SUM(ep.quantidade * ep.preco_unidade) as valor_total
            FROM encomendas e
            JOIN encomenda_produto ep ON e.id_encomenda = ep.id_encomenda
            WHERE YEAR(e.data_encomenda) IN ($ano_atual, $ano_anterior)
            GROUP BY YEAR(e.data_encomenda), MONTH(e.data_encomenda)
            ORDER BY ano DESC, mes ASC
        ");
        
        return $resultados;
    }
 
    public function grafico_promocoes_ativas_periodo(){
        // Retorna promoções ativas e suas estatísticas para gráfico
        $bd = new Database();
        
        $resultados = $bd->select("
            SELECT 
                p.categoria,
                COUNT(pr.id_promocao) as total_promocoes,
                AVG(pr.desconto_percentual) as desconto_medio,
                SUM(CASE WHEN CURDATE() BETWEEN pr.data_inicio AND pr.data_fim THEN 1 ELSE 0 END) as promocoes_ativas
            FROM promocoes pr
            INNER JOIN produtos p ON pr.id_produto = p.id_produto
            WHERE pr.ativo = 1
            GROUP BY p.categoria
            ORDER BY total_promocoes DESC
        ");
        
        return $resultados;
    }

    public function grafico_promocoes_timeline(){
        // Retorna a linha do tempo das promoções para visualização
        $bd = new Database();
        
        $resultados = $bd->select("
            SELECT 
                DATE_FORMAT(pr.data_inicio, '%Y-%m') as mes,
                COUNT(pr.id_promocao) as total_promocoes,
                AVG(pr.desconto_percentual) as desconto_medio,
                SUM(CASE 
                    WHEN CURDATE() BETWEEN pr.data_inicio AND pr.data_fim THEN 1 
                    ELSE 0 
                END) as ativas
            FROM promocoes pr
            WHERE pr.data_inicio >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
            AND pr.ativo = 1
            GROUP BY DATE_FORMAT(pr.data_inicio, '%Y-%m')
            ORDER BY mes ASC
        ");
        
        return $resultados;
    }

    public function estatisticas_promocoes_dashboard(){
        // Estatísticas gerais de promoções para o dashboard
        $bd = new Database();
        
        $resultado = $bd->select("
            SELECT 
                COUNT(CASE WHEN CURDATE() BETWEEN data_inicio AND data_fim THEN 1 END) as promocoes_ativas,
                COUNT(CASE WHEN CURDATE() < data_inicio THEN 1 END) as promocoes_agendadas,
                COUNT(CASE WHEN CURDATE() > data_fim THEN 1 END) as promocoes_expiradas,
                AVG(desconto_percentual) as desconto_medio_geral,
                COUNT(*) as total_promocoes
            FROM promocoes
            WHERE ativo = 1
        ");
        
        return $resultado[0];
    }

    public function grafico_compras_promocionais_mes($ano = null) {
        $bd = new Database();
        
        if ($ano === null) {
            $ano = date('Y');
        }
        
        // Retornar array vazio se tabela promocoes_clientes não existir
        try {
            $check = $bd->select("SHOW TABLES LIKE 'promocoes_clientes'");
            if(empty($check)) {
                return [];
            }
            
            $parametros = [':ano' => $ano];
            
            return $bd->select("
                SELECT 
                    MONTH(data_compra) as mes,
                    MONTHNAME(data_compra) as nome_mes,
                    COUNT(id_promocao_cliente) as total_compras,
                    SUM(quantidade) as total_produtos,
                    SUM(valor_economizado) as economia_total,
                    SUM(preco_com_desconto * quantidade) as receita
                FROM promocoes_clientes
                WHERE YEAR(data_compra) = :ano
                GROUP BY MONTH(data_compra), MONTHNAME(data_compra)
                ORDER BY mes ASC
            ", $parametros);
            
        } catch (\Exception $e) {
            return [];
        }
    }


    // ============================================================================
    //                    TOTALIZAR AS ENCOMENDAS E VER ESTADOS
   // =============================================================================

    public function total_encomendas_pendentes(){

        // vai buscar a quantidade de encomendas pendentes
        $bd = new Database();
        $resultados = $bd->select("
            SELECT COUNT(*) total FROM encomendas
            WHERE estado = 'PENDENTE'
        ");
        return $resultados[0]->total;
    }

    public function total_encomendas_em_processamento(){

        // vai buscar a quantidade de encomendas em processamento
        $bd = new Database();
        $resultados = $bd->select("
            SELECT COUNT(*) total FROM encomendas
            WHERE estado = 'Em PROCESSAMENTO'
        ");
        return $resultados[0]->total;
    }

    public function total_encomendas_enviadas(){

        // vai buscar a quantidade de encomendas em processamento
        $bd = new Database();
        $resultados = $bd->select("
            SELECT COUNT(*) total FROM encomendas
            WHERE estado = 'ENVIADA'
        ");
        return $resultados[0]->total;
    }

    public function total_encomendas_canceladas(){

        // vai buscar a quantidade de encomendas canceladaas
        $bd = new Database();
        $resultados = $bd->select("
            SELECT COUNT(*) total FROM encomendas
            WHERE estado = 'CANCELADA'
        ");
        return $resultados[0]->total;
    }

    public function total_encomendas_concluidas(){

        // vai buscar a quantidade de encomendas canceladaas
        $bd = new Database();
        $resultados = $bd->select("
            SELECT COUNT(*) total FROM encomendas
            WHERE estado = 'CONCLUIDA'
        ");
        return $resultados[0]->total;
    }


    // ============================================================================
    //                    FUNÇÕES PARA TOTALIZAR ITENS DO SISTEMA
   // =============================================================================

    public function total_de_clientes(){

        // vai buscar a quantidade de encomendas em processamento
        $bd = new Database();
        $resultados = $bd->select("
            SELECT COUNT(*) total FROM clientes 
        ");
        return $resultados[0]->total;
    }

    public function total_de_produtos(){

        // vai buscar a quantidade de encomendas em processamento
        $bd = new Database();
        $resultados = $bd->select("
            SELECT COUNT(*) total FROM produtos 
        ");
        return $resultados[0]->total;
    }

    public function total_de_admins(){

        // vai buscar a quantidade de encomendas em processamento
        $bd = new Database();
        $resultados = $bd->select("
            SELECT COUNT(*) total FROM admins 
        ");
        return $resultados[0]->total;
    }

    public function total_de_produtos_sem_estoque(){
        // vai buscar a quantidade de produtos sem estoque
        $bd = new Database();
        $resultados = $bd->select("
            SELECT COUNT(*) total FROM produtos 
            WHERE stock = 0
        ");
        return $resultados[0]->total;
    }

    public function total_de_produtos_com_estoque_baixo(){
        // vai buscar a quantidade de produtos com estoque baixo
        $bd = new Database();
        $resultados = $bd->select("
            SELECT COUNT(*) total FROM produtos 
            WHERE stock > 0 AND stock <= 10
        ");
        return $resultados[0]->total;
    }

    public function total_valor_encomendas_concluidas(){
        // calcular o valor total de todas as encomendas concluídas
        $bd = new Database();
        $resultados = $bd->select("
            SELECT SUM(ep.quantidade * ep.preco_unidade) as total 
            FROM encomendas e
            JOIN encomenda_produto ep ON e.id_encomenda = ep.id_encomenda
            WHERE e.estado = 'CONCLUIDA'
        ");
        return $resultados[0]->total ?? 0; // Retorna 0 se não houver encomendas concluídas
    }

    public function total_valor_encomendas_por_status($status){
        // calcular o valor total de todas as encomendas por status
        $parametros = [
            ':status' => $status
        ];
        
        $bd = new Database();
        $resultados = $bd->select("
            SELECT SUM(ep.quantidade * ep.preco_unidade) as total 
            FROM encomendas e
            JOIN encomenda_produto ep ON e.id_encomenda = ep.id_encomenda
            WHERE e.estado = :status
        ", $parametros);
        return $resultados[0]->total ?? 0;
    }

    public function total_valor_encomendas_periodo($data_inicio, $data_fim){
        // calcular o valor total de todas as encomendas em um período específico
        $parametros = [
            ':data_inicio' => $data_inicio,
            ':data_fim' => $data_fim
        ];
        
        $bd = new Database();
        $resultados = $bd->select("
            SELECT SUM(ep.quantidade * ep.preco_unidade) as total 
            FROM encomendas e
            JOIN encomenda_produto ep ON e.id_encomenda = ep.id_encomenda
            WHERE e.data_encomenda BETWEEN :data_inicio AND :data_fim
        ", $parametros);
        return $resultados[0]->total ?? 0;
    } 

}