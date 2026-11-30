<?php
declare(strict_types=1);

if (PHP_SAPI === 'cli-server') {
    $reqFile = __DIR__ . rawurldecode((string)(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'));
    if (is_file($reqFile) && realpath($reqFile) !== realpath(__FILE__)) {
        return false;
    }
}

require __DIR__ . '/config/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
}

require __DIR__ . '/app/Core/helpers.php';

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (str_starts_with($class, $prefix)) {
        $file = __DIR__ . '/app/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
        if (is_file($file)) {
            require $file;
        }
    }
});

$router = new App\Core\Router();

// Public & SEO Routes
$router->get('/', [App\Controllers\HomeController::class, 'index']);
$router->get('/services', [App\Controllers\HomeController::class, 'services']);
$router->get('/services/{slug}', [App\Controllers\HomeController::class, 'serviceDetail']);
$router->get('/shop', [App\Controllers\ShopController::class, 'index']);
$router->get('/insurance', [App\Controllers\HomeController::class, 'insurance']);
$router->get('/villas', [App\Controllers\HomeController::class, 'villas']);
$router->get('/villas/{slug}', [App\Controllers\HomeController::class, 'villaDetail']);
$router->get('/financing', [App\Controllers\HomeController::class, 'financing']);
$router->get('/sitemap.xml', [App\Controllers\HomeController::class, 'sitemap']);

// Commerce & Booking Actions
$router->post('/shop/checkout', [App\Controllers\ShopController::class, 'checkout']);
$router->post('/insurance/enroll', [App\Controllers\ShopController::class, 'enrollInsurance']);
$router->post('/villas/book', [App\Controllers\ShopController::class, 'bookVilla']);

// 3-Page Enterprise Authentication Flow
$router->get('/login', [App\Controllers\AuthController::class, 'step1Role']);
$router->get('/login/gateway', [App\Controllers\AuthController::class, 'step2Domain']);
$router->get('/login/auth', [App\Controllers\AuthController::class, 'step3Auth']);
$router->post('/login', [App\Controllers\AuthController::class, 'login']);
$router->get('/register', [App\Controllers\AuthController::class, 'showRegister']);
$router->post('/register', [App\Controllers\AuthController::class, 'register']);
$router->post('/logout', [App\Controllers\AuthController::class, 'logout']);

// Customer Portals (Standard vs strictly PIN-gated VIP + Verification Camera)
$router->get('/portal', [App\Controllers\PortalController::class, 'index']);
$router->get('/portal/vip', [App\Controllers\PortalController::class, 'vip']);
$router->post('/portal/verify-attendance', [App\Controllers\PortalController::class, 'verifyAttendance']);

// Dedicated Internal Operations Chat & Admin Reminders Page (Employee & Admin Only)
$router->get('/chat', [App\Controllers\ChatController::class, 'index']);
$router->post('/chat/send', [App\Controllers\ChatController::class, 'send']);
$router->get('/chat/poll', [App\Controllers\ChatController::class, 'poll']);

// Employee Console (Live Webcam Camera Attendance, Schedule, Jobs & Chat)
$router->get('/employee', [App\Controllers\EmployeeController::class, 'index']);
$router->post('/employee/attendance', [App\Controllers\EmployeeController::class, 'submitAttendance']);
$router->post('/employee/job-update', [App\Controllers\EmployeeController::class, 'updateJob']);
$router->post('/employee/chat-send', [App\Controllers\EmployeeController::class, 'sendChat']);
$router->get('/employee/chat-poll', [App\Controllers\EmployeeController::class, 'pollChat']);

// Executive Admin Console (Chat + Dispatch, Camera Audit, Direct Gmail Letter, VIP PINs)
$router->get('/admin', [App\Controllers\AdminController::class, 'index']);
$router->post('/admin/assign-order', [App\Controllers\AdminController::class, 'assignOrder']);
$router->post('/admin/chat-assign', [App\Controllers\AdminController::class, 'chatAssign']);
$router->post('/admin/attendance-verify', [App\Controllers\AdminController::class, 'verifyAttendance']);
$router->post('/admin/save-smtp', [App\Controllers\AdminController::class, 'saveSmtp']);
$router->post('/admin/send-gmail', [App\Controllers\AdminController::class, 'sendGmail']);
$router->post('/admin/grant-vip', [App\Controllers\AdminController::class, 'grantVip']);
$router->post('/admin/user-update', [App\Controllers\AdminController::class, 'updateUser']);

// Path Resolution (Subfolder XAMPP & Root Safe)
$rawRoute = $_GET['__route'] ?? $_GET['r'] ?? '';
if (is_string($rawRoute) && $rawRoute !== '') {
    $routePath = '/' . ltrim(rawurldecode($rawRoute), '/');
} else {
    $uriPath = rawurldecode((string)(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'));
    if (BASE_URL !== '' && stripos($uriPath, BASE_URL) === 0) {
        $uriPath = substr($uriPath, strlen(BASE_URL)) ?: '/';
    }
    $routePath = '/' . ltrim($uriPath, '/');
}

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $routePath);
