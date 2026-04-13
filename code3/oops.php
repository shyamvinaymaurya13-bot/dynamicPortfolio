<?php
    class User{
        public $name;
        public $email;

        public function login(){

        echo "The user logged in ";
        }
    }
    $user1 = new User();

    $user1->name = 'shyam';
    $user1->email = 's@gamil.com';

    print_r($user1);
?>