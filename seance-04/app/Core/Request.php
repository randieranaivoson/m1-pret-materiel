<?php
namespace App\Core;

class Request
{
    public function methode(){
        return $_SERVER['REQUEST_METHOD'];
    }

    public function chemin(){
        $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
        return $chemin === '/' ? '/' : rtrim($chemin, '/');
    }

    public function get($cle){
        if(isset($_GET[$cle])) {
            $result = $_GET[$cle];
            return trim($result);
        }
        return '';
    }

    public function post($cle){
        if(isset($_POST[$cle])) {
            $result = $_POST[$cle];
            return trim($result);
        }
        return '';
    }
}