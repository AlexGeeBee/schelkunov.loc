<?php

namespace src\controllers\api;

use src\models\Article;
use src\models\User;
use src\models\UsersAuthService;
use src\exceptions\NotFoundException;
use src\exceptions\UnauthorizedException;
use src\exceptions\InvalidArgumentException;
use src\controllers\Controller;

class ApiController extends Controller {
    public function __construct() {
        parent::__construct();
        $this->user = UsersAuthService::getUserByAuthBasic();
    }
}