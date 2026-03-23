<?php

include_once __DIR__ . '/../repositories/PerfilRepository.php';

class PerfilService {
    
    
    public function listarPerfis() {

        $repository = new PerfilRepository();
        return $repository->listar();

    }
    public function criar($data) {

        if (
            empty($data['descricao'])
        ) {
            throw new Exception("Existem informações a serem preenchidas");
        }

        $repository = new PerfilRepository();
        $repository->insert($data);
    }
}