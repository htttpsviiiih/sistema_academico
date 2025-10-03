<?php
require_once(__DIR__ . "/../model/Usuario.php");
require_once(__DIR__ . "/../util/config.php");


    class LoginService{
        public function validarLogin(?string $login, ?string $senha){
            $erros = array();
            if ($login == "") {
                array_push($erros, "O login deve ser prenchido");
            }
            if ($senha == "") {
                  array_push($erros, "A senha deve ser preenchida");
            }
            return $erros;
        }
        public function salvarUsuarioSessao(Usuario $usuario){
            session_start();
            $_SESSION [SESSAO_USUARIO_ID] = $usuario->getId();
            $_SESSION [SESSAO_USUARIO_NOME] = $usuario->getNome();
        }
    }