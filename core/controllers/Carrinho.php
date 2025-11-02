<?php

namespace core\controllers;

use core\classes\Database;
use core\classes\EnviarEmail;
use core\classes\Store;
use core\models\Clientes;
use core\models\Encomendas;
use core\models\Produtos;

class Carrinho
{

    // ===========================================================
    public function adicionar_carrinho(){
        // vai buscar o id_produto à query string
        if (!isset($_GET['id_produto'])) {
            echo isset($_SESSION['carrinho']) ? $this->contar_produtos_carrinho() : '0';
            return;
        }

        // define o id do produto
        $id_produto = (int)$_GET['id_produto'];

        $produtos = new Produtos();
        
        // Buscar informações do produto para verificar estoque
        $produto_info = $produtos->obter_produto_por_id($id_produto);

        // Se não existe o produto no banco, retorna
        if (!$produto_info) {
            echo isset($_SESSION['carrinho']) ? $this->contar_produtos_carrinho() : '0';
            return;
        }

        // Verificar estoque disponível
        $estoque_disponivel = $produtos->obter_stock_produto($id_produto);
        
        // adiciona/gestão da variável de SESSAO do carrinho
        $carrinho = [];
        if (isset($_SESSION['carrinho'])) {
            $carrinho = $_SESSION['carrinho'];
        }
        
        // Verificar quantidade atual no carrinho
        $quantidade_atual_carrinho = isset($carrinho[$id_produto]) ? $carrinho[$id_produto] : 0;
        
        // Verificar se há estoque suficiente para adicionar mais uma unidade
        if ($estoque_disponivel <= $quantidade_atual_carrinho) {
            // Não há estoque suficiente
            echo $this->contar_produtos_carrinho();
            return;
        }
        
        // adicionar o produto ao carrinho
        if (key_exists($id_produto, $carrinho)) {
            // já existe o produto. Acrescenta mais uma unidade
            $carrinho[$id_produto]++;
        } else {
            // adicionar novo produto ao carrinho
            $carrinho[$id_produto] = 1;
        }

        // atualiza os dados do carrinho na sessão
        $_SESSION['carrinho'] = $carrinho;

        // devolve a resposta (número de produtos do carrinho)
        echo $this->contar_produtos_carrinho();
    }

    // ===========================================================
    

    // ===========================================================
    public function remover_produto_carrinho() {
        // vai buscar o id_produto na query string
        if (!isset($_GET['id_produto'])) {
            $this->carrinho();
            return;
        }

        $id_produto = (int)$_GET['id_produto'];

        // buscar o carrinho à sessão
        if (!isset($_SESSION['carrinho'])) {
            $this->carrinho();
            return;
        }

        $carrinho = $_SESSION['carrinho'];

        // remover o produto do carrinho
        unset($carrinho[$id_produto]);

        // atualizar o carrinho na sessão
        $_SESSION['carrinho'] = $carrinho;

        // apresentar novamente a página do carrinho
        $this->carrinho();
    }

    // ===========================================================
    public function limpar_carrinho(){
        // limpa o carrinho de todos os produtos
        unset($_SESSION['carrinho']);

        // refrescar a página do carrinho
        $this->carrinho();
    }

