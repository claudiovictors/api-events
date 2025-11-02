<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;
use Slenix\Http\Auth\Jwt;
use Slenix\Http\Message\Request;
use Slenix\Http\Message\Response;

class AuthController
{
    /**
     * Instância da class JWT
     * @var Jwt
     */
    private Jwt $jwt;

    /**
     * Tempo de expiração do token
     * @var int
     */
    private int $timexpi = 3600; // 1 hora

    /**
     * Inicia a instância da class JWT
     */
    public function __construct()
    {
        $this->jwt = new Jwt();
    }

    /**
     * Registra novos usuário da APIS
     * Válida os dados, sanetiza e armazena na tabela users
     * 
     * Endpoint - POST /api/register
     * 
     * @param \Slenix\Http\Message\Request $request
     * @param \Slenix\Http\Message\Response $response
     */
    public function register(Request $request, Response $response)
    {
        // Obtem os dados enviados na requisição
        $data = $request->getParsedBody();

        /*
            Verifica se existe campos como full_name, email e password
            O usuário é obrigado a escrever os campos conforme é sugerido
            se for a usar em um frontend os atributos para os name devem ser
            conforme é sugerido se não retorna erro.
         */
        if (!isset($data["full_name"], $data["email"], $data["password"], $data["birth_date"])) {
            return $response->status(401)->json([
                "status" => "warning",
                "message" => "Fields full_name, email, password, and birth_date are required."
            ]);
        }

        // Sanetiza a key fullname para evitar ataques XSS
        $full_name = sanetize($data["full_name"]);
        // Sanetiza a key email para evitar ataques XSS
        $email = sanetize($data["email"]);
        // Sanetiza a key password para evitar ataques XSS
        $password = sanetize($data["password"]);
        // Sanetiza a key birth_date para evitar ataques XSS
        $birth_date = sanetize($data["birth_date"]);

        // Verifica se as keys estão vindo vázias e retorna erro.
        if (empty($full_name) || empty($email) || empty($password) || empty($birth_date)) {
            return $response->status(401)->json([
                "status" => "error",
                "message" => "Please fill in all required fields."
            ]);
        }

        // Valida o campo fullname para não aceitar apenas letras
        if (!validate($full_name)) {
            return $response->status(401)->json([
                "status" => "error",
                "message" => "Please enter your full name correctly."
            ]);
        }

        // Válida o e-mail do usuário
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $response->status(401)->json([
                "status" => "error",
                "message" => "Please enter a valid email address."
            ]);
        }

        // Usuário deve fornecer uma senha forte de 6 caracteres 
        if (strlen($password) < 6) {
            return $response->status(401)->json([
                "status" => "error",
                "message" => "Your password must be at least 6 characters long."
            ]);
        }

        // formata a data em yyyy-mm-dd
        if (preg_match('/^(\d{2})-(\d{2})-(\d{4})$/', $birth_date, $matches)) {
            $birth_date = "{$matches[3]}-{$matches[2]}-{$matches[1]}";
        }

        // Transforma a string data de nascimento para array
        $date_parts = explode('-', $birth_date);
        // Pega o ultimo valor do array que será o ano de nascimento
        $year = end($date_parts);
        // Calcula o ano actual menos o ano de nascimento do usuário
        $age = date("Y") - $year;

        // Verifica se usuário é menor de 18 anos
        if ($age < 18) {
            return $response->status(401)->json([
                "status" => "error",
                "message" => "You must be at least 18 years old to create an account."
            ]);
        }

        // Criptografa a senha do usuário
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        // $checkEmail = User::where("email", $email)->first();

        // Verifica se o e-mail que usuário inseriu já existe na banco de dados se existir retorna erro
        if (User::where("email", $email)->exists()) {
            return $response->status(401)->json([
                "status" => "error",
                "message" => "This email is already registered."
            ]);
        }

        // Insere o usuário no banco de dados
        $createUser = User::create([
            "full_name" => $full_name,
            "email" => $email,
            "password" => $hashed_password,
            "birth_date" => $birth_date
        ]);

        // Caso não for inserido retorna erro
        if (!$createUser) {
            return $response->status(401)->json([
                "status" => "error",
                "message" => "Failed to register user."
            ]);
        }

