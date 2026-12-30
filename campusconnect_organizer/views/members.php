<?php
require_once "../controllers/auth.php";
require_once "../models/clubModel.php";
checkRole("organizer");

$club = findClubByOrganizer($currentUser["user_id"]);

if ($club == null) {
    goBackWithError("organizerDashboard.php", "You do not have a club yet.");
}

$members = getMembersByClub($club["club_id"]);
require_once "messages.php";
$pageTitle = "Club Members";
require_once "header.php";
?>

    <div class="box">
        <?php require "showMessages.php"; ?>

        <p><?php echo count($members); ?> member(s)</p>

        <table>
            <tr>
                <th>Name</th>
                <th>Student ID</th>
                <th>Email</th>
                <th>Wing</th>
                <th>Member ID</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php foreach ($members as $person) { ?>
                <tr>
                    <td><?php echo e($person["name"]); ?></td>
                    <td style="white-space: nowrap;"><?php echo e($person["student_id"]); ?></td>
                    <td><?php echo e($person["email"]); ?></td>
                    <td><?php echo e($person["wing"]); ?></td>
                    <td style="white-space: nowrap;"><?php echo e($person["member_code"] ?? "-"); ?></td>
                    <td><?php echo $person["status"]; ?></td>
                    <td>
                        <?php foreach (array("APPROVED" => "Approve", "REJECTED" => "Reject") as $status => $text) { ?>
                            <?php if ($person["status"] != $status) { ?>
                                <form class="small-form" action="../controllers/memberControl.php" method="post" onsubmit="return confirm('<?php echo $text; ?> this member?')">
                                    <input type="hidden" name="userId" value="<?php echo $person["user_id"]; ?>">
                                    <input type="hidden" name="status" value="<?php echo $status; ?>">
                                    <input type="submit" class="<?php if ($status == "REJECTED") { echo "danger"; } ?>" value="<?php echo $text; ?>">
                                </form>
                            <?php } ?>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>

<?php require_once "footer.php"; ?>
