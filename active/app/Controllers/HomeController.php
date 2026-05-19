<?php

namespace Controllers;

use Models\User;
use Models\Equipment;

class HomeController {
    private $user;
    private $equipment;

    public function __construct() {
        $this->user = new User();
        $this->user->connect();
        
        $this->equipment = new Equipment();
        $this->equipment->connect();
    }

    public function index() {
        require_once __DIR__ . '/../Views/dashboard.php';
    }

    public function checkIn() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $matricula = $_POST['matricula'] ?? '';
            $serie = $_POST['serie'] ?? '';

            $funcionario = $this->user->getUserByMatricula($matricula);
            $equipamento = $this->equipment->getEquipmentByIdentifier($serie);

            if (!$funcionario) {
                return json_encode([
                    'success' => false,
                    'message' => 'Matrícula não encontrada ou funcionário inativo'
                ]);
            }

            if (!$equipamento) {
                return json_encode([
                    'success' => false,
                    'message' => 'Equipamento não encontrado pelo código ou série informados'
                ]);
            }

            if (!$this->equipment->canCheckIn($equipamento['id'])) {
                return json_encode([
                    'success' => false,
                    'message' => 'Este equipamento não está atualmente com outro usuário para check-in.'
                ]);
            }

            if ($this->user->registrarAcao($funcionario['id'], 'CHECK_IN', $equipamento['id'])) {
                return json_encode([
                    'success' => true,
                    'message' => 'Check-in realizado com sucesso',
                    'funcionario' => $funcionario['nome'],
                    'matricula' => $funcionario['matricula'],
                    'equipamento' => $equipamento['nome']
                ]);
            }

            return json_encode([
                'success' => false,
                'message' => 'Erro ao registrar check-in'
            ]);
        }
    }

    public function checkOut() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $matricula = $_POST['matricula'] ?? '';
            $serie = $_POST['serie'] ?? '';

            $funcionario = $this->user->getUserByMatricula($matricula);
            $equipamento = $this->equipment->getEquipmentByIdentifier($serie);

            if (!$funcionario) {
                return json_encode([
                    'success' => false,
                    'message' => 'Matrícula não encontrada ou funcionário inativo'
                ]);
            }

            if (!$equipamento) {
                return json_encode([
                    'success' => false,
                    'message' => 'Equipamento não encontrado pelo código ou série informados'
                ]);
            }

            if (!$this->equipment->canCheckOut($equipamento['id'])) {
                return json_encode([
                    'success' => false,
                    'message' => 'Equipamento já está com outra pessoa. Selecione outro equipamento.'
                ]);
            }

            if ($this->user->registrarAcao($funcionario['id'], 'CHECK_OUT', $equipamento['id'])) {
                return json_encode([
                    'success' => true,
                    'message' => 'Check-out realizado com sucesso',
                    'funcionario' => $funcionario['nome'],
                    'matricula' => $funcionario['matricula'],
                    'equipamento' => $equipamento['nome']
                ]);
            }

            return json_encode([
                'success' => false,
                'message' => 'Erro ao registrar check-out'
            ]);
        }
    }

    public function validateEquipment() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $serie = $_POST['serie'] ?? '';
            $equipamento = $this->equipment->getEquipmentByIdentifier($serie);

            if (!$equipamento) {
                return json_encode([
                    'success' => false,
                    'message' => 'Equipamento não encontrado pelo código ou série informados'
                ]);
            }

            $lastAction = $this->equipment->getLastAction($equipamento['id']);
            $canCheckOut = $this->equipment->canCheckOut($equipamento['id']);
            $canCheckIn = $this->equipment->canCheckIn($equipamento['id']);
            $available = $canCheckOut;
            $message = $available ? 'Equipamento disponível para check-out.' : 'Equipamento já está com outra pessoa.';

            return json_encode([
                'success' => true,
                'equipamento' => $equipamento,
                'available' => $available,
                'canCheckOut' => $canCheckOut,
                'canCheckIn' => $canCheckIn,
                'lastAction' => $lastAction,
                'message' => $message
            ]);
        }
    }

    public function getHistorico() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $historico = $this->user->getHistoricoGlobal(5);
            return json_encode([
                'success' => true,
                'historico' => $historico
            ]);
        }
    }

    public function buscarFuncionario() {
        error_log("buscarFuncionario chamado com: " . print_r($_POST, true));
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $matricula = $_POST['matricula'] ?? '';
            
            $funcionario = $this->user->getUserByMatricula($matricula);
            
            if ($funcionario) {
                return json_encode([
                    'success' => true,
                    'funcionario' => $funcionario
                ]);
            } else {
                return json_encode([
                    'success' => false,
                    'message' => 'Matrícula não encontrada ou funcionário inativo'
                ]);
            }
        }
    }

    public function getEstatisticas() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $stats = $this->user->getEstatisticas();
            return json_encode([
                'success' => true,
                'data' => $stats
            ]);
        }
    }

    public function relatorios() {
        $stats = $this->user->getEstatisticas();
        $equipmentUsage = $this->equipment->getEquipmentUsageTime();
        require_once __DIR__ . '/../Views/relatorios.php';
    }
}

