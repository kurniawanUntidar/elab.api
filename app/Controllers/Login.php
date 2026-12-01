<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;
use App\Models\UserModel;
use Firebase\JWT\JWT;
use Myth\Auth\Password;

class Login extends ResourceController
{
    use ResponseTrait;

    public function index()
    {
        helper(['form']);
        $rules = [
            'identifier' => 'required',
            'password'   => 'required|min_length[6]'
        ];

        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }

        $identifier = $this->request->getVar('identifier');
        $model = new UserModel();

        if (str_contains($identifier, '@')) {
            $user = $model->where('email', $identifier)->first();
        } else {
            $user = $model->where('username', $identifier)->first();
        }

        if (!$user) {
            return $this->failNotFound('Akun tidak ditemukan');
        }

        $verified = password_verify($this->request->getVar('password'), $user['password']);
        if (!$verified) {
            return $this->fail('Password salah');
        }

        $key = getenv('ELAB_KEY');
        $payload = [
            'iat'       => time(),
            'nbf'       => time(),
            'exp'       => time() + 3600,
            'user_id'   => $user['id'],
            'email'     => $user['email'],
            'username'  => $user['username'],
            'role'      => $user['role'],
        ];

        $token = JWT::encode($payload, $key, 'HS256');
        return $this->respond([
            'message'  => 'Login successful',
            'token'    => $token,
            'username' => $user['username'],
            'role'     => $user['role'],
        ]);
    }
}
