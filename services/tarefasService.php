<?php

include_once __DIR__ . '/../repositories/tarefasRepository.php'; 

class tarefasService {

   public function listarTarefas($usuario) {

        $repository = new TarefasRepository();

        // ADMIN → vê tudo
        if ($usuario['perfilid'] == 1) {
            return $repository->listarTodas();
        }

        // CONTRIBUINTE → só vê as dele
        return $repository->listarPorUsuario($usuario['id']);
    }

    
    public function criar($usuario, $data) {

        if ($usuario['perfilid'] != 1) {
            throw new Exception("Você não tem permissão para criar tarefas");
        }

        if (
            empty($data['titulo']) ||
            empty($data['usuarioid']) ||
            empty($data['statusid']) ||
            empty($data['esforcoid'])
        ) {
            throw new Exception("Existem informações a serem preenchidas");
        }

        $repository = new TarefasRepository();
        $repository->insert($data);

    }

    public function atualizarStatus($usuario, $data) {

        if (empty($data['id']) || empty($data['statusid'])) {
            throw new Exception("Dados inválidos");
        }

        $repository = new TarefasRepository();

        $repository->updateStatus($data['id'], $data['statusid']);
    }

}