        /*
            Se a inserção for bem sucedida retorna status success
            mensagem de registro realizado com sucesso
            e a rota que aponta para o endpoint /api/login
            que será a rota que usuário vai ter que iniciar
            sessão para poder gerar o token JWT
         */
        return $response->status(200)->json([
            "status" => "success",
            "message" => "User registered successfully! You can now log in.",
            "redirect" => "/api/login"
        ]);
    }

    /**
     * Login e geração de token JWT
     * Verifica os dados correspondente a da tabela 
     * e gera o token JWT
     * 
     * Endpoint - POST /api/login
     * 
     * @param \Slenix\Http\Message\Request $request
     * @param \Slenix\Http\Message\Response $response
     */
    public function login(Request $request, Response $response)
    {
        // Obtem os dados enviados na requisição
        $data = $request->getParsedBody();

        /*
            Verifica se existe campos como full_name, email e password
            O usuário é obrigado a escrever os campos conforme é sugerido
            se for a usar em um frontend os atributos para os name devem ser
            conforme é sugerido se não retorna erro.
         */
        if (!isset($data["email"], $data["password"])) {
            return $response->status(401)->json([
                "status" => "warning",
                "message" => "Fields email and password are required."
            ]);
        }

        // Sanetiza a key email para evitar ataques XSS
        $email = sanetize($data["email"]);
        // Sanetiza a key password para evitar ataques XSS
        $password = sanetize($data["password"]);

        // Verifica se as keys estão vindo vázias e retorna erro.
        if (empty($email) || empty($password)) {
            return $response->status(401)->json([
                "status" => "error",
                "message" => "Please fill in all required fields."
            ]);
        }

        // Verifica se o e-mail que usuário inseriu já existe na banco de dados
        $checkEmail = User::where('email', $email)->first();

        // Se o e-mail e senha não conferem a nenhum dado na tebela retorna erro
        if (!$checkEmail || !password_verify($password, $checkEmail->password)) {
            return $response->status(401)->json([
                "status" => "error",
                "message" => "Email or password incorrect."
            ]);
        }

        // Gera o novo token a cada login e pega os dados encessias 
        // Para manipular alguns endpoints
        $token = $this->jwt->generate([
            'user_id' => $checkEmail->id,
            'email' => $checkEmail->email
        ], $this->timexpi);

        /*
            Se o login for bem sucedida retorna status success
            mensagem de usuário logado com sucesso
            e a rota que aponta para o endpoint /api
            que será a rota /home incio
         */
        return $response->status(200)->json([
            "status" => "success",
            "message" => "User logged in successfully!",
            "user" => [
                "id" => $checkEmail->id,
                "full_name" => $checkEmail->full_name,
                "email" => $checkEmail->email,
                "token" => $token
            ],
            "redirect" => "/api/events"
        ]);

    }

    /**
     * Logout de usuário
     * 
     * Endpoint - POST /api/logout
     * 
     * @param \Slenix\Http\Message\Request $request
     * @param \Slenix\Http\Message\Response $response
     */
    public function logout(Request $request, Response $response)
    {
        return $response->status(200)->json([
            "status" => "success",
            "message" => "You have been logged out successfully.",
            "redirect" => "/api/login"
        ]);
    }

    /**
     * Perfil do usuário com o seu payload
     * 
     * Endpoint - GET /api/profile
     * 
     * @param \Slenix\Http\Message\Request $request
     * @param \Slenix\Http\Message\Response $response
     */
    public function profile(Request $request, Response $response)
    {

        $payload = $request->getAttribute('jwt_payload');

        if (!$payload) {
            return $response->status(401)->json([
                "status" => "error",
                "message" => "Invalid or expired token."
            ]);
        }

        $user = User::where('id', $payload['user_id'])->first();

        if (!$user) {
            return $response->status(404)->json([
                "status" => "error",
                "message" => "User not found."
            ]);
        }

        return $response->json([
            "status" => "success",
            "user" => [
                "user_id" => $user->id,
                "full_name" => $user->full_name,
                "email" => $user->email,
                "birth_date" => $user->birth_date,
            ],
            "token_data" => $payload
        ]);
    }

}