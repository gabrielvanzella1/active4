<?php

namespace Models;

class User extends Database {
    private $table = 'funcionarios';

    public function getUserByMatricula($matricula) {
        $sql = "SELECT * FROM {$this->table} WHERE matricula = ? AND status = 'ATIVO'";
        $stmt = $this->prepare($sql);
        $stmt->execute([$matricula]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function getHistoricoRecente($funcionario_id, $limit = 5) {
        $sql = "SELECT 
                    ru.id, 
                    ru.tipo_acao, 
                    ru.data_acao,
                    e.codigo as equipamento_codigo,
                    e.nome as equipamento_nome,
                    f.matricula,
                    f.nome
                FROM rastreamento_uso ru
                LEFT JOIN equipamentos e ON ru.equipamento_id = e.id
                LEFT JOIN usuarios_sistema us ON ru.usuario_id = us.id
                LEFT JOIN funcionarios f ON us.funcionario_id = f.id
                WHERE us.funcionario_id = ?
                ORDER BY ru.data_acao DESC
                LIMIT ?";
        
        $stmt = $this->prepare($sql);
        $stmt->execute([$funcionario_id, $limit]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getHistoricoGlobal($limit = 5) {
        $sql = "SELECT 
                    ru.id, 
                    ru.tipo_acao, 
                    ru.data_acao,
                    e.codigo as equipamento_codigo,
                    e.nome as equipamento_nome,
                    f.matricula,
                    f.nome
                FROM rastreamento_uso ru
                LEFT JOIN equipamentos e ON ru.equipamento_id = e.id
                LEFT JOIN usuarios_sistema us ON ru.usuario_id = us.id
                LEFT JOIN funcionarios f ON us.funcionario_id = f.id
                ORDER BY ru.data_acao DESC
                LIMIT ?";
        
        $stmt = $this->prepare($sql);
        $stmt->execute([$limit]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function registrarAcao($funcionario_id, $tipo_acao, $equipamento_id = null) {
        // Primeiro, pega o usuario_id baseado no funcionario_id
        $sql_usuario = "SELECT id FROM usuarios_sistema WHERE funcionario_id = ? LIMIT 1";
        $stmt_usuario = $this->prepare($sql_usuario);
        $stmt_usuario->execute([$funcionario_id]);
        $usuario = $stmt_usuario->fetch(\PDO::FETCH_ASSOC);
        
        if (!$usuario) {
            return false;
        }
        
        $usuario_id = $usuario['id'];
        
        // Registra a ação
        $sql = "INSERT INTO rastreamento_uso (equipamento_id, usuario_id, tipo_acao, data_acao) 
                VALUES (?, ?, ?, NOW())";
        $stmt = $this->prepare($sql);
        return $stmt->execute([$equipamento_id, $usuario_id, $tipo_acao]);
    }

    public function getEstatisticas() {
        // Total de transações
        $sql_total = "SELECT COUNT(*) as total FROM rastreamento_uso";
        $total_transacoes = $this->query($sql_total)->fetch(\PDO::FETCH_ASSOC)['total'];

        // Equipamentos mais usados
        $sql_equipamentos = "SELECT 
                                e.id,
                                e.codigo,
                                e.nome,
                                COUNT(ru.id) as total_uso
                            FROM equipamentos e
                            LEFT JOIN rastreamento_uso ru ON e.id = ru.equipamento_id
                            GROUP BY e.id, e.codigo, e.nome
                            ORDER BY total_uso DESC";
        $equipamentos_mais_usados = $this->query($sql_equipamentos)->fetchAll(\PDO::FETCH_ASSOC);

        // Equipamentos em uso (último CHECK_OUT)
        $sql_em_uso = "SELECT 
                            e.id,
                            e.codigo,
                            e.nome,
                            f.nome as funcionario,
                            f.matricula,
                            ru.data_acao
                        FROM equipamentos e
                        LEFT JOIN rastreamento_uso ru ON e.id = ru.equipamento_id 
                            AND ru.data_acao = (SELECT MAX(data_acao) FROM rastreamento_uso WHERE equipamento_id = e.id)
                        LEFT JOIN usuarios_sistema us ON ru.usuario_id = us.id
                        LEFT JOIN funcionarios f ON us.funcionario_id = f.id
                        WHERE ru.tipo_acao = 'CHECK_OUT'
                        ORDER BY ru.data_acao DESC";
        $equipamentos_em_uso = $this->query($sql_em_uso)->fetchAll(\PDO::FETCH_ASSOC);

        // Funcionários com mais tempo de uso (contagem de check-outs)
        $sql_funcionarios = "SELECT 
                                f.id,
                                f.nome,
                                f.matricula,
                                COUNT(ru.id) as total_acoes
                            FROM funcionarios f
                            LEFT JOIN usuarios_sistema us ON f.id = us.funcionario_id
                            LEFT JOIN rastreamento_uso ru ON us.id = ru.usuario_id
                            WHERE f.status = 'ATIVO'
                            GROUP BY f.id, f.nome, f.matricula
                            ORDER BY total_acoes DESC";
        $funcionarios_uso = $this->query($sql_funcionarios)->fetchAll(\PDO::FETCH_ASSOC);

        // Estatística de tipos de ação
        $sql_tipos = "SELECT 
                        tipo_acao,
                        COUNT(*) as total
                    FROM rastreamento_uso
                    GROUP BY tipo_acao";
        $tipos_acao = $this->query($sql_tipos)->fetchAll(\PDO::FETCH_ASSOC);

        return [
            'total_transacoes' => $total_transacoes,
            'equipamentos_mais_usados' => $equipamentos_mais_usados,
            'equipamentos_em_uso' => $equipamentos_em_uso,
            'funcionarios_uso' => $funcionarios_uso,
            'tipos_acao' => $tipos_acao
        ];
    }
}
