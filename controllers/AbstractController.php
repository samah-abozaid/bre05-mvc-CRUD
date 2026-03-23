<?php

class AbstractController{
    
    
    protected function render (string $route , array $data):void{
        require "./templates/layout.phtml";
        
    }
    
    protected function redirect(string $route){
        header("location:$route");
    }
}