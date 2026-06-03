<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');


// / systax parameter = $routes->get("/url or parameter", "Controllername::function name")

// FOR GUEST ONLY SESSION FILTER
$routes->group("", ["filter" => "guest"], function($routes){
 // FOR USER LOGIN PAGE
$routes->get("/caedp_otrs_helpdesk", "UserController::index");

// TECHNICIAN REGISTRATION PAGE
$routes->get("caedp_otrs_helpdesk/create", "UserController::techUserRegistration");
$routes->post("caedp_otrs_helpdesk/techRegister", "UserController::techUserStore");

// ADMIN REGISTRATION PAGE
$routes->get("caedp_otrs_helpdesk/create_admin", "UserController::adminPage");
$routes->post("caedp_otrs_helpdesk/adminRegister", "UserController::adminUserStore");

// FOR LOGING IN
$routes->post("caedp_otrs_helpdesk/login", "UserController::login");
});


// OUTSIDE THE GROUP
$routes->get("caedp_otrs_helpdesk/checkSession", "UserController::checkSession"); // ✅ idagdag for check session status

// logout routes
$routes->get("caedp_otrs_helpdesk/logout", "UserController::logout");
// =========================


// Protected — may login required
$routes->group('', ['filter' => 'auth'], function($routes) {
    
    // Technician lang ang pwede
    $routes->group('', ['filter' => 'role:technician'], function($routes) {
        $routes->get('technician', 'TechnicianController::index');
        $routes->get('technician/complete_records', 'TechnicianController::completeRecords');
        $routes->get('technician/filterCompleteRecords', 'TechnicianController::filterCompleteRecords'); // ✅ idagdag
        $routes->get("technician/addNewRecord", "TechnicianController::addRecordView");
        $routes->post("technician/storeNewRecord", "TechnicianController::storeNewRecord");
        $routes->get("technician/complete_report", "TechnicianController::completeReport");

        // javascript filler.js route
        $routes->get('technician/getNames', 'TechnicianController::getNames'); // ✅ idagdag

        // UPDATE COMPLETE REPORT RECORDS
        $routes->post("technician/updateRecord", "TechnicianController::updateRecord");

        // RETRIEVE UPLOAD DATA USING AJAX
		$routes->post('technician/retrieveUploadData', 'TechnicianController::retrieveUploadData');

		// UPLOAD DATA route
		$routes->post("technician/uploadFile", "TechnicianController::uploadFile");

		// COUNT INCIDENT AJAX
		$routes->get("technician/getIncidentCount", "TechnicianController::getIncidentCount");

    });

    // Admin lang ang pwede
    $routes->group('', ['filter' => 'role:admin'], function($routes) {
        $routes->get('admin', 'AdminController::index');
    });

});

// // Protected
// $routes->group('', ['filter' => 'auth'], function($routes) {
//     $routes->get('admin', 'AdminController::index');
//     $routes->get('technician', 'TechnicianController::index');
    
//     // // Admin pages
//     // $routes->get('admin/users', 'AdminController::userList');      // ← dagdag
//     // $routes->get('admin/reports', 'AdminController::reports');     // ← dagdag
    
//     // // Technician pages
//     // $routes->get('technician/tickets', 'TechnicianController::tickets'); // ← dagdag
// });