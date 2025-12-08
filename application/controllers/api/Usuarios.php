<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Usuarios extends BaseController {

    public function __construct() {
        parent::__construct();
        $this->load->model('UsuariosModel');
    }

    // POST /api/usuarios/login
    public function login() {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || !isset($input['tUsuario']) || !isset($input['tContrasena'])) {
            return $this->error('tUsuario y tContrasena son obligatorios');
        }

        $user = $this->UsuariosModel->obtenerPorUsuario($input['tUsuario']);
        if (!$user) return $this->error('Usuario no encontrado', 404);

        $ok = false;
        // If password is hashed, try password_verify, otherwise compare directly
        if (!empty($user->tContrasena) && password_verify($input['tContrasena'], $user->tContrasena)) {
            $ok = true;
        } else if ($user->tContrasena === $input['tContrasena']) {
            $ok = true;
        }

        if (!$ok) return $this->error('Credenciales inválidas', 401);

        // Return basic user info (without password)
        $resp = [
            'eCodUsuario' => $user->eCodUsuario,
            'tUsuario' => $user->tUsuario,
            'tRol' => $user->tRol
        ];

        return $this->success('Login exitoso', $resp);
    }
}
