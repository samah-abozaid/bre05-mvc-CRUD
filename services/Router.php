<?php

class Router {
    
    private UserController $uc;
    
    public function __construct()
    {
        $this->uc = new UserController();
    }
    
    public function handleRequest(array $get) : void
    {
        if (isset($get["route"])) 
        {
            if ($get["route"] === "show_user") 
            {
                $this->uc->show();
            } 
            else if ($get["route"] === "create_user") 
            {
                $this->uc->create();
            } 
            else if ($get["route"] === "check_create_user") 
            {
                $this->uc->checkCreate();
            } 
            else if ($get["route"] === "update_user" && isset($get["user_id"])) 
            {
                $this->uc->update($get["user_id"]);
            } 
            else if ($get["route"] === "check_update_user" && isset($get["user_id"])) 
            {
                $this->uc->checkUpdate($get["user_id"]);
            } 
            else if ($get["route"] === "delete_user") 
            {
                $this->uc->delete();
            } 
            else 
            {
                $this->uc->list();
            }
        } 
        else 
        {
            $this->uc->list();
        }
    }
}