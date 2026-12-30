<?php
require_once __DIR__ . "/BaseController.php";
require_once __DIR__ . "/../models/UserModel.php";
require_once __DIR__ . "/../models/ClubModel.php";

class AuthController extends BaseController {
    private $userModel;
    private $clubModel;

    public function __construct($conn, $basePath = "") {
        parent::__construct($conn, $basePath);
        $this->userModel = new UserModel($conn);
        $this->clubModel = new ClubModel($conn);
    }

    public function login() {
        global $timeout;

        if (isset($_SESSION["user_id"]) && isset($_SESSION["role"]) && isset($_SESSION["login_time"])) {
            if (time() - (int)$_SESSION["login_time"] <= $timeout) {
                $this->redirect(getRoleDashboardPath($_SESSION["role"]));
            }
        }

        $error = "";
        $success = "";
        $identifier = "";

        if (isset($_GET["expired"])) {
            $error = "Your session expired. Please log in again.";
        } elseif (isset($_GET["inactive"])) {
            $error = "Your account is inactive or unavailable. Contact administrator.";
        } elseif (isset($_GET["registered"])) {
            $success = "Account created successfully. You can now log in.";
        } elseif (isset($_GET["logged_out"])) {
            $success = "You have been logged out successfully.";
        }

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $identifier = trim($_POST["username"] ?? "");
            $password = $_POST["password"] ?? "";
            $success = "";

            if ($identifier === "" || $password === "") {
                $error = "Please enter both username/email and password.";
            } else {
                $row = $this->userModel->findByUsernameOrEmail($identifier);

                if (!$row || !password_verify($password, $row["password_hash"])) {
                    $error = "Invalid username/email or password.";
                } elseif ($row["status"] !== "active") {
                    $error = "Your account is deactivated. Contact administrator.";
                } else {
                    session_regenerate_id(true);
                    $_SESSION["user_id"] = (int)$row["id"];
                    $_SESSION["username"] = $row["username"];
                    $_SESSION["role"] = $row["role"];
                    $_SESSION["login_time"] = time();

                    $this->redirect(getRoleDashboardPath($row["role"]));
                }
            }
        }