    // ===========================================================
    public function carrinho(){
        // verificar se existe carrinho
        if (!isset($_SESSION['carrinho']) || count($_SESSION['carrinho']) == 0) {
            $dados = [
                'carrinho' => null,
                'subtotal' => 0,
                'taxa_entrega' => 0,
                'total' => 0
            ];
        } else {
            $carrinho_alterado = false;
            
            // Buscar produtos com promoções
            $dados_tmp = $this->buscar_produtos_carrinho_com_promocoes($_SESSION['carrinho']);
            
            // Verificar se houve alterações
            if (count($dados_tmp) < count($_SESSION['carrinho'])) {
                $carrinho_alterado = true;
                
                // Atualizar sessão removendo produtos inexistentes
                $novos_ids = array_column($dados_tmp, 'id_produto');
                foreach ($_SESSION['carrinho'] as $id => $qtd) {
                    if (!in_array($id, $novos_ids)) {
                        unset($_SESSION['carrinho'][$id]);
                    }
                }
            }
            
            if ($carrinho_alterado) {
                $_SESSION['aviso'] = "Alguns produtos tiveram suas quantidades ajustadas devido à disponibilidade em estoque.";
            }

            // calcular o subtotal
            $subtotal = 0;
            foreach ($dados_tmp as $item) {
                $subtotal += $item['preco'];
            }

            // Calcular taxa de entrega
            $taxa_entrega = $this->calcular_taxa_entrega($dados_tmp);
            $total_da_encomenda = $subtotal + $taxa_entrega;

            // colocar o preço total na sessao
            $_SESSION['total_encomenda'] = $total_da_encomenda;
            $_SESSION['subtotal_encomenda'] = $subtotal;
            $_SESSION['taxa_entrega'] = $taxa_entrega;

            $dados = [
                'carrinho' => $dados_tmp,
                'subtotal' => $subtotal,
                'taxa_entrega' => $taxa_entrega,
                'total' => $total_da_encomenda
            ];
        }

        // apresenta a página do carrinho
        Store::Layout([
            'layouts/html_header',
            'layouts/header',
            'carrinho',
            'layouts/footer',
            'layouts/html_footer',
        ], $dados);
    }

    // ===========================================================
    private function calcular_taxa_entrega($produtos_carrinho) {
        $cidade_entrega = isset($_SESSION['endereco_entrega']['cidade']) ? $_SESSION['endereco_entrega']['cidade'] : 'Luanda';
        $zona_entrega = isset($_SESSION['endereco_entrega']['zona']) ? $_SESSION['endereco_entrega']['zona'] : 'centro';
        
        $taxas_base = [
            'Luanda' => 2000,
            'Benguela' => 2500,
            'Huambo' => 3000,
            'Lobito' => 2700,
            'Lubango' => 3200,
            'default' => 3500
        ];
        
        $taxa_base = isset($taxas_base[ucfirst($cidade_entrega)]) ? $taxas_base[ucfirst($cidade_entrega)] : $taxas_base['default'];
        
        $peso_total = 0;
        $valor_total = 0;
        
        foreach ($produtos_carrinho as $produto) {
            $peso_unitario = isset($produto['peso']) ? $produto['peso'] : 0.5;
            $peso_total += $peso_unitario * $produto['quantidade'];
            $valor_total += $produto['preco'];
        }
        
        $fator_peso = $peso_total <= 5 ? 1 : ($peso_total <= 10 ? 1.5 : ($peso_total <= 20 ? 2 : 3));
        $fator_valor = $valor_total <= 10000 ? 1 : ($valor_total <= 50000 ? 1.1 : 1.2);
        
        $fator_zona = 1;
        $zonas = [
            'centro' => 0.9,
            'periferia' => 1.2,
            'rural' => 1.5
        ];
        $fator_zona = isset($zonas[strtolower($zona_entrega)]) ? $zonas[strtolower($zona_entrega)] : 1;
        
        $taxa_entrega = $taxa_base * $fator_peso * $fator_valor * $fator_zona;
        
        return round($taxa_entrega);
    }

    private function contar_produtos_carrinho() {
        if (!isset($_SESSION['carrinho'])) {
            return 0;
        }
        
        $total_produtos = 0;
        foreach ($_SESSION['carrinho'] as $quantidade) {
            $total_produtos += $quantidade;
        }
        return $total_produtos;
    }


