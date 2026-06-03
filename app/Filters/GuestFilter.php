<?php
namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class GuestFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        if ($session->has('user_id')) {
            $roleMap = [
                'technician' => 'technician',
                'admin'      => 'admin',
            ];

            $accountType = $session->get('account_type');

            if (isset($roleMap[$accountType])) {
                return redirect()->to($roleMap[$accountType]);
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}