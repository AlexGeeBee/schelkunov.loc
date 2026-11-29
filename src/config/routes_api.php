<?php

return [
    '~^articles$~' => [\src\controllers\api\ArticlesApiController::class,'GET' => 'all', 'POST' => 'add'],
    '~^article/(\d+)$~' => [\src\controllers\api\ArticlesApiController::class,'GET' => 'view', 'DELETE' => 'delete', 'PATCH' => 'edit'],
    '~^user/login$~' => [\src\controllers\api\UsersApiController::class,'POST' => 'login'],
];