    // ===========================================================
    public function aumentar_quantidade(){
        // Verificar se o ID do produto foi passado
        if (!isset($_GET['id_produto'])) {
            Store::redirect('carrinho');
            return;
        }

        $id_produto = (int)$_GET['id_produto'];

        // Verificar se o carrinho existe na sessão
        if (!isset($_SESSION['carrinho']) || !isset($_SESSION['carrinho'][$id_produto])) {
            Store::redirect('carrinho');
            return;
        }

        // Verificar o estoque antes de aumentar a quantidade
        $produtos = new Produtos();
        $estoque_disponivel = $produtos->obter_stock_produto($id_produto);
        $quantidade_atual = $_SESSION['carrinho'][$id_produto];

        // Verificar se há estoque disponível para mais uma unidade
        if ($quantidade_atual >= $estoque_disponivel) {
            $_SESSION['erro'] = "Estoque insuficiente para o produto selecionado.";
            Store::redirect('carrinho');
            return;
        }

        // Aumentar a quantidade
        $_SESSION['carrinho'][$id_produto]++;

        // Redirecionar para a página do carrinho
        Store::redirect('carrinho');
    }

    // ===========================================================
    public function diminuir_quantidade(){
        // Verificar se o ID do produto foi passado
        if (!isset($_GET['id_produto'])) {
            Store::redirect('carrinho');
            return;
        }

        $id_produto = (int)$_GET['id_produto'];

        // Verificar se o carrinho existe na sessão
        if (!isset($_SESSION['carrinho']) || !isset($_SESSION['carrinho'][$id_produto])) {
            Store::redirect('carrinho');
            return;
        }

        // Diminuir a quantidade
        $_SESSION['carrinho'][$id_produto]--;

        // Se a quantidade for 0 ou menos, remover o produto do carrinho
        if ($_SESSION['carrinho'][$id_produto] <= 0) {
            unset($_SESSION['carrinho'][$id_produto]);
        }

        // Redirecionar para a página do carrinho
        Store::redirect('carrinho');
    }

    // ===========================================================

    public function finalizar_encomenda_resumo(){
        // verifica se existe cliente logado
        if(!isset($_SESSION['cliente'])){
            Store::redirect('inicio');
        }

        // verifica se pode avançar para a gravação da encomenda
        if(!isset($_SESSION['carrinho']) || count($_SESSION['carrinho']) == 0){
            Store::redirect('inicio');
            return;
        }

        $carrinho_alterado = false;
        
        // Buscar produtos com promoções
        $dados_tmp = $this->buscar_produtos_carrinho_com_promocoes($_SESSION['carrinho']);
        
        // Verificar se houve alterações no carrinho
        if (count($dados_tmp) < count($_SESSION['carrinho'])) {
            $carrinho_alterado = true;
        }
        
        if ($carrinho_alterado) {
            $_SESSION['erro'] = "Alguns produtos tiveram suas quantidades ajustadas devido à disponibilidade em estoque.";
        }
        
        // Verificar se ainda há produtos no carrinho
        if (count($dados_tmp) == 0) {
            $_SESSION['erro'] = "Não há produtos disponíveis em estoque para finalizar a compra.";
            Store::redirect('carrinho');
            return;
        }

        // calcular o subtotal
        $subtotal = 0;
        foreach ($dados_tmp as $item) {
            $subtotal += $item['preco'];
        }

        // Calcular taxa de entrega
        $taxa_entrega = $this->calcular_taxa_entrega($dados_tmp);
        $total_da_encomenda = $subtotal + $taxa_entrega;

        // Salvar valores na sessão
        $_SESSION['subtotal_encomenda'] = $subtotal;
        $_SESSION['taxa_entrega'] = $taxa_entrega;
        $_SESSION['total_encomenda'] = $total_da_encomenda;

        // preparar os dados da view
        $dados = [];
        $dados['carrinho'] = $dados_tmp;
        $dados['subtotal'] = $subtotal;
        $dados['taxa_entrega'] = $taxa_entrega;
        $dados['total'] = $total_da_encomenda;

        // buscar informações do cliente
        $cliente = new Clientes();
        $dados_cliente = $cliente->buscar_dados_cliente($_SESSION['cliente']);
        $dados['cliente'] = $dados_cliente;

        // Adicionar o horário de entrega aos dados
        if(isset($_SESSION['horario_entrega'])) {
            $dados['horario_entrega'] = $_SESSION['horario_entrega'];
        } else {
            $dados['horario_entrega'] = null;
        }

        // gerar o código da encomenda
        if(!isset($_SESSION['codigo_encomenda'])){
            $codigo_encomenda = Store::gerarCodigoEncomenda();
            $_SESSION['codigo_encomenda'] = $codigo_encomenda;
        }

        // apresenta a página do resumo
        Store::Layout([
            'layouts/html_header',
            'layouts/header',
            'encomenda_resumo',
            'layouts/footer',
            'layouts/html_footer',
        ], $dados);
    }