        $this->render("auth/login", array(
            "error" => $error,
            "success" => $success,
            "identifier" => $identifier,
            "moduleLabel" => "Campus Connect"
        ));
    }

    public function register() {
        global $timeout;

        if (isset($_SESSION["user_id"]) && isset($_SESSION["role"]) && isset($_SESSION["login_time"])) {
            if (time() - (int)$_SESSION["login_time"] <= $timeout) {
                $this->redirect(getRoleDashboardPath($_SESSION["role"]));
            }
        }

        $departments = array(
            "Computer Science & Engineering",
            "Electrical & Electronic Engineering",
            "Business Administration",
            "Architecture",
            "Media & Mass Communication"
        );

        $wings = array(
            "Technical & Software Development",
            "Event Operations & Logistics",
            "Creative Media & Design",
            "Public Relations & Outreach"
        );

        $error = "";
        $name = "";
        $username = "";
        $email = "";
        $role = "student";
        $studentId = "";
        $department = "";
        $memberStudentId = "";
        $clubId = 0;
        $wing = "";
        $clubName = "";
        $clubDesc = "";

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $name = trim($_POST["name"] ?? "");
            $username = trim($_POST["username"] ?? "");
            $email = strtolower(trim($_POST["email"] ?? ""));
            $password = $_POST["password"] ?? "";
            $confirmPassword = $_POST["confirmPassword"] ?? "";
            $role = $_POST["role"] ?? "student";

            $studentId = trim($_POST["studentId"] ?? "");
            $department = trim($_POST["department"] ?? "");
            $memberStudentId = trim($_POST["memberStudentId"] ?? "");
            $clubId = (int)($_POST["clubId"] ?? 0);
            $wing = trim($_POST["wing"] ?? "");
            $clubName = trim($_POST["clubName"] ?? "");
            $clubDesc = trim($_POST["clubDesc"] ?? "");

            $userExists = $this->userModel->existsByUsernameOrEmail($username, $email);

            $pwMissing = array();
            if (strlen($password) < 6) $pwMissing[] = "at least 6 characters";
            if (!preg_match("/[a-z]/", $password)) $pwMissing[] = "a lowercase letter (a-z)";
            if (!preg_match("/[A-Z]/", $password)) $pwMissing[] = "an uppercase letter (A-Z)";
            if (!preg_match("/[^a-zA-Z0-9]/", $password)) $pwMissing[] = "a special character (@#$!)";

            $pwMismatch = ($password !== "" && $confirmPassword !== "" && $password !== $confirmPassword);

            if ($name === "" || $username === "" || $email === "" || $password === "" || $confirmPassword === "") {
                $error = "Please fill in all required fields.";
            } elseif (!preg_match("/^[a-zA-Z0-9._@-]{2,50}$/", $username)) {
                $error = "Username must be 2-50 characters (letters, numbers, . _ - @).";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "Please enter a valid email address.";
            } elseif (count($pwMissing) > 0 || $pwMismatch) {
                $parts = array();
                if (count($pwMissing) > 0) {
                    $parts[] = "Password is missing: " . implode(", ", $pwMissing) . ".";
                }
                if ($pwMismatch) {
                    $parts[] = "Password and Confirm Password do not match.";
                }
                $error = implode(" ", $parts);
            } elseif (!in_array($role, array("admin", "organizer", "club_member", "student"), true)) {
                $error = "Please select a valid role.";
            } elseif ($userExists) {
                $error = "An account with this username or email already exists.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);

                if ($role === "admin") {
                    if ($this->userModel->createUser($username, $name, $email, $hash, "admin")) {
                        $this->redirect("login.php?registered=1");
                    }
                    $error = "Error creating admin account.";
                } elseif ($role === "student") {
                    if ($studentId === "") {
                        $error = "Student ID is required for Student registration.";
                    } elseif (!in_array($department, $departments, true)) {
                        $error = "Please select a valid department.";
                    } else {
                        if ($this->userModel->createUser($username, $name, $email, $hash, "student", $studentId, $department)) {
                            $this->redirect("login.php?registered=1");
                        }
                        $error = "Error creating student account.";
                    }
                } elseif ($role === "club_member") {
                    $clubRow = $this->clubModel->findById($clubId);
                    if ($memberStudentId === "") {
                        $error = "Student ID is required for Club Member registration.";
                    } elseif (!$clubRow) {
                        $error = "Please select a valid club.";
                    } elseif (!in_array($wing, $wings, true)) {
                        $error = "Please select a valid wing.";
                    } else {
                        $today = date("Y-m-d");
                        $newUserId = $this->userModel->createUser($username, $name, $email, $hash, "club_member", $memberStudentId, null, $clubId, $wing, $today);
                        if ($newUserId) {
                            $memberId = makeMemberId($clubRow["club_name"], $newUserId);
                            $this->userModel->updateMemberId($newUserId, $memberId);
                            $this->redirect("login.php?registered=1");
                        }
                        $error = "Error creating club member account.";
                    }
                } elseif ($role === "organizer") {
                    if ($clubName === "") {
                        $error = "Club Name is required for Organizer registration.";
                    } elseif ($this->clubModel->existsByName($clubName)) {
                        $error = "A club with this name already exists.";
                    } else {
                        if ($this->clubModel->createWithOrganizer($clubName, $clubDesc, $username, $name, $email, $hash)) {
                            $this->redirect("login.php?registered=1");
                        }
                        $error = "Error creating organizer account. Nothing was saved.";
                    }
                }
            }
        }

        $clubs = $this->clubModel->getAll();

        $this->render("auth/register", array(
            "departments" => $departments,
            "wings" => $wings,
            "clubs" => $clubs,
            "error" => $error,
            "name" => $name,
            "username" => $username,
            "email" => $email,
            "role" => $role,
            "studentId" => $studentId,
            "department" => $department,
            "memberStudentId" => $memberStudentId,
            "clubId" => $clubId,
            "wing" => $wing,
            "clubName" => $clubName,
            "clubDesc" => $clubDesc,
            "moduleLabel" => "Campus Connect"
        ));
    }

    public function logout() {
        session_unset();
        session_destroy();
        $this->redirect("login.php?logged_out=1");
    }
}
?>
