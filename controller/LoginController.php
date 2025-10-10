<?php
require_once(__DIR__ . "/../service/LoginService.php");
require_once(__DIR__ . "/../dao/UsuarioDAO.php");

class LoginController
{
    private LoginService $loginService;
    private UsuarioDao $usuarioDao;

    public function __construct()
    {
        $this->loginService = new LoginService();
        $this->usuarioDao = new UsuarioDAO();
    }

    public function login($login, $senha)
    {
        //validar os dados
        $erros = $this->loginService->validarLogin($login, $senha);

        if (!$erros) {
            $usuario = $this->usuarioDao->findByLoginSenha($login, $senha);
            if ($usuario) {
                //rotina para salvar os dados do usuario na sessao
                $this->loginService->salvarUsuarioSessao($usuario);

            }else{
                array_push($erros, "login o senha invalidos");
            }
        }

        return $erros;
    }
    public function deslogar(){
        $this->loginService->deslogar();
    }
    public function getNomeUsuarioLogado(){
        return $this->loginService->getNomeUsuarioLogado();
    }
    public function log(){
        return $this->loginService->log();
    }
}
