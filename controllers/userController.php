<?php

class UserController extends AbstractController {
    
    private UserManager $um;
    
    public function __construct() {
        $this->um = new UserManager();
    }
    
    public function show() : void {
        $this->render("users/show.phtml", []);
    }
    
    public function create() : void {
        $this->render("users/create.phtml", []);
    }
    
    public function checkCreate() : void {
        if (isset($_POST["email"], $_POST["first-name"], $_POST["last-name"])) {
            
            $email = htmlspecialchars($_POST["email"]);
            $firstName = htmlspecialchars($_POST["first-name"]);
            $lastName = htmlspecialchars($_POST["last-name"]);
            
            $regexEmail = "/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/";
            
            if (preg_match($regexEmail, $email)
                && !empty(trim($firstName))
                && !empty(trim($lastName))
            ) {
                $user = new User($email, $firstName, $lastName);
                $this->um->create($user);
                $this->redirect("index.php");
            } else {
                // TODO : gestion d'erreur
                $this->redirect("index.php?route=create_user");
            }
        }
        
        return;
    }
    
  public function update(int $id): void
{
    $user = $this->um->findOne($id);

    $this->render("users/update.phtml", [
        "user" => $user
    ]);
}
    public function checkUpdate(int $id) : void {
        if (isset($_POST["email"], $_POST["first-name"], $_POST["last-name"])) {
            
            $email = htmlspecialchars($_POST["email"]);
            $firstName = htmlspecialchars($_POST["first-name"]);
            $lastName = htmlspecialchars($_POST["last-name"]);
            
            $regexEmail = "/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/";
            
            if (preg_match($regexEmail, $email)
                && !empty(trim($firstName))
                && !empty(trim($lastName))
            ) {
                $user = new User($email, $firstName, $lastName);
                $user->setId($id);
                $this->um->update($user);
                $this->redirect("index.php");
            } else {
                // TODO : gestion d'erreur
                $this->redirect("index.php?route=update_user");
            }
        }
        
        return;
        
        
        return;
    }
    
    public function list() : void {
        $this->render("users/list.phtml", ["users" => $this->um->findAll()]);
    }
    
    public function delete() : void {
        return;
    }
    
}