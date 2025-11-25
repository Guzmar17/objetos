<?php
class User {
    
    public $id;
    public $username;
    public $name;
    public $surname;
    public $nif;
    public $age;

   
    public function __construct($id, $username, $name, $surname, $nif, $age) {
        $this->id = $id;
        $this->username = $username;
        $this->name = $name;
        $this->surname = $surname;
        $this->nif = $nif;
        $this->age = $age;
    }

    
    public function toString() {
        return "ID: " . $this->id . 
               ", Username: " . $this->username . 
               ", Nom: " . $this->name . 
               ", Cognom: " . $this->surname . 
               ", NIF: " . $this->nif . 
               ", Edat: " . $this->age;
    }
}
?>