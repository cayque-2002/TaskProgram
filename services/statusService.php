<?php

include_once __DIR__ . '/../repositories/StatusRepository.php';

class StatusService {
    
    
    public function listarStatus() {

        $repository = new StatusRepository();
        return $repository->listar();

    }
    public function criar($usuario,$data) {

        if (
            empty($data['descricao'])
        ) {
            throw new Exception("Existem informações a serem preenchidas");
        }

        $repository = new StatusRepository();
        $repository->insert($data);
    }
}