===========================================================
= setup for ci4 session expire duration                   =
= - app/Config/Session.php                                =
= - public int $expiration = 7200; // ← 2 hours (default) =
= - // 30 minutes                                         =
= - public int $expiration = 1800;                        =
=                                                         =
= - // 1 hour                                             =
= - public int $expiration = 3600;                        =
=                                                         =
= - // 8 hours                                            =
= - public int $expiration = 28800;                       =
=                                                         =
= - // 0 = until browser closes                           =
= - public int $expiration = 0;                           =
===========================================================

===========================================================
Important: check the timezone issue                       =
- app/Config/App.php                                      = 
- find (public string $appTimezone = 'UTC';)              =
- change (public string $appTimezone = 'Asia/Manila';)    =
===========================================================

1. add php file in App->filters folder
	a. AutFilter.php
	b. GuestFilter.php
	c. RoleFilter.php

then create group for filter and role
"

// FOR GUEST ONLY SESSION FILTER
$routes->group("", ["filter" => "guest"], function($routes){
 // FOR USER LOGIN PAGE
$routes->get("/user", "UserController::index");

// TECHNICIAN REGISTRATION PAGE
$routes->get("user/create", "UserController::techUserRegistration");
$routes->post("user/techRegister", "UserController::techUserStore");

// ADMIN REGISTRATION PAGE
$routes->get("user/create_admin", "UserController::adminPage");
$routes->post("user/adminRegister", "UserController::adminUserStore");

// FOR LOGING IN
$routes->post("user/login", "UserController::login");

});


// logout routes
$routes->get("user/logout", "UserController::logout");

$routes->get("user/checkSession", "UserController::checkSession"); // ✅ idagdag for check session status

// Protected — may login required
$routes->group('', ['filter' => 'auth'], function($routes) {
    
    // Technician lang ang pwede
    $routes->group('', ['filter' => 'role:technician'], function($routes) {
        $routes->get('technician', 'TechnicianController::index');
    });

    // Admin lang ang pwede
    $routes->group('', ['filter' => 'role:admin'], function($routes) {
        $routes->get('admin', 'AdminController::index');
    });

});
"

2. paste this or edit this on App->config->filters.php
"
public array $aliases = [
        'csrf'          => CSRF::class,
        'toolbar'       => DebugToolbar::class,
        'honeypot'      => Honeypot::class,
        'invalidchars'  => InvalidChars::class,
        'secureheaders' => SecureHeaders::class,
        'cors'          => Cors::class,
        'forcehttps'    => ForceHTTPS::class,
        'pagecache'     => PageCache::class,
        'performance'   => PerformanceMetrics::class,
        'role'          => \App\Filters\RoleFilter::class, // ✅ idagdag
        'auth'          => \App\Filters\AuthFilter::class, //manual adding for authentication of session
        'guest'         => \App\Filters\GuestFilter::class, //manual adding for authentication of session
    ];
 "

 3. for url edit this from
  public string $indexPage = 'index.php'; to ->
    public string $indexPage = ''; //change this to remove the index.php in url

4. for including shortLin.php
    -Ganito na lang ilagay sa app/Helpers/ShortLink_helper.php:
    -Tapos i-load sa __construct() ng TechnicianController:

5. for pagination bootstrap style
 - Kailangan pa ring i-register ang template sa app/Config/Pager.php! 😊
 - Buksan ang app/Config/Pager.php — hanapin ang $templates:

 "
public array $templates = [
    'default_full'   => 'CodeIgniter\Pager\Views\default_full',
    'default_simple' => 'CodeIgniter\Pager\Views\default_simple',
    'default_head'   => 'CodeIgniter\Pager\Views\default_head',
    // ✅ idagdag ito
    'bootstrap_pagination' => 'App\Views\Pager\bootstrap_pagination',
];
 "
  - 2. Siguraduhin na nandoon ang file:
  - app/Views/Pager/bootstrap_pagination.php ✅

6. add this create a file app/Views/Pager/bootstrap_pagination.php ✅
"
<?php $pager->setSurroundCount(2) ?>

<ul class="pagination justify-content-end">

    <li class="page-item <?= $pager->hasPreviousPage() ? '' : 'disabled' ?>">
        <a class="page-link" href="<?= $pager->getPreviousPageURI() ?>">Previous</a>
    </li>

    <?php foreach ($pager->links() as $link): ?>
    <li class="page-item <?= $link['active'] ? 'active' : '' ?>">
        <a class="page-link" href="<?= $link['uri'] ?>">
            <?= $link['title'] ?>
        </a>
    </li>
    <?php endforeach ?>

    <li class="page-item <?= $pager->hasNextPage() ? '' : 'disabled' ?>">
        <a class="page-link" href="<?= $pager->getNextPageURI() ?>">Next</a>
    </li>

</ul>
"

- Tapos i-register sa app/Config/Pager.php at gamitin sa View:


Notes
Ang totoo — ang OOP sa manual PHP mo ay ginagaya lang ang ginagawa ng Framework internally. Kaya pagdating sa CI4:

Model = kapalit ng mga classes mo
Controller = kapalit ng mga controllers mo
Filter = kapalit ng session checks
Helper = kapalit ng mga include files

Ginawa ng CI4 ang lahat ng repetitive work para sa iyo — ikaw na lang mag-focus sa business logic ng project! 💪😊
