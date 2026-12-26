<?php

namespace Server\Controllers;

use Server\Models\Faq;
use Server\Models\Post;
use Server\Models\Link;
use Server\Models\Page;
use Server\Models\Plan;
use Server\Models\User;
use Server\Models\News;
use Server\Models\Image;
use Server\Models\Staff;
use Server\Models\Admin;
use Server\Models\Wallet;
use Server\Models\Review;
use Server\Models\Payout;
use Server\Models\Setting;
use Server\Models\Emaillog;
use Server\Models\Direction;
use Server\Models\Categorie;
use Server\Models\Collection;
use Server\Models\Strategie;
use Server\Models\Building;
use Slim\Exception\HttpNotFoundException;

use Server\Services\Mailer;
use Server\Services\Renderer;

use Illuminate\Pagination\Paginator;
use Intervention\Image\ImageManager;

class CmsController
{
    public $data = [
        'status' => "200",
        'message' => '',
        'errors' => [],
        'data' => [],
    ];


    public function renderUser($request, $response)
    {
        $settings = Setting::current();

        $data = Renderer::render('user.html', ['CHAT_CODE' => $settings->chat_code,'LINK_TITLE' => $settings->link_title,'LINK_DESCRIPTION' => $settings->link_description,'API_HTTPS' => $settings->api_https]);

        $response->getBody()->write($data);

        return $response;
    }

    public function renderAdmin($request, $response)
    {
        $settings = Setting::current();

        $data = Renderer::render('admin.html', ['CHAT_CODE' => $settings->chat_code,'LINK_TITLE' => $settings->link_title,'LINK_DESCRIPTION' => $settings->link_description]);
        
        $response->getBody()->write($data);

        return $response;
    }

    public function renderGuest($request, $response)
    {
        $settings = Setting::current();

        $contact_email = $settings->contact_email ?: "info@" . str_replace(["https://", "http://"], "", node_env("NODE_DOMAIN", "localhost"));

        $data = Renderer::render('guest.html', ['CHAT_CODE' => $settings->chat_code,'LINK_TITLE' => $settings->link_title,'LINK_DESCRIPTION' => $settings->link_description,'CONTACT_EMAIL' => $contact_email,'API_HTTPS' => $settings->api_https]);

        $response->getBody()->write($data);

        return $response;
    }


    public function sendEmail($request, $response)
    {
        $body = $request->getParsedBody();

        $from = $body['from'] ?? NULL;

        $password = $body['password'] ?? NULL;

        $smtp_server = $body['smtp_server'] ?? NULL;

        $sent = Mailer::mail([$body['to']], $body['body'], $body['subject'], $from, $password, $smtp_server);

        Emaillog::record($request, $body['to'] ?? '', 'contact', $sent);

        if (!$sent) {
            $this->data['errors'] = ['failed to send'];

            $response->getBody()->write(json_encode($this->data));

            return $response->withHeader('Content-Type', 'application/json');
        }

        $this->data['message'] = 'Sent';
        $response->getBody()->write(json_encode($this->data));
        return $response->withHeader('Content-Type', 'application/json');
    }

    
    public function generalEmail($request, $response)
    {
        $body = $request->getParsedBody();

        $from = $body['from'] ?? NULL;

        $password = $body['password'] ?? NULL;

        $smtp_server = $body['smtp_server'] ?? NULL;

        $emails = User::pluck('email')->toArray();

        $sent = Mailer::mail($emails, $body['body'], $body['subject'], $from, $password, $smtp_server);

        Emaillog::record($request, $emails, 'admin', $sent);

        if (!$sent) {
            $this->data['errors'] = ['failed to send'];

            $response->getBody()->write(json_encode($this->data));

            return $response->withHeader('Content-Type', 'application/json');
        }

        $this->data['message'] = 'Sent';
        $response->getBody()->write(json_encode($this->data));
        return $response->withHeader('Content-Type', 'application/json');
    }

    public function robots($request, $response)
    {
        $settings = Setting::current();

        $data = "";

        if ($settings->robots == "blocked") {
            $data = "User-agent: *\nDisallow: /\n";
        }

        $response->getBody()->write($data);

        return $response->withHeader('Content-Type', 'text/plain');
    }

    public function notFound($request, $response)
    {
        throw new HttpNotFoundException($request);
    }

    public function graph($request, $response)
    {
        $data = [];


        $data['admin'] = (new Admin)->getAuthState();



        Paginator::currentPathResolver(function () {
            return "/api/users/auth/status";
        });

        $data['user'] = (new User)->getAuthState();




        Paginator::currentPathResolver(function () {
            return "/api/wallets";
        });

        $data['wallets'] = (new Wallet)->apiList()['data'];



        Paginator::currentPathResolver(function () { 
            return "/api/settings";
        });

        $data['settings'] = (new Setting)->apiList()['data'];



        Paginator::currentPathResolver(function () {
            return "/api/links";
        });

        $data['links'] = (new Link)->apiList()['data'];




        Paginator::currentPathResolver(function () {
            return "/api/pages";
        });

        $data['pages'] = (new Page)->apiList()['data'];




        Paginator::currentPathResolver(function () {
            return "/api/faqs";
        });

        $data['faqs'] = (new Faq)->apiList()['data'];



        Paginator::currentPathResolver(function () {
            return "/api/plans";
        });

        $data['plans'] = (new Plan)->apiList()['data'];





        Paginator::currentPathResolver(function () {
            return "/api/news";
        });

        $data['news'] = (new News)->apiList()['data'];



        Paginator::currentPathResolver(function () {
            return "/api/payouts";
        });

        $data['payouts'] = (new Payout)->apiList()['data'];



        Paginator::currentPathResolver(function () {
            return "/api/images";
        });

        $data['images'] = (new Image)->apiList()['data'];




        Paginator::currentPathResolver(function () {
            return "/api/reviews";
        });

        $data['reviews'] = (new Review)->apiList()['data'];



        Paginator::currentPathResolver(function () {
            return "/api/directions";
        });

        $data['directions'] = (new Direction)->apiList()['data'];



        $has_trading = node_env("NODE_TRADING");
        if ($has_trading === "yes") {

            Paginator::currentPathResolver(function () {
                return "/api/posts";
            });

            $data['posts'] = (new Post)->apiList()['data'];

        }



        $has_nft = node_env("NODE_NFT");
        if ($has_nft === "yes") {

            Paginator::currentPathResolver(function () {
                return "/api/categories";
            });

            $data['categories'] = (new Categorie)->apiList()['data'];

        }






        if (node_env("NODE_REAL") === "yes") {

            Paginator::currentPathResolver(function () {
                return "/api/buildings";
            });

            $data['buildings'] = (new Building)->apiList()['data'];

        }



        Paginator::currentPathResolver(function () {
            return "/api/staffs";
        });

        $data['staffs'] = (new Staff)->apiList()['data'];



        $response->getBody()->write(json_encode($data));

        return $response->withHeader('Content-Type', 'application/json');
    }

























}