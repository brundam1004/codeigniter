<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('isLoggedIn') || ! session()->get('user.id')) {
            return redirect()->to(site_url('login'))->with('error', 'Please log in to continue.');
        }

        if (is_array($arguments) && $arguments !== []) {
            $userRole = strtolower((string) session()->get('user.role'));
            if (! in_array($userRole, $arguments, true)) {
                return service('response')->setStatusCode(403)->setBody(
                    '<div style="font-family:Arial;padding:40px;text-align:center;"><h2>Access Denied (403)</h2><p>You do not have permission to view this page.</p><a href="' . site_url('/') . '">Back to home</a></div>'
                );
            }
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
