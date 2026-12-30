<?php
require_once __DIR__ . "/BaseController.php";
require_once __DIR__ . "/../models/EventModel.php";
require_once __DIR__ . "/../models/RegistrationModel.php";
require_once __DIR__ . "/../models/NoticeModel.php";

class OrganizerController extends BaseController {
    private $eventModel;
    private $registrationModel;
    private $noticeModel;

    public function __construct($conn, $basePath = "../") {
        parent::__construct($conn, $basePath);
        requireRole("organizer", $basePath);
        $this->eventModel = new EventModel($conn);
        $this->registrationModel = new RegistrationModel($conn);
        $this->noticeModel = new NoticeModel($conn);
    }

    public function dashboard() {
        global $clubId;
        $this->render("organizer/dashboard", array(
            "totalEvents" => $this->eventModel->countByClub($clubId),
            "approvedEvents" => $this->eventModel->countApprovedByClub($clubId),
            "totalRegistrations" => $this->registrationModel->countByClub($clubId),
            "events" => $this->eventModel->getClubEvents($clubId, 5),
            "moduleLabel" => "Club Organizer Module"
        ));
    }

    public function myEvents() {
        global $clubId;
        $success = "";
        if (isset($_GET["created"])) $success = "Event created. It is PENDING until the admin approves it.";
        if (isset($_GET["cancelled"])) $success = "Event cancelled.";

        if (isset($_POST["event_id"])) {
            $eventId = (int)$_POST["event_id"];
            $this->eventModel->cancelApprovedClubEvent($eventId, $clubId);
            $this->redirect("organizer/my-events.php?cancelled=1");
        }

        $this->render("organizer/my-events", array(
            "success" => $success,
            "events" => $this->eventModel->getClubEvents($clubId),
            "moduleLabel" => "Club Organizer Module"
        ));
    }

    public function createEvent() {
        global $clubId;
        $error = "";
        $title = "";
        $categoryId = 0;
        $capacity = 50;
        $audience = "PUBLIC";
        $eventDate = date("Y-m-d", time() + 86400 * 5);
        $startTime = "10:00";
        $endTime = "13:00";
        $venue = "";
        $description = "";

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $title = trim($_POST["title"] ?? "");
            $categoryId = (int)($_POST["categoryId"] ?? 0);
            $capacity = (int)($_POST["capacity"] ?? 0);
            $audience = $_POST["audience"] ?? "";
            $eventDate = $_POST["eventDate"] ?? "";
            $startTime = $_POST["startTime"] ?? "";
            $endTime = $_POST["endTime"] ?? "";
            $venue = trim($_POST["venue"] ?? "");
            $description = trim($_POST["description"] ?? "");

            if ($clubId === 0) {
                $error = "Your account is not linked to a club. Contact administrator.";
            } elseif ($title === "" || $categoryId === 0 || $eventDate === "" || $startTime === "" || $endTime === "" || $venue === "" || $description === "") {
                $error = "Please complete all fields.";
            } elseif ($capacity < 1 || $capacity > 1000) {
                $error = "Seat capacity must be between 1 and 1000.";
            } elseif ($audience !== "PUBLIC" && $audience !== "CLUB_MEMBER") {
                $error = "Please select the audience.";
            } elseif ($eventDate < date("Y-m-d")) {
                $error = "Event date cannot be in the past.";
            } elseif ($endTime <= $startTime) {
                $error = "End time must be later than start time.";
            } else {
                if ($this->eventModel->createEvent($clubId, $categoryId, $title, $description, $eventDate, $startTime, $endTime, $venue, $capacity, $audience)) {
                    $this->redirect("organizer/my-events.php?created=1");
                }
                $error = "Error saving event.";
            }
        }

        $this->render("organizer/create-event", array(
            "error" => $error,
            "title" => $title,
            "categoryId" => $categoryId,
            "capacity" => $capacity,
            "audience" => $audience,
            "eventDate" => $eventDate,
            "startTime" => $startTime,
            "endTime" => $endTime,
            "venue" => $venue,
            "description" => $description,
            "categories" => $this->eventModel->getCategories(),
            "moduleLabel" => "Club Organizer Module"
        ));
    }

    public function participants() {
        global $clubId;
        $eventId = (int)($_GET["event_id"] ?? 0);
        if ($eventId === 0) {
            $eventId = $this->eventModel->getNewestClubEventId($clubId);
        }

        $this->render("organizer/participants", array(
            "eventId" => $eventId,
            "events" => $this->eventModel->getClubEventsSimple($clubId),
            "students" => $this->registrationModel->getEventParticipants($eventId, $clubId),
            "moduleLabel" => "Club Organizer Module"
        ));
    }

    public function markAttendance() {
        global $clubId;
        $id = (int)($_POST["id"] ?? 0);
        $status = $_POST["status"] ?? "";
        $result = $this->registrationModel->markAttendance($id, $clubId, $status);
        $this->json($result);
    }

    public function statistics() {
        global $clubId;
        $eventId = (int)($_GET["event_id"] ?? 0);
        if ($eventId === 0) {
            $eventId = $this->eventModel->getNewestClubEventId($clubId);
        }

        $result = $this->registrationModel->getEventRegistrationsForStats($eventId, $clubId);

        $registered = 0;
        $present = 0;
        $ratingCount = 0;
        $ratingTotal = 0;
        $reviews = array();

        while ($row = $result->fetch_assoc()) {
            $registered++;
            if ($row["attendance_status"] === "PRESENT") $present++;
            if ($row["rating"] !== null) {
                $ratingCount++;
                $ratingTotal += (int)$row["rating"];
                $reviews[] = $row;
            }
        }

        $turnout = $registered > 0 ? round($present / $registered * 100) : 0;
        $average = $ratingCount > 0 ? number_format($ratingTotal / $ratingCount, 1) . " / 5" : "No ratings";

        $this->render("organizer/statistics", array(
            "eventId" => $eventId,
            "events" => $this->eventModel->getClubEventsSimple($clubId),
            "registered" => $registered,
            "present" => $present,
            "turnout" => $turnout,
            "average" => $average,
            "ratingCount" => $ratingCount,
            "reviews" => $reviews,
            "moduleLabel" => "Club Organizer Module"
        ));
    }

    public function postNotice() {
        global $clubId, $currentUser;
        $error = "";
        $success = isset($_GET["posted"]) ? "Notice published to club members." : "";
        $title = "";
        $priority = "General";
        $content = "";

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $title = trim($_POST["title"] ?? "");
            $priority = $_POST["priority"] ?? "";
            $content = trim($_POST["content"] ?? "");

            if ($clubId === 0) {
                $error = "Your account is not linked to a club. Contact administrator.";
            } elseif ($title === "" || $content === "") {
                $error = "Please fill in title and content.";
            } elseif (!in_array($priority, array("General", "Important", "Urgent"), true)) {
                $error = "Please select a valid priority.";
            } else {
                if ($this->noticeModel->create($clubId, $title, $content, $priority, $currentUser["name"], date("Y-m-d"))) {
                    $this->redirect("organizer/post-notice.php?posted=1");
                }
                $error = "Error saving notice.";
            }
        }

        $this->render("organizer/post-notice", array(
            "error" => $error,
            "success" => $success,
            "title" => $title,
            "priority" => $priority,
            "content" => $content,
            "notices" => $this->noticeModel->getByClub($clubId),
            "moduleLabel" => "Club Organizer Module"
        ));
    }
}
?>
