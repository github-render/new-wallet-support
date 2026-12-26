<?php

namespace Server\Controllers;

use Server\Models\Cookie;
use Server\Controllers\Base\ApiController;

class CookiesController extends ApiController
{

    public function __construct()
    {
        $this->model = new Cookie;
    }
}