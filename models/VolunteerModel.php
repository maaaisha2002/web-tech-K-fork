<?php
class VolunteerModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function countUserDuties($userId) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) AS total FROM volunteer_signups WHERE user_id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        return (int)$stmt->get_result()->fetch_assoc()["total"];
    }

    public function getClubTasks($clubId) {
        $stmt = $this->conn->prepare("SELECT * FROM volunteer_tasks WHERE club_id = ? ORDER BY task_id");
        $stmt->bind_param("i", $clubId);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getTaskVolunteers($taskId) {
        $stmt = $this->conn->prepare("SELECT users.id, users.name, users.member_id FROM volunteer_signups
            JOIN users ON volunteer_signups.user_id = users.id
            WHERE volunteer_signups.task_id = ?");
        $stmt->bind_param("i", $taskId);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function signUp($taskId, $clubId, $userId) {
        $this->conn->begin_transaction();

        $stmt = $this->conn->prepare("SELECT slots FROM volunteer_tasks WHERE task_id = ? AND club_id = ? FOR UPDATE");
        $stmt->bind_param("ii", $taskId, $clubId);
        $stmt->execute();
        $task = $stmt->get_result()->fetch_assoc();

        $cntStmt = $this->conn->prepare("SELECT COUNT(*) AS total FROM volunteer_signups WHERE task_id = ?");
        $cntStmt->bind_param("i", $taskId);
        $cntStmt->execute();
        $taken = (int)$cntStmt->get_result()->fetch_assoc()["total"];

        $error = "";
        if (!$task) {
            $error = "Task not found.";
        } elseif ($taken >= (int)$task["slots"]) {
            $error = "All slots for this task are full.";
        } else {
            $ins = $this->conn->prepare("INSERT INTO volunteer_signups (task_id, user_id) VALUES (?, ?)");
            $ins->bind_param("ii", $taskId, $userId);
            if (!$ins->execute()) {
                $error = "You have already signed up for this task.";
            }
        }

        $this->conn->commit();
        return $error;
    }
}
?>
