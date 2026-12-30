<?php
require_once __DIR__ . "/BaseController.php";
require_once __DIR__ . "/../models/RegistrationModel.php";
require_once __DIR__ . "/../models/NoticeModel.php";
require_once __DIR__ . "/../models/EventModel.php";
require_once __DIR__ . "/../models/VolunteerModel.php";

class MemberController extends BaseController {
    private $registrationModel;
    private $noticeModel;
    private $eventModel;
    private $volunteerModel;

    public function __construct($conn, $basePath = "../") {
        parent::__construct($conn, $basePath);
        requireRole("club_member", $basePath);
        $this->registrationModel = new RegistrationModel($conn);
        $this->noticeModel = new NoticeModel($conn);
        $this->eventModel = new EventModel($conn);
        $this->volunteerModel = new VolunteerModel($conn);
    }

    public function dashboard() {
        global $userId, $clubId;
        $this->render("member/dashboard", array(
            "booked" => $this->registrationModel->countUserBooked($userId),
            "attended" => $this->registrationModel->countUserAttended($userId),
            "duties" => $this->volunteerModel->countUserDuties($userId),
            "notices" => $this->noticeModel->getByClub($clubId, 2),
            "moduleLabel" => "Club Member Module"
        ));
    }

    public function exclusiveEvents() {
        global $userId, $clubId;
        $this->render("member/exclusive-events", array(
            "events" => $this->eventModel->getMemberEvents($clubId, $userId),
            "moduleLabel" => "Club Member Module"
        ));
    }

    public function book() {
        global $userId, $clubId;
        $id = (int)($_POST["id"] ?? 0);
        $answer = $this->registrationModel->bookEvent($id, $userId, $clubId, true);
        $this->json($answer);
    }

    public function volunteerTasks() {
        global $userId, $clubId;
        $error = "";
        $success = isset($_GET["done"]) ? "You have signed up for this volunteer role." : "";

        if (isset($_POST["task_id"])) {
            $taskId = (int)$_POST["task_id"];
            $error = $this->volunteerModel->signUp($taskId, $clubId, $userId);
            if ($error === "") {
                $this->redirect("member/volunteer-tasks.php?done=1");
            }
        }

        $tasksResult = $this->volunteerModel->getClubTasks($clubId);
        $tasks = array();
        while ($row = $tasksResult->fetch_assoc()) {
            $volunteers = $this->volunteerModel->getTaskVolunteers($row["task_id"]);
            $taken = $volunteers->num_rows;
            $assigned = false;
            $volunteerList = array();
            while ($v = $volunteers->fetch_assoc()) {
                $volunteerList[] = $v;
                if ((int)$v["id"] === $userId) {
                    $assigned = true;
                }
            }
            $row["taken"] = $taken;
            $row["assigned"] = $assigned;
            $row["volunteers"] = $volunteerList;
            $tasks[] = $row;
        }

        $this->render("member/volunteer-tasks", array(
            "error" => $error,
            "success" => $success,
            "tasks" => $tasks,
            "moduleLabel" => "Club Member Module"
        ));
    }

    public function noticeboard() {
        global $clubId;
        $this->render("member/noticeboard", array(
            "notices" => $this->noticeModel->getByClub($clubId),
            "moduleLabel" => "Club Member Module"
        ));
    }
}
?>
