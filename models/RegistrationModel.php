<?php
class RegistrationModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function countAllActive() {
        return (int)$this->conn->query("SELECT COUNT(*) AS total FROM registrations WHERE status = 'REGISTERED'")->fetch_assoc()["total"];
    }

    public function countByClub($clubId) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) AS total FROM registrations
            JOIN events ON registrations.event_id = events.event_id
            WHERE events.club_id = ? AND registrations.status = 'REGISTERED'");
        $stmt->bind_param("i", $clubId);
        $stmt->execute();
        return (int)$stmt->get_result()->fetch_assoc()["total"];
    }

    public function countBookedForEvent($eventId) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) AS total FROM registrations WHERE event_id = ? AND status = 'REGISTERED'");
        $stmt->bind_param("i", $eventId);
        $stmt->execute();
        return (int)$stmt->get_result()->fetch_assoc()["total"];
    }

    public function isUserRegistered($eventId, $userId) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) AS total FROM registrations WHERE event_id = ? AND student_id = ? AND status = 'REGISTERED'");
        $stmt->bind_param("ii", $eventId, $userId);
        $stmt->execute();
        return (int)$stmt->get_result()->fetch_assoc()["total"] > 0;
    }

    public function countUserBooked($userId) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) AS total FROM registrations WHERE student_id = ? AND status = 'REGISTERED'");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        return (int)$stmt->get_result()->fetch_assoc()["total"];
    }

    public function countUserAttended($userId) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) AS total FROM registrations WHERE student_id = ? AND status = 'REGISTERED' AND attendance_status = 'PRESENT'");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        return (int)$stmt->get_result()->fetch_assoc()["total"];
    }

    public function getEventParticipants($eventId, $clubId) {
        $stmt = $this->conn->prepare("SELECT registrations.*, users.name, users.email, users.role, users.student_id AS id_card
            FROM registrations
            JOIN events ON registrations.event_id = events.event_id
            LEFT JOIN users ON registrations.student_id = users.id
            WHERE registrations.event_id = ? AND events.club_id = ? AND registrations.status = 'REGISTERED'
            ORDER BY registrations.registration_id");
        $stmt->bind_param("ii", $eventId, $clubId);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function markAttendance($registrationId, $clubId, $status) {
        $stmt = $this->conn->prepare("SELECT registrations.registration_id FROM registrations
            JOIN events ON registrations.event_id = events.event_id
            WHERE registrations.registration_id = ? AND events.club_id = ?");
        $stmt->bind_param("ii", $registrationId, $clubId);
        $stmt->execute();
        if ($stmt->get_result()->num_rows === 0) {
            return array("error" => "Registration not found");
        }

        if ($status !== "PRESENT" && $status !== "ABSENT") {
            return array("error" => "Wrong status");
        }

        $markedAt = date("Y-m-d H:i");
        $upd = $this->conn->prepare("UPDATE registrations SET attendance_status = ?, marked_at = ? WHERE registration_id = ?");
        $upd->bind_param("ssi", $status, $markedAt, $registrationId);

        if ($upd->execute()) {
            return array("id" => $registrationId, "status" => $status);
        }
        return array("error" => "Could not save attendance");
    }

    public function getEventRegistrationsForStats($eventId, $clubId) {
        $stmt = $this->conn->prepare("SELECT registrations.* FROM registrations
            JOIN events ON registrations.event_id = events.event_id
            WHERE registrations.event_id = ? AND events.club_id = ? AND registrations.status = 'REGISTERED'");
        $stmt->bind_param("ii", $eventId, $clubId);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function bookEvent($eventId, $userId, $clubId = null, $allowClubMemberOnly = false) {
        $this->conn->begin_transaction();

        if ($allowClubMemberOnly) {
            $stmt = $this->conn->prepare("SELECT capacity, event_date FROM events
                WHERE event_id = ? AND status = 'APPROVED' AND (audience = 'PUBLIC' OR club_id = ?) FOR UPDATE");
            $stmt->bind_param("ii", $eventId, $clubId);
        } else {
            $stmt = $this->conn->prepare("SELECT capacity, event_date FROM events
                WHERE event_id = ? AND status = 'APPROVED' AND audience = 'PUBLIC' FOR UPDATE");
            $stmt->bind_param("i", $eventId);
        }
        $stmt->execute();
        $event = $stmt->get_result()->fetch_assoc();

        $booked = $this->countBookedForEvent($eventId);
        $mine = $this->isUserRegistered($eventId, $userId);

        if (!$event) {
            $answer = array("error" => "Event not found");
        } elseif ($mine) {
            $answer = array("error" => "You are already registered for this event");
        } elseif ($event["event_date"] < date("Y-m-d")) {
            $answer = array("error" => "This event is finished");
        } elseif ($booked >= (int)$event["capacity"]) {
            $answer = array("error" => "Sorry, all seats are booked");
        } else {
            $ins = $this->conn->prepare("INSERT INTO registrations (event_id, student_id) VALUES (?, ?)
                ON DUPLICATE KEY UPDATE status = 'REGISTERED', attendance_status = 'PENDING'");
            $ins->bind_param("ii", $eventId, $userId);

            if ($ins->execute()) {
                $answer = array("id" => $eventId, "left" => (int)$event["capacity"] - $booked - 1);
            } else {
                $answer = array("error" => "Could not save the registration");
            }
        }

        $this->conn->commit();
        return $answer;
    }

    public function getStudentUpcoming($userId, $today) {
        $stmt = $this->conn->prepare("SELECT events.*, clubs.club_name, categories.category_name
            FROM registrations
            JOIN events ON registrations.event_id = events.event_id
            LEFT JOIN clubs ON events.club_id = clubs.club_id
            LEFT JOIN categories ON events.category_id = categories.category_id
            WHERE registrations.student_id = ? AND registrations.status = 'REGISTERED'
            AND events.status = 'APPROVED' AND events.event_date >= ?
            ORDER BY events.event_date, events.start_time");
        $stmt->bind_param("is", $userId, $today);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getUserRegistrations($userId) {
        $stmt = $this->conn->prepare("SELECT registrations.*, events.title, events.event_date, events.start_time, events.end_time, events.venue,
            events.status AS event_status, clubs.club_name
            FROM registrations
            JOIN events ON registrations.event_id = events.event_id
            LEFT JOIN clubs ON events.club_id = clubs.club_id
            WHERE registrations.student_id = ?
            ORDER BY registrations.registration_id DESC");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function cancelRegistration($registrationId, $userId) {
        $stmt = $this->conn->prepare("UPDATE registrations SET status = 'CANCELLED'
            WHERE registration_id = ? AND student_id = ? AND attendance_status = 'PENDING'");
        $stmt->bind_param("ii", $registrationId, $userId);
        return $stmt->execute();
    }

    public function getPresentRegistration($registrationId, $userId) {
        $stmt = $this->conn->prepare("SELECT registrations.*, events.title FROM registrations
            JOIN events ON registrations.event_id = events.event_id
            WHERE registrations.registration_id = ? AND registrations.student_id = ?
            AND registrations.status = 'REGISTERED' AND registrations.attendance_status = 'PRESENT'");
        $stmt->bind_param("ii", $registrationId, $userId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function saveFeedback($registrationId, $rating, $comment) {
        $now = date("Y-m-d H:i");
        $stmt = $this->conn->prepare("UPDATE registrations SET rating = ?, feedback_comment = ?, feedback_at = ? WHERE registration_id = ?");
        $stmt->bind_param("issi", $rating, $comment, $now, $registrationId);
        return $stmt->execute();
    }
}
?>
