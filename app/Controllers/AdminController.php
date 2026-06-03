<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

// call the model for registration
use App\Models\UserModel;
use App\Models\EdpLogsModel;
use CodeIgniter\Exceptions\PageNotFoundExceptions;

class AdminController extends BaseController
{

protected $UserModel;
 protected $EdpLogsModel;

// for security in update
public function __construct(){
 helper("form");
 $this->userModel = new UserModel();
 $this->EdpLogsModel = new EdpLogsModel();
 $this->session = session();
}

    public function index()
    {
       return view("admin/index");
    }
}
