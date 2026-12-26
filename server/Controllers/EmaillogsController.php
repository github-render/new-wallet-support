<?php

namespace Server\Controllers;

use Server\Models\Emaillog;
use Server\Controllers\Base\ApiController;

class EmaillogsController extends ApiController
{

    public function __construct()
    {
        $this->model = new Emaillog;
    }
}
