<?php

class User {
    public $id;
    public $name;
    public $email;
    public $password;
    public $created_at;

    public function __construct($id, $name, $email, $password, $created_at) {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
        $this->created_at = $created_at;
    }

    public static function isValidEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    public static function isValidPassword($password) {
        return strlen($password) >= 6;
    }
}
