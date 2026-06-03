<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

// call the model for registration
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundExceptions;

class UserController extends BaseController
{


protected $userModel;

// for security in update
public function __construct(){
 helper("form");
 $this->userModel = new UserModel();
 $this->session = session();
}

public function index()
{
    return view("caedp_otrs_helpdesk/login");
}


public function login(){
$loginModel = new UserModel();

// Get the posted username and password
$emailLog = $this->request->getPOST("emailLog");
$passLog = $this->request->getPOST("passLog");

// ✅ Idagdag ang domain (same as manual PHP mo)
$emailLog = trim($emailLog) . "@comappt.gov.ph";

// Find user by email
$email = $loginModel->where("email", $emailLog)->first();

if (!$email) {
	// No account found
	return redirect()->back()->with("error", "No Account Yet");
}

if (password_verify($passLog, $email["password"]) && strcmp($emailLog, $email["email"]) === 0) {
	// ✅ Set all session data (same as manual PHP mo)
    session()->set([
        "user_id"      => $email["user_id"],
        "email"        => $email["email"],
        "last_name"    => $email["last_name"],
        "first_name"   => $email["first_name"],
        "contact"      => $email["contact"],
        "account_type" => $email["account_type"],
        "logged_in"    => true,
    ]);

     // ✅ roleMap redirect (same logic mo sa manual PHP)
    $roleMap = [
        "technician" => "technician",
        "admin"      => "admin",
    ];

    $redirect = $roleMap[$email["account_type"]] ?? "email";
    return redirect()->to($redirect);
}else{
 // Wrong password
    return redirect()->back()->with("error", "Wrong password or check the case sensitivity of your email");
}

}

public function techUserRegistration(){
return view("caedp_otrs_helpdesk/register");
}

public function techUserStore(){
$insertUser = new UserModel();

// check email is exist
$reg_email = trim($this->request->getPOST("reg_email")) . "@comappt.gov.ph";
$reg_email_exist = $insertUser->where("email", $reg_email)->first();

$contact = $this->request->getPOST("contact");
$contact_exist = $insertUser->where("contact", $contact)->first();

if ($reg_email_exist) {
	return redirect()->to(base_url("user/create"))->with("error", "Email already exist");
}

if ($contact_exist) {
	return redirect()->to(base_url("user/create"))->with("error", "Contact already exist");
}

$email = trim($this->request->getPOST("reg_email")) . "@comappt.gov.ph";
$account_type = "technician";

// encrypt password
$password = $this->request->getPOST("reg_pass");
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

$data = array(
"last_name" => $this->request->getPOST("reg_lname"),
"first_name" => $this->request->getPOST("reg_fname"),
"email" => $email,
"password" => $hashedPassword,
"contact" => $this->request->getPOST("contact"),
"account_type" => $account_type
	);

$insertUser->insert($data);

return redirect()->to(base_url("caedp_otrs_helpdesk/create"))->with("success", "Success Registered");
}


// FOR ADMIN PAGE
public function adminPage(){
return view("caedp_otrs_helpdesk/admin_register");
}


// STORE ADMIN REGISTERED
public function adminUserStore(){

$insertUser = new UserModel();

// check email is exist
$reg_email = trim($this->request->getPOST("reg_email")) . "@comappt.gov.ph";
$reg_email_exist = $insertUser->where("email", $reg_email)->first();

$contact = $this->request->getPOST("contact");
$contact_exist = $insertUser->where("contact", $contact)->first();

if ($reg_email_exist) {
	return redirect()->to(base_url("user/create_admin"))->with("error", "Email already exist");
}

if ($contact_exist) {
	return redirect()->to(base_url("user/create_admin"))->with("error", "Contact already exist");
}

$email = trim($this->request->getPOST("reg_email")) . "@comappt.gov.ph";
$account_type = "admin";

// encrypt password
$password = $this->request->getPOST("reg_pass");
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

$data = array(
"last_name" => $this->request->getPOST("reg_lname"),
"first_name" => $this->request->getPOST("reg_fname"),
"email" => $email,
"password" => $hashedPassword,
"contact" => $this->request->getPOST("contact"),
"account_type" => $account_type
	);

$insertUser->insert($data);

return redirect()->to(base_url("caedp_otrs_helpdesk/create_admin"))->with("success", "Success Registered");

}


public function logout(){
$session = session();
$session->destroy();
return redirect()->to(base_url("caedp_otrs_helpdesk"));
}

// function to check the session if still active
public function checkSession(){
if(session()->has('user_id')){
return $this->response->setJSON(['status' => 'active']);
}
return $this->response->setJSON(['status' => 'expired']);
}

}

