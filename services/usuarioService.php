<?php

include_once __DIR__ . '/../repositories/usuarioRepository.php'; 

class usuarioService {

    public function login($data) {

        if (empty($data['email']) || empty($data['senha'])) {
            throw new Exception("Email e senha são obrigatórios");
        }

        $repository = new UsuarioRepository();
        $usuario = $repository->buscarPorEmail($data['email']);

        if (!$usuario) {
            throw new Exception("Usuário não encontrado");
        }

        if (!password_verify($data['senha'], $usuario['senha'])) {
            throw new Exception("Senha inválida");
        }

        return $usuario;
    }

    
    public function criar($data) {

        if (
            empty($data['nome']) ||
            empty($data['email']) ||
            empty($data['senha']) ||
            empty($data['perfilid'])
        ) {
            throw new Exception("Existem informações a serem preenchidas");
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) 
        {
            throw new Exception("Email inválido");
        }   

        // 🔐 hash da senha
        $data['senha'] = password_hash($data['senha'], PASSWORD_DEFAULT);

        $repository = new UsuarioRepository();
        $repository->insert($data);
    }
}