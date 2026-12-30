<?php
$basePath = $basePath ?? "";
$moduleLabel = $moduleLabel ?? "Campus Connect Portal";
?>
<footer>CampusConnect &copy; 2026 | <?php echo htmlspecialchars($moduleLabel); ?></footer>

<script src="<?php echo $basePath; ?>assets/script.js"></script>

<?php if (isset($remaining)) { ?>
    <script>
        if (typeof startTimer === "function") {
            startTimer(<?php echo (int)$remaining; ?>);
        }
    </script>
<?php } ?>
