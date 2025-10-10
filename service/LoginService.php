<?php
require_once(__DIR__ . "/../model/Usuario.php");
require_once(__DIR__ . "/../util/config.php");


class LoginService
{
    public function iniciarSessao(){
        if (session_status() != PHP_SESSION_ACTIVE){
            session_start();
        }
    }
    public function validarLogin(?string $login, ?string $senha)
    {
        $erros = array();
        if ($login == "") {
            array_push($erros, "O login deve ser prenchido");
        }
        if ($senha == "") {
            array_push($erros, "A senha deve ser preenchida");
        }
        return $erros;
    }
    public function salvarUsuarioSessao(Usuario $usuario)
    {
        $this->iniciarSessao();
        $_SESSION[SESSAO_USUARIO_ID] = $usuario->getId();
        $_SESSION[SESSAO_USUARIO_NOME] = $usuario->getNome();
    }
    public function deslogar()
    {
        $this->iniciarSessao();
        //remover os dados
        session_unset();
        //destruir sessao
        session_destroy();
    }
    public function getNomeUsuariologado()
    {
        $this->iniciarSessao();
        if (isset($_SESSION[SESSAO_USUARIO_NOME])) {
            return $_SESSION[SESSAO_USUARIO_NOME];
        } else {
            return "usuario não autenticado";
        }
    }
    public function log(){
        $this->iniciarSessao();
        if(isset($_SESSION[SESSAO_USUARIO_ID])){
            return true;
        }else {
            return false;
        }
    }
}
