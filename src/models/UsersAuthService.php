<?php

namespace src\models;
use src\models\User;

class UsersAuthService {

    public static function createToken(User $user) {
        $token = $user->getId() . ':' . $user->getAuthToken();
        setcookie('token', $token, 0, '/', '', false, true);
    }

    public static function getUserByToken(): ?User {
        $token = $_COOKIE['token'] ?? '';
        if (empty($token)) {
            return null;
        }
        [$userId, $authToken] = explode(':', $token, 2);

        $user = User::getById((int) $userId);

        if( $user === null) {
            return null;
        }

        if($user->getAuthToken() !== $authToken){
            return null;
        }

        return $user;
    }
    
    public static function getUserByAuthBasic(): ?User {
        $login = $_SERVER['PHP_AUTH_USER'] ?? null;
        $password = $_SERVER['PHP_AUTH_PW'] ?? null;

        if ($login & $password) {
            $user = User::findOneByColumn('nickname', $login);

            if ($user) {
                if (password_verify($password, $user->getPasswordHash())) {
                    return $user;
                }
            }
        }
        
        return null;
    }
}