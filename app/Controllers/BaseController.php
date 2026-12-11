<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use Throwable;

abstract class BaseController extends Controller
{
    protected $helpers = ['url', 'form', 'text'];
    protected $session;
    protected array $navCategories = [];
    protected ?array $currentUser = null;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger): void
    {
        parent::initController($request, $response, $logger);
        $this->session = service('session');

        $user = $this->session->get('user');
        if ($this->session->get('isLoggedIn') && is_array($user) && ! empty($user['id'])) {
            $this->currentUser = $user;
        }

        try {
            $this->navCategories = db_connect()->table('categories')->orderBy('id', 'ASC')->get()->getResultArray();
        } catch (Throwable $e) {
            $this->navCategories = [];
        }
    }

    protected function render(string $view, array $data = []): string
    {
        return view($view, array_merge([
            'navCategories' => $this->navCategories,
            'currentUser'   => $this->currentUser,
        ], $data));
    }
}
