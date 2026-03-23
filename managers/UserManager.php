<?php

class UserManager extends AbstractManager{
    
    public function __construct (){
        parent::__construct();
    }
    
    
 public function create(User $user): void
{
    $query = $this->db->prepare(
        "INSERT INTO users (email, first_name, last_name)
         VALUES (:email, :first_name, :last_name)"
    );

    $parameters = [
        "email" => $user->getEmail(),
        "first_name" => $user->getFirstName(),
        "last_name" => $user->getLastName()
    ];

    $query->execute($parameters);

    $id = $this->db->lastInsertId();
    $user->setId($id);
}
    
       public function update(User $user) : void {
        $query = $this->db->prepare("
        UPDATE users
        SET email = :email,
        first_name = :first_name,
        last_name = :last_name
        WHERE id = :id");
        
        $parameters = [
            "email" => $user->getEmail(),
            "first_name" => $user->getFirstName(),
            "last_name" => $user->getLastName(),
            "id" => $user->getId()
        ];
        
        $query->execute($parameters);
    }
    
       public function findOne(int $id) : ?User {
           
       $query = $this->db->prepare("SELECT * FROM users WHERE id=:id");
                                                 
          
            $parameters = ["id" => $id];
          
            $query->execute($parameters);
            $data = $query->fetch(PDO::FETCH_ASSOC);
            if($data){
               $user = new User(
                   $data["email"],
                   $data["first_name"],
                   $data["last_name"]); 
            $user->setId($data["id"]) ;
            return $user;
            }
            return null;
    }  
    
    public function findAll() :array {
       
        $query = $this->db->prepare("SELECT * FROM users");

            $query->execute();
            $datas = $query->fetchALL(PDO::FETCH_ASSOC);
            $users =[];
            foreach($datas as $data )
            {
               $user = new User(
                   $data["email"],
                   $data["first_name"],
                   $data["last_name"]); 
                   
            $user->setId($data["id"]) ;
            $users[] = $user;
            
            }
            return $users;
                
            }
            
            
        
        
        
    }

    
    
    
    
