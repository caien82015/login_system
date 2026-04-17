<?php

// 1. Interface
interface AccessStrategy {
    public function canAccess($user);
}

// 2. Admin Only
class AdminOnlyStrategy implements AccessStrategy {
    public function canAccess($user) {
        return $user !== null && $user['role'] === 'Admin';
    }
}

// 3. Member Only
class MemberOnlyStrategy implements AccessStrategy {
    public function canAccess($user) {
        return $user !== null; // 只要有登录
    }
}

// 4. Guest（所有人）
class GuestStrategy implements AccessStrategy {
    public function canAccess($user) {
        return true;
    }
}

// 5. Page Controller
class PageController {

    private $strategy;

    public function __construct(AccessStrategy $strategy) {
        $this->strategy = $strategy;
    }

    public function handleRequest($user) {
        if ($this->strategy->canAccess($user)) {
            echo "✅ Access Granted<br>";
        } else {
            echo "❌ Access Denied - Redirecting...<br>";
        }
    }
}

// ======================
// 🔥 TEST
// ======================

// 模拟用户
$admin = ['role' => 'Admin'];
$member = ['role' => 'Member'];
$guest = null;

// Admin page
echo "<h3>Admin Page</h3>";
$controller = new PageController(new AdminOnlyStrategy());
$controller->handleRequest($admin);   // allow
$controller->handleRequest($member);  // deny
$controller->handleRequest($guest);   // deny

// Member page
echo "<h3>Member Page</h3>";
$controller = new PageController(new MemberOnlyStrategy());
$controller->handleRequest($admin);   // allow
$controller->handleRequest($member);  // allow
$controller->handleRequest($guest);   // deny

// Public page
echo "<h3>Public Page</h3>";
$controller = new PageController(new GuestStrategy());
$controller->handleRequest($admin);   // allow
$controller->handleRequest($member);  // allow
$controller->handleRequest($guest);   // allow

?>