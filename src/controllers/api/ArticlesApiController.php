<?php

namespace src\controllers\api;

use src\models\Article;
use src\models\User;
use src\exceptions\NotFoundException;
use src\exceptions\UnauthorizedException;
use src\exceptions\ForbiddenException;
use src\exceptions\InvalidArgumentException;
use src\controllers\Controller;
use src\controllers\api\ApiController;

class ArticlesApiController extends ApiController {

    public function all() {
        $articles = Article::findAll();
        $this->view->displayJson(['articles' => $articles]);
    }

    public function view($id) {
        $article = Article::getById($id);
        if($article !== null){
            $this->view->renderHtml('articles/view.php', ['article' => $article]);
        }else{
           throw new NotFoundException();
        }

    }

    public function edit($id) {
        $article = Article::getById($id);
        if ($article === null){
            throw new NotFoundException();
        }

        if (!$this->user) {
            header('WWW-Authenticate: Basic realm="Restricted Area"');
            throw new UnauthorizedException('Необходима авторизация');
        }
        
        if ($this->user->getId() != $article->getAuthorId()) {
            throw new ForbiddenException('Нет доступа');
        }

        try {
            $user = User::getById(7);
            $input = $this->getInputData();
            $articleFromRequest = $input['articles'][0];
            $article->updateFromArray($articleFromRequest, ['size' => 0], $user);
        } 
        catch (InvalidArgumentException $e){
            return;
        }
    }

    public function add() {

        if ($this->user) {
            $user = User::getById(2);
            $input = $this->getInputData();
            $articleFromRequest = $input['articles'][0];
            $article = Article::create($articleFromRequest, ['size' => 0], $user);
            $this->view->displayJson(['result' => 'Article added']);
        }
        else {
            header('WWW-Authenticate: Basic realm="Restricted Area"');
            throw new UnauthorizedException('Необходима авторизация');
        }
    }

    public function delete($id) {
        $article = Article::getById($id);
        if($article === null){
            throw new NotFoundException();
        }
        if (!$this->user) {
            header('WWW-Authenticate: Basic realm="Restricted Area"');
            throw new UnauthorizedException('Необходима авторизация');
        }
        if ($this->user->getId() != $article->getAuthorId()) {
            throw new ForbiddenException('Нет доступа');
        }
        $article->delete();
    }

    public function search() {
        if(empty($_GET['q'])){
            $this->view->renderHtml('articles/search.php');
            return;
        } else {
            $articles = Article::searchByName($_GET['q']);
            $this->view->renderHtml('articles/search.php', ['articles' => $articles]);
        }
    }
}