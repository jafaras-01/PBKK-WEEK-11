<?php

namespace App\Filters;

use App\Services\AuthSession;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $authSession = new AuthSession();
        $user        = $authSession->currentUser();
        $isApi       = str_starts_with(trim($request->getPath(), '/'), 'api/');

        if ($user === null) {
            if ($isApi) {
                return service('response')
                    ->setStatusCode(401)
                    ->setJSON(['message' => 'Unauthorized: silakan login terlebih dahulu.']);
            }

            return redirect()->to('/login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        if (is_array($arguments) && $arguments !== [] && ! in_array($user['role'], $arguments, true)) {
            if ($isApi) {
                return service('response')
                    ->setStatusCode(403)
                    ->setJSON(['message' => 'Forbidden: role Anda tidak memiliki akses.']);
            }

            return redirect()
                ->to($authSession->homePathForRole($user['role']))
                ->with('error', 'Anda tidak memiliki izin untuk membuka halaman tersebut.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No post-processing needed
    }
}
