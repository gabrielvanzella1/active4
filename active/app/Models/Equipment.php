<?php

namespace Models;

class Equipment extends Database {
    private $table = 'equipamentos';

    public function getAllEquipments() {
        $sql = "SELECT * FROM {$this->table}";
        $result = $this->query($sql);
        return $result->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getEquipmentByIdentifier($identifier) {
        $sql = "SELECT * FROM {$this->table} WHERE serie = ? OR codigo = ?";
        $stmt = $this->prepare($sql);
        $stmt->execute([$identifier, $identifier]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function getEquipmentBySerie($serie) {
        return $this->getEquipmentByIdentifier($serie);
    }

    public function getEquipmentById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = ?";
        $stmt = $this->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function getLastAction($equipamento_id) {
        $sql = "SELECT tipo_acao, data_acao, usuario_id FROM rastreamento_uso 
                WHERE equipamento_id = ? 
                ORDER BY data_acao DESC 
                LIMIT 1";
        $stmt = $this->prepare($sql);
        $stmt->execute([$equipamento_id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function canCheckOut($equipamento_id) {
        $lastAction = $this->getLastAction($equipamento_id);
        return !$lastAction || $lastAction['tipo_acao'] === 'CHECK_IN';
    }

    public function canCheckIn($equipamento_id) {
        $lastAction = $this->getLastAction($equipamento_id);
        return $lastAction && $lastAction['tipo_acao'] === 'CHECK_OUT';
    }

    public function checkIn($equipamento_id, $usuario_id) {
        $sql = "INSERT INTO rastreamento_uso (equipamento_id, usuario_id, tipo_acao, data_acao) 
                VALUES (?, ?, 'CHECK_IN', NOW())";
        $stmt = $this->prepare($sql);
        return $stmt->execute([$equipamento_id, $usuario_id]);
    }

    public function checkOut($equipamento_id, $usuario_id) {
        $sql = "INSERT INTO rastreamento_uso (equipamento_id, usuario_id, tipo_acao, data_acao) 
                VALUES (?, ?, 'CHECK_OUT', NOW())";
        $stmt = $this->prepare($sql);
        return $stmt->execute([$equipamento_id, $usuario_id]);
    }

    public function getEquipmentUsageTime() {
        $sql = "SELECT 
                    e.id,
                    e.codigo,
                    e.nome,
                    COUNT(CASE WHEN ru.tipo_acao = 'CHECK_OUT' THEN 1 END) as total_checkouts,
                    COUNT(CASE WHEN ru.tipo_acao = 'CHECK_IN' THEN 1 END) as total_checkins,
                    SEC_TO_TIME(
                        COALESCE(
                            SUM(
                                CASE 
                                    WHEN ru.tipo_acao = 'CHECK_IN' THEN
                                        TIMESTAMPDIFF(SECOND, 
                                            (SELECT MAX(data_acao) FROM rastreamento_uso ru2 
                                             WHERE ru2.equipamento_id = e.id 
                                             AND ru2.tipo_acao = 'CHECK_OUT' 
                                             AND ru2.data_acao < ru.data_acao),
                                            ru.data_acao
                                        )
                                    ELSE 0
                                END
                            ),
                            0
                        )
                    ) as tempo_uso_total,
                    MAX(ru.data_acao) as ultima_acao
                FROM equipamentos e
                LEFT JOIN rastreamento_uso ru ON e.id = ru.equipamento_id
                GROUP BY e.id, e.codigo, e.nome
                ORDER BY total_checkouts DESC";
        return $this->query($sql)->fetchAll(\PDO::FETCH_ASSOC);
    }
}
