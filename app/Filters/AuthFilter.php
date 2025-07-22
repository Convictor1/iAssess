<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        if (!$session->get('logged_in')) {
            // Check if this is an AJAX request
            if (
                $request->getHeaderLine('X-Requested-With') === 'XMLHttpRequest' ||
                $request->getHeaderLine('Accept') === 'application/json'
            ) {
                return service('response')->setStatusCode(401)->setJSON([
                    'success' => false,
                    'message' => 'Authentication required. Please log in.',
                    'redirect' => base_url('auth/login')
                ]);
            }

            return redirect()->to(base_url('auth/login'))->with('error', 'Please log in to access this page.');
        }

        // Session timeout check (30 minutes of inactivity)
        $sessionTimeout = 1800; // 30 minutes in seconds
        $lastActivity = $session->get('last_activity');

        if ($lastActivity && (time() - $lastActivity > $sessionTimeout)) {
            // Session has expired due to inactivity
            $session->destroy();

            // Clear session cookies
            if (isset($_COOKIE[session_name()])) {
                setcookie(session_name(), '', time() - 3600, '/');
            }

            if (
                $request->getHeaderLine('X-Requested-With') === 'XMLHttpRequest' ||
                $request->getHeaderLine('Accept') === 'application/json'
            ) {
                return service('response')->setStatusCode(401)->setJSON([
                    'success' => false,
                    'message' => 'Your session has expired due to inactivity. Please log in again.',
                    'redirect' => base_url('auth/login'),
                    'timeout' => true
                ]);
            }

            return redirect()->to(base_url('auth/login'))
                ->with('error', 'Your session has expired due to inactivity. Please log in again.');
        }

        // Update last activity timestamp
        $session->set('last_activity', time());
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No action needed after request
    }
}
