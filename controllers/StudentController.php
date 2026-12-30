<?php
require_once __DIR__ . "/BaseController.php";
require_once __DIR__ . "/../models/RegistrationModel.php";
require_once __DIR__ . "/../models/EventModel.php";

class StudentController extends BaseController {
    private $registrationModel;
    private $eventModel;

    public function __construct($conn, $basePath = "../") {
        parent::__construct($conn, $basePath);
        requireRole("student", $basePath);
        $this->registrationModel = new RegistrationModel($conn);
        $this->eventModel = new EventModel($conn);
    }

    public function dashboard() {
        global $userId;
        $today = date("Y-m-d");
        $upcoming = $this->registrationModel->getStudentUpcoming($userId, $today);
        $upcomingCount = $upcoming->num_rows;
        $next = $upcoming->fetch_assoc();

        $this->render("student/dashboard", array(
            "upcomingCount" => $upcomingCount,
            "attended" => $this->registrationModel->countUserAttended($userId),
            "next" => $next,
            "moduleLabel" => "General Student Module"
        ));
    }

    public function events() {
        $this->render("student/events", array(
            "events" => $this->eventModel->getPublicApprovedEvents(),
            "categories" => $this->eventModel->getCategories(),
            "moduleLabel" => "General Student Module"
        ));
    }

    public function eventDetails() {
        global $userId;
        $eventId = (int)($_GET["event_id"] ?? 0);
        $event = $this->eventModel->getPublicEventById($eventId);
        $booked = $this->registrationModel->countBookedForEvent($eventId);
        $mine = $this->registrationModel->isUserRegistered($eventId, $userId);

        $this->render("student/event-details", array(
            "eventId" => $eventId,
            "event" => $event,
            "booked" => $booked,
            "mine" => $mine,
            "moduleLabel" => "General Student Module"
        ));
    }

    public function book() {
        global $userId;
        $id = (int)($_POST["id"] ?? 0);
        $answer = $this->registrationModel->bookEvent($id, $userId, null, false);
        $this->json($answer);
    }

    public function myRegistrations() {
        global $userId;
        $success = "";
        if (isset($_GET["cancelled"])) $success = "Registration cancelled.";
        if (isset($_GET["reviewed"])) $success = "Feedback submitted. Thank you.";

        if (isset($_POST["registration_id"])) {
            $id = (int)$_POST["registration_id"];
            $this->registrationModel->cancelRegistration($id, $userId);
            $this->redirect("student/my-registrations.php?cancelled=1");
        }

        $this->render("student/my-registrations", array(
            "success" => $success,
            "registrations" => $this->registrationModel->getUserRegistrations($userId),
            "moduleLabel" => "General Student Module"
        ));
    }

    public function feedback() {
        global $userId;
        $error = "";
        $id = (int)($_GET["id"] ?? 0);
        $row = $this->registrationModel->getPresentRegistration($id, $userId);

        if (!$row) {
            $this->redirect("student/my-registrations.php");
        }

        $rating = $row["rating"] ?? 5;
        $comment = $row["feedback_comment"] ?? "";

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $rating = (int)($_POST["rating"] ?? 0);
            $comment = trim($_POST["comment"] ?? "");

            if ($rating < 1 || $rating > 5) {
                $error = "Please select a rating from 1 to 5.";
            } else {
                if ($this->registrationModel->saveFeedback($id, $rating, $comment)) {
                    $this->redirect("student/my-registrations.php?reviewed=1");
                }
                $error = "Error saving feedback.";
            }
        }

        $this->render("student/feedback", array(
            "id" => $id,
            "row" => $row,
            "error" => $error,
            "rating" => $rating,
            "comment" => $comment,
            "moduleLabel" => "General Student Module"
        ));
    }
}
?>
