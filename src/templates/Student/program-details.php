
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Program Details</title>
    <link rel="stylesheet" href="css/program-details.css">
</head>
<body>

<?php include __DIR__ . '/../../framework/navbar.php'; ?>

<section class="program-details">
    <div class="container">
        <!-- Program Details Section -->
        <h2><?php echo htmlspecialchars($program['name']); ?></h2>
        <p><?php echo htmlspecialchars($program['description']); ?></p>

        <!-- Accordion for Year-wise Modules -->
        <?php
        // Dynamically generate accordions for each year with modules
        $unique_years = array_unique(array_column($modules, 'year'));
        foreach ($unique_years as $year) {
            echo "<div class='module-year'>
                    <button class='accordion'>Year $year</button>
                    <div class='panel'>
                        <ul>";
            foreach ($modules_by_year[$year] as $module_name) {
                echo "<li>" . htmlspecialchars($module_name) . "</li>";
            }
            echo "  </ul>
                    </div>
                </div>";
        }
        ?>
    </div>
</section>

<?php include __DIR__ . '/../../framework/footer.php'; ?>

<script>
    // Accordion functionality for year-wise modules
    document.addEventListener("DOMContentLoaded", function () {
        var acc = document.getElementsByClassName("accordion");
        for (var i = 0; i < acc.length; i++) {
            acc[i].addEventListener("click", function() {
                this.classList.toggle("active");
                var panel = this.nextElementSibling;
                if (panel.style.display === "block") {
                    panel.style.display = "none";
                } else {
                    panel.style.display = "block";
                }
            });
        }
    });
</script>

</body>
</html>