    // ===========================================================
    public function confirmar_encomenda(){
        // verifica se existe cliente logado
        if(!isset($_SESSION['cliente'])){
            Store::redirect('inicio');
        }

        // verifica se pode avançar para a gravação da encomenda
        if(!isset($_SESSION['carrinho']) || count($_SESSION['carrinho']) == 0){
            Store::redirect('inicio');
            return;
        }

        // Verificar se um horário de entrega foi selecionado
        if(!isset($_SESSION['horario_entrega']) || empty($_SESSION['horario_entrega'])){
            $_SESSION['erro'] = "Por favor, selecione um horário de entrega antes de confirmar a encomenda.";
            Store::redirect('finalizar_encomenda_resumo');
            return;
        }

        $produtos = new Produtos();
        
        // Preparar array de produtos para verificação de estoque
        $produtos_carrinho = [];
        foreach ($_SESSION['carrinho'] as $id_produto => $quantidade) {
            $produto_obj = new \stdClass();
            $produto_obj->id_produto = $id_produto;
            $produto_obj->quantidade = $quantidade;
            $produtos_carrinho[] = $produto_obj;
        }
        
        // Verificar se há estoque suficiente para todos os produtos
        if (!$produtos->verificar_stock_carrinho($produtos_carrinho)) {
            $_SESSION['erro'] = "Estoque insuficiente para um ou mais produtos. Por favor, revise seu carrinho.";
            Store::redirect('carrinho');
            return;
        }

        // Reduzir estoque após confirmação
        $resultado_reducao = $produtos->reduzir_stock_apos_compra($produtos_carrinho);
        
        if ($resultado_reducao['status'] !== 'success') {
            $_SESSION['erro'] = "Erro ao processar a encomenda: " . $resultado_reducao['message'];
            Store::redirect('finalizar_encomenda_resumo');
            return;
        }

        // ✅ NOVO: Buscar produtos com informações de promoção
        $dados_produtos_carrinho = $this->buscar_produtos_carrinho_com_promocoes($_SESSION['carrinho']);
        
        // Calcular valores com promoções
        $subtotal = 0;
        $economia_total = 0;
        
        foreach($dados_produtos_carrinho as $produto){
            $subtotal += $produto['preco'];
            
            if($produto['tem_promocao']){
                $economia = ($produto['preco_unitario'] - $produto['preco_final_unitario']) * $produto['quantidade'];
                $economia_total += $economia;
            }
        }

        // Preparar dados para email
        $dados_encomenda = [];
        $string_produtos = [];

        foreach($dados_produtos_carrinho as $produto){
            $preco_exibir = $produto['tem_promocao'] ? $produto['preco_final_unitario'] : $produto['preco_unitario'];
            
            $linha_produto = "
                <tr>
                    <td>{$produto['titulo']}</td>
                    <td style='text-align:center;'>{$produto['quantidade']}</td>
                    <td style='text-align:center;'>". number_format($preco_exibir, 2, ',', '.') . " Akz</td>";
            
            if($produto['tem_promocao']){
                $linha_produto .= "
                    <td style='text-align:center; color: #dc3545; font-weight: bold;'>
                        -" . number_format($produto['desconto_percentual'], 0) . "%
                    </td>";
            }
            
            $linha_produto .= "</tr>";
            $string_produtos[] = $linha_produto;
        }

        $dados_encomenda['lista_produtos'] = $string_produtos;
        $dados_encomenda['subtotal'] = number_format($subtotal, 2, ',', '.') . ' Akz';
        
        if($economia_total > 0){
            $dados_encomenda['economia_total'] = number_format($economia_total, 2, ',', '.') . ' Akz';
        }
        
        $dados_encomenda['taxa_entrega'] = number_format($_SESSION['taxa_entrega'], 2, ',', '.') . ' Akz';
        $dados_encomenda['total'] = number_format($_SESSION['total_encomenda'], 2, ',', '.') . ' Akz';
        $dados_encomenda['horario_entrega'] = $_SESSION['horario_entrega'];
        $dados_encomenda['dados_pagamento'] = [
            'numero_da_conta' => '123456789',
            'referencia_da_conta' => '64284',
            'codigo_encomenda' => $_SESSION['codigo_encomenda'],
            'total' => number_format($_SESSION['total_encomenda'], 2, ',', '.') . ' Akz'
        ];

        // Enviar email para o cliente
        $email = new EnviarEmail();
        $resultado = $email->enviar_email_confirmacao_encomenda($_SESSION['usuario'], $dados_encomenda);

        // Preparar dados para salvar na base de dados
        $dados_encomenda_bd = [];
        $dados_encomenda_bd['id_cliente'] = $_SESSION['cliente'];
        
        // Verificar se há morada alternativa
        if(isset($_SESSION['dados_alternativos']['morada']) && !empty($_SESSION['dados_alternativos']['morada'])){
            $dados_encomenda_bd['morada'] = $_SESSION['dados_alternativos']['morada'];
            $dados_encomenda_bd['cidade'] = $_SESSION['dados_alternativos']['cidade'];
            $dados_encomenda_bd['email'] = $_SESSION['dados_alternativos']['email'];
            $dados_encomenda_bd['telefone'] = $_SESSION['dados_alternativos']['telefone'];
        } else {
            $CLIENTE = new Clientes();
            $dados_cliente = $CLIENTE->buscar_dados_cliente($_SESSION['cliente']);
            $dados_encomenda_bd['morada'] = $dados_cliente->morada;
            $dados_encomenda_bd['cidade'] = $dados_cliente->cidade;
            $dados_encomenda_bd['email'] = $dados_cliente->email;
            $dados_encomenda_bd['telefone'] = $dados_cliente->telefone;
        }

        $dados_encomenda_bd['codigo_encomenda'] = $_SESSION['codigo_encomenda'];
        $dados_encomenda_bd['horario_entrega'] = $_SESSION['horario_entrega'];
        $dados_encomenda_bd['estado'] = 'PENDENTE';
        $dados_encomenda_bd['mensagem'] = '';

        // Dados dos produtos da encomenda
        $dados_produtos = [];
        foreach($dados_produtos_carrinho as $produto){
            $preco_final = $produto['tem_promocao'] ? $produto['preco_final_unitario'] : $produto['preco_unitario'];
            
            $dados_produtos[] = [
                'designacao_produto' => $produto['titulo'],
                'preco_unidade' => $preco_final,
                'quantidade' => $produto['quantidade']
            ];
        }

        // Salvar encomenda na base de dados
        $encomenda = new Encomendas();
        $encomenda->guardar_encomenda($dados_encomenda_bd, $dados_produtos);

        // Preparar dados para página de confirmação
        $codigo_encomenda = $_SESSION['codigo_encomenda'];
        $subtotal_encomenda = $subtotal;
        $taxa_entrega = $_SESSION['taxa_entrega'];
        $total_encomenda = $_SESSION['total_encomenda'];
        $horario_entrega = $_SESSION['horario_entrega'];

        // Limpar dados da sessão
        unset($_SESSION['codigo_encomenda']);
        unset($_SESSION['carrinho']);
        unset($_SESSION['subtotal_encomenda']);
        unset($_SESSION['taxa_entrega']);
        unset($_SESSION['total_encomenda']);
        unset($_SESSION['dados_alternativos']);
        unset($_SESSION['horario_entrega']);

        // ✅ NOVO: Passar produtos com promoções para a view
        $dados = [
            'codigo_encomenda' => $codigo_encomenda,
            'subtotal_encomenda' => $subtotal_encomenda,
            'economia_total' => $economia_total,
            'taxa_entrega' => $taxa_entrega,
            'total_encomenda' => $total_encomenda,
            'horario_entrega' => $horario_entrega,
            'produtos_encomenda' => $dados_produtos_carrinho
        ];


        // Salvar encomenda na base de dados
        $encomenda = new Encomendas();
        $id_encomenda = $encomenda->guardar_encomenda($dados_encomenda_bd, $dados_produtos);

        // ✅ NOVO: Registrar compras promocionais
        $admin = new \core\models\AdminModel();

        foreach($dados_produtos_carrinho as $produto){
            // Verificar se o produto estava em promoção
            if($produto['tem_promocao']){
                $dados_compra_promocional = [
                    'nome_produto' => $produto['titulo'],
                    'preco_original' => $produto['preco_unitario'],
                    'preco_com_desconto' => $produto['preco_final_unitario'],
                    'quantidade' => $produto['quantidade']
                ];
                
                // Registrar na tabela promocoes_clientes
                $admin->registrar_compra_promocional(
                    $_SESSION['cliente'],
                    $produto['id_produto'],
                    $produto['id_promocao'], // Assumindo que você tem este ID
                    $id_encomenda,
                    $dados_compra_promocional
                );
            }
        }
        
        Store::Layout([
            'layouts/html_header',
            'layouts/header',
            'encomenda_confirmada',
            'layouts/footer',
            'layouts/html_footer',
        ], $dados);
    }

