<?php
namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $accountType = session()->get('account_type');

        if (!in_array($accountType, $arguments)) {
            return redirect()->to(base_url('caedp_otrs_helpdesk/logout'));
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}