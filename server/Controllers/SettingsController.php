<?php

namespace Server\Controllers;

use Server\Models\Setting;
use Server\Controllers\Base\ApiController;

class SettingsController extends ApiController
{

    public $data = [
        'status' => "200",
        'message' => '',
        'errors' => [],
        'data' => [],
    ];

    public function __construct()
    {
        $this->model = new Setting;
    }


    public function api($request, $response)
    {

        $settings = Setting::current();

        $body = $request->getParsedBody();

        if (isset($body['api_wss'])) {
            $settings->update(['api_wss' => $body['api_wss']]);   
        }

        if (isset($body['api_https'])) {
            $settings->update(['api_https' => $body['api_https']]);   
        }

        $this->data['data'] = (new Setting)->apiList()['data'];

        $this->data['message'] = "Updated";

        $response->getBody()->write(json_encode($this->data));

        return $response->withHeader('Content-Type', 'application/json');
    }




    public function menu($request, $response)
    {

        $settings = Setting::current();

        $body = $request->getParsedBody();

        $settings->menu = json_encode($body);

        $settings->save();

        $this->data['data'] = (new Setting)->apiList()['data'];

        $this->data['message'] = "Updated";

        $response->getBody()->write(json_encode($this->data));

        return $response->withHeader('Content-Type', 'application/json');
    }


    public function homepage($request, $response)
    {

        $settings = Setting::current();

        $body = $request->getParsedBody();

        $settings->homepage = json_encode($body);

        $settings->save();

        $this->data['data'] = (new Setting)->apiList()['data'];

        $this->data['message'] = "Updated";

        $response->getBody()->write(json_encode($this->data));

        return $response->withHeader('Content-Type', 'application/json');
    }


    public function tradeable($request, $response)
    {

        $settings = Setting::current();

        $body = $request->getParsedBody();

        $settings->tradeable = json_encode($body);

        $settings->save();

        $this->data['data'] = (new Setting)->apiList()['data'];

        $this->data['message'] = "Updated";

        $response->getBody()->write(json_encode($this->data));

        return $response->withHeader('Content-Type', 'application/json');
    }

    public function currencies($request, $response)
    {

        $settings = Setting::current();

        $body = $request->getParsedBody();

        $settings->currencies = json_encode($body);

        $settings->save();

        $this->data['data'] = (new Setting)->apiList()['data'];

        $this->data['message'] = "Updated";

        $response->getBody()->write(json_encode($this->data));

        return $response->withHeader('Content-Type', 'application/json');
    }


    public function registration($request, $response)
    {

        $settings = Setting::current();

        $body = $request->getParsedBody();

        $settings->registration = json_encode($body);

        $settings->save();

        $this->data['data'] = (new Setting)->apiList()['data'];

        $this->data['message'] = "Updated";

        $response->getBody()->write(json_encode($this->data));

        return $response->withHeader('Content-Type', 'application/json');
    }


    public function withdrawalMethods($request, $response)
    {

        $settings = Setting::current();

        $body = $request->getParsedBody();

        $settings->withdrawal_methods = json_encode($body);

        $settings->save();

        $this->data['data'] = (new Setting)->apiList()['data'];

        $this->data['message'] = "Updated";

        $response->getBody()->write(json_encode($this->data));

        return $response->withHeader('Content-Type', 'application/json');
    }




}