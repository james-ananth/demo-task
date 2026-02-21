<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\users;

class Customers extends BaseController
{
    protected $users;

    public function __construct()
    {
        $this->users = new users();
    }

    public function index()
    {
        $data['customers'] = $this->users->getCustomers();
        return view('customer_view', $data);
    }

    public function search()
    {
        try {
            $keyword = $this->request->getVar('keyword');
            $result = $this->users->searchCustomers($keyword);
            return $this->response->setJSON($result);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(ResponseInterface::HTTP_INTERNAL_SERVER_ERROR)
                ->setJSON(['error' => $e->getMessage()]);
        }
    }
}