    // ===========================================================
    public function morada_alternativa(){
        // receber os dados via AJAX(axios)
        $post = json_decode(file_get_contents('php://input'), true);

        // Validar dados recebidos
        if (!$post || !isset($post['text_morada']) || !isset($post['text_cidade'])) {
            http_response_code(400);
            echo json_encode(['erro' => 'Dados incompletos']);
            return;
        }

        // adiciona ou altera na sessão a variável (coleção / array) dados_alternativos
        $_SESSION['dados_alternativos'] = [
            'morada' => trim($post['text_morada']),
            'cidade' => trim($post['text_cidade']),
            'email' => isset($post['text_email']) ? trim($post['text_email']) : '',
            'telefone' => isset($post['text_telefone']) ? trim($post['text_telefone']) : '',
        ];

        echo json_encode(['sucesso' => true]);
    }

    // ===========================================================
    public function definir_horario_entrega(){
        // receber os dados via AJAX (axios) ou POST
        $horario = null;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $horario = filter_input(INPUT_POST, 'horario_entrega', FILTER_SANITIZE_STRING);
        } else {
            // para chamadas AJAX
            $input = file_get_contents('php://input');
            if ($input) {
                $post = json_decode($input, true);
                $horario = isset($post['horario_entrega']) ? $post['horario_entrega'] : null;
            }
        }
        
