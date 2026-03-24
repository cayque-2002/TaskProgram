<?php

include_once __DIR__ . '/../repositories/EsforcoRepository.php';

class EsforcoService {
    
    
    public function listarEsforcos() {

        $repository = new EsforcoRepository();
        return $repository->listar();

    }
    public function criar($data) {

        if (
            empty($data['descricao'])
        ) {
            throw new Exception("Existem informações a serem preenchidas");
        }

        $repository = new EsforcoRepository();
        $repository->insert($data);
    }
}