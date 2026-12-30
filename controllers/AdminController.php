<?php
require_once __DIR__ . "/BaseController.php";
require_once __DIR__ . "/../models/UserModel.php";
require_once __DIR__ . "/../models/ClubModel.php";
require_once __DIR__ . "/../models/EventModel.php";
require_once __DIR__ . "/../models/RegistrationModel.php";

class AdminController extends BaseController {
    private $userModel;
    private $clubModel;
    private $eventModel;
    private $registrationModel;

    public function __construct($conn, $basePath = "../") {
        parent::__construct($conn, $basePath);
        requireRole("admin", $basePath);
        $this->userModel = new UserModel($conn);
        $this->clubModel = new ClubModel($conn);
        $this->eventModel = new EventModel($conn);
        $this->registrationModel = new RegistrationModel($conn);
    }

    public function dashboard() {
        $this->render("admin/dashboard", array(
            "totalUsers" => $this->userModel->countAll(),
            "totalStudents" => $this->userModel->countByRole("student"),
            "totalMembers" => $this->userModel->countByRole("club_member"),
            "totalOrganizers" => $this->userModel->countByRole("organizer"),
            "totalEvents" => $this->eventModel->countAll(),
            "pendingEvents" => $this->eventModel->countByStatus("PENDING"),
            "totalRegistrations" => $this->registrationModel->countAllActive(),
            "totalClubs" => $this->clubModel->countAll(),
            "events" => $this->eventModel->getRecent(5),
            "moduleLabel" => "System Administrator Module"
        ));
    }

    public function eventApprovals() {
        $success = isset($_GET["updated"]) ? "Event status updated successfully." : "";

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $eventId = (int)($_POST["event_id"] ?? 0);
            $status = $_POST["status"] ?? "";

            if (in_array($status, array("APPROVED", "REJECTED", "CANCELLED"), true)) {
                $this->eventModel->updateStatus($eventId, $status);
                $this->redirect("admin/event-approvals.php?updated=1");
            }
        }

        $this->render("admin/event-approvals", array(
            "success" => $success,
            "pending" => $this->eventModel->getByApprovalState(true),
            "reviewed" => $this->eventModel->getByApprovalState(false),
            "moduleLabel" => "System Administrator Module"
        ));
    }

    public function users() {
        global $userId;
        $error = "";
        $success = isset($_GET["updated"]) ? "User status updated." : "";

        $search = trim($_GET["q"] ?? "");
        $roleFilter = $_GET["role"] ?? "";

        if (isset($_POST["add_user"])) {
            $username = trim($_POST["username"] ?? "");
            $password = $_POST["password"] ?? "";
            $name = trim($_POST["name"] ?? "");
            $email = strtolower(trim($_POST["email"] ?? ""));
            $role = $_POST["role"] ?? "";

            if ($name === "") $name = $username;
            if ($email === "") $email = strtolower(str_replace("@", "_", $username)) . "@campusconnect.local";

            $found = $this->userModel->existsByUsernameOrEmail($username, $email);

            if ($username === "" || $password === "") {
                $error = "Username and Password are required.";
            } elseif (!preg_match("/^[a-zA-Z0-9._@-]{2,50}$/", $username)) {
                $error = "Username must be 2-50 characters (letters, numbers, . _ - @).";
            } elseif (strlen($password) < 4) {
                $error = "Password must be at least 4 characters.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "Please enter a valid email address.";
            } elseif (!in_array($role, array("admin", "student", "club_member", "organizer"), true)) {
                $error = "Please select a valid role.";
            } elseif ($found) {
                $error = "This username or email already exists.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                if ($this->userModel->createUser($username, $name, $email, $hash, $role)) {
                    $success = "User " . $username . " saved. They can now log in.";
                } else {
                    $error = "Error saving user.";
                }
            }
        }

        if (isset($_POST["toggle_id"])) {
            $id = (int)$_POST["toggle_id"];
            if ($id === $userId) {
                $error = "You cannot deactivate your own account.";
            } else {
                $this->userModel->toggleStatus($id);
                $this->redirect("admin/users.php?updated=1&q=" . urlencode($search) . "&role=" . urlencode($roleFilter));
            }
        }

        $this->render("admin/users", array(
            "error" => $error,
            "success" => $success,
            "search" => $search,
            "roleFilter" => $roleFilter,
            "users" => $this->userModel->searchUsers($search, $roleFilter),
            "moduleLabel" => "System Administrator Module"
        ));
    }
}
?>