        // validar o horário
        if (empty($horario)) {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $_SESSION['erro'] = "Por favor, selecione um horário de entrega válido.";
                Store::redirect('finalizar_encomenda_resumo');
                return;
            } else {
                http_response_code(400);
                echo json_encode(['erro' => 'Horário de entrega inválido']);
                return;
            }
        }
        
        // adicionar o horário à sessão
        $_SESSION['horario_entrega'] = trim($horario);
        
        // resposta para AJAX ou redirecionamento
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['sucesso' => true]);
        } else {
            Store::redirect('finalizar_encomenda_resumo');
        }
    }

    // ===========================================================
    public function finalizar_encomenda(){
        // Capturar o horário de entrega se existir na URL
        if (isset($_GET['horario_entrega'])) {
            $_SESSION['horario_entrega'] = $_GET['horario_entrega'];
        }

        // verifica se existe cliente logado
        if (!isset($_SESSION['cliente'])) {
            // coloca na sessão um referrer temporário
            $_SESSION['tmp_carrinho'] = true;
            // redirecionar para o quadro de login
            Store::redirect('login');
        } else {
            Store::redirect('finalizar_encomenda_resumo');
        }
    }

    // ===========================================================
    public function mostrar_horario_entrega(){
        if (isset($_SESSION['horario_entrega'])) {
            return $_SESSION['horario_entrega'];
        }
        return "Horário não definido";
    }

    

    // ============================================================================
    //          MÉTODO AUXILIAR PARA BUSCAR PRODUTOS COM PROMOÇÕES
    // ============================================================================

    private function buscar_produtos_carrinho_com_promocoes($carrinho) {
        if (empty($carrinho)) {
            return [];
        }

        $produtos = new Produtos();
        $dados_tmp = [];
        
        foreach ($carrinho as $id_produto => $quantidade_carrinho) {
            // Buscar produto com informações de promoção
            $produto = $produtos->obter_produto_com_promocao($id_produto);
            
            if (!$produto) {
                continue;
            }
            
            // Verificar estoque disponível
            $estoque_disponivel = $produtos->obter_stock_produto($id_produto);
            
            if ($estoque_disponivel <= 0) {
                continue;
            }
            
            // Ajustar quantidade se exceder estoque
            if ($quantidade_carrinho > $estoque_disponivel) {
                $quantidade_carrinho = $estoque_disponivel;
            }
            
            // Calcular preços
            $preco_unitario = $produto->preco;
            $preco_final_unitario = isset($produto->preco_final) ? $produto->preco_final : $produto->preco;
            $preco_total = $preco_final_unitario * $quantidade_carrinho;
            
            // Verificar se tem promoção ativa
            $tem_promocao = isset($produto->id_promocao) && $produto->id_promocao;
            
            $dados_tmp[] = [
                'id_produto' => $produto->id_produto,
                'imagem' => $produto->imagem,
                'titulo' => $produto->nome_produto,
                'quantidade' => $quantidade_carrinho,
                'preco_unitario' => $preco_unitario,
                'preco_final_unitario' => $preco_final_unitario,
                'preco' => $preco_total,
                'stock_disponivel' => $estoque_disponivel,
                'peso' => isset($produto->peso) ? $produto->peso : 0.5,
                'tem_promocao' => $tem_promocao,
                'id_promocao' => $tem_promocao ? $produto->id_promocao : null,
                'desconto_percentual' => $tem_promocao ? $produto->desconto_percentual : 0,
                'data_fim_promocao' => $tem_promocao ? $produto->data_fim : null
            ];
        }
        
        return $dados_tmp;
    }


    // ===========================================================
    // Método auxiliar para resposta AJAX
    public function ajax_adicionar_carrinho(){
        header('Content-Type: application/json');
        
        if (!isset($_GET['id_produto'])) {
            echo json_encode([
                'sucesso' => false,
                'erro' => 'ID do produto não fornecido',
                'total_produtos' => $this->contar_produtos_carrinho()
            ]);
            return;
        }

        $id_produto = (int)$_GET['id_produto'];
        $produtos = new Produtos();
        
        // Buscar informações do produto
        $produto_info = $produtos->obter_produto_por_id($id_produto);
        if (!$produto_info) {
            echo json_encode([
                'sucesso' => false,
                'erro' => 'Produto não encontrado',
                'total_produtos' => $this->contar_produtos_carrinho()
            ]);
            return;
        }

        // Verificar estoque
        $estoque_disponivel = $produtos->obter_stock_produto($id_produto);
        $carrinho = $_SESSION['carrinho'] ?? [];
        $quantidade_atual = $carrinho[$id_produto] ?? 0;
        
        if ($estoque_disponivel <= $quantidade_atual) {
            echo json_encode([
                'sucesso' => false,
                'erro' => 'Estoque insuficiente',
                'total_produtos' => $this->contar_produtos_carrinho()
            ]);
            return;
        }
        
        // Adicionar ao carrinho
        if (isset($carrinho[$id_produto])) {
            $carrinho[$id_produto]++;
        } else {
            $carrinho[$id_produto] = 1;
        }
        
        $_SESSION['carrinho'] = $carrinho;
        
        echo json_encode([
            'sucesso' => true,
            'total_produtos' => $this->contar_produtos_carrinho(),
            'nova_quantidade' => $carrinho[$id_produto]
        ]);
    }
    
}