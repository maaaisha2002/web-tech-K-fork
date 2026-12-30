<?php
// The organizer approves or rejects a club member
require_once "auth.php";
require_once "../models/clubModel.php";
checkPost();
checkRole("organizer");

$club = findClubByOrganizer($currentUser["user_id"]);
$userId = (int) post("userId");
$status = post("status");
$person = findMember($userId);

if ($club == null || $person == null || $person["club_id"] != $club["club_id"]) {
    goBackWithError("members.php", "You can only manage members of your own club.");
}

if ($status == "APPROVED") {
    // Keep the old member id if there is one
    $memberCode = $person["member_code"] ?? makeMemberCode($club["club_name"], $userId);
    updateMemberStatus($userId, "APPROVED", $memberCode);
    goWithSuccess("members.php", "The member is approved.");
}

if ($status == "REJECTED") {
    updateMemberStatus($userId, "REJECTED", $person["member_code"]);
    goWithSuccess("members.php", "The member is rejected.");
}

goBackWithError("members.php", "Status is not correct.");
?>
