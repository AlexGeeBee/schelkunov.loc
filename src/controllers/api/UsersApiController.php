<?php

namespace src\controllers\api;


use src\models\Article;
use src\models\User;
use src\models\UsersAuthService;
use src\exceptions\NotFoundException;
use src\exceptions\UnauthorizedException;
use src\exceptions\ForbiddenException;
use src\exceptions\InvalidArgumentException;
use src\controllers\Controller;
use src\controllers\api\ApiController;

class UsersApiController extends ApiController {
    public function user() {
        $user = UsersAuthService::getUserByAuthBasic();
        if ($user) {
            $this->view->displayJson(["user" => $user->getNickname()]);
        }
        else {
            $this->view->displayJson(["user" => "Not authenticated"]);
        }
    }

    public function login() {
        if (!empty($_POST)) {
            try {
                $user = User::login($_POST);
                UsersAuthService::createToken($user);
                $this->view->displayJson(['user' => $user->getNickname()]);
            }
            catch (InvalidArgumentException $e) {
                $this->view->displayJson(["user" => "Not authenticated", "error" => $e]);
            }
        }
    }
}