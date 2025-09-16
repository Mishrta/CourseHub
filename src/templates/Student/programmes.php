<!-- templates/programmes.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Programmes - Student Course Hub</title>
    <link rel="stylesheet" href="css/programmes.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css">
    <link rel="stylesheet" href="css/p.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/footer.css">
</head>
<body>


<section class="programmes-page">
    <div class="container">
        <h2>Available Programmes</h2>

        <!-- Search Bar for searching programmes -->
        <div class="search-bar">
            <input type="text" id="search" placeholder="Search for programmes..." onkeyup="searchProgrammes()">
            <i class="fas fa-search"></i>
        </div>

        <!-- Filters Section to filter programmes by level -->
        <div class="filters">
            <label for="level">Programme Level:</label>
            <select id="level" onchange="filterProgrammes()">
                <option value="">Select Level</option>
                <option value="Undergraduate">Undergraduate</option>
                <option value="Postgraduate">Postgraduate</option>
            </select>
        </div>

        <!-- Display the selected programme level -->
        <h3 id="programme-level-title"></h3>

        <!-- List where the programme results will be displayed -->
        <div id="programme-list" class="programme-list">
            <!-- Programme data will be dynamically inserted here -->
        </div>
    </div>
</section>



<script>
    /**
     * Function to handle the programme search based on user input.
     * Sends an AJAX request to the server to fetch matching programmes.
     */
    function searchProgrammes() {
        const filter = document.getElementById("search").value.toLowerCase();
        const level = document.getElementById("level").value;

        fetch('/CourseHub/public/programmes/search', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                query: filter,
                level: level
            })
        })
            .then(response => response.json())
            .then(data => {
                const programmeList = document.getElementById("programme-list");
                programmeList.innerHTML = '';

                if (data.length > 0) {
                    data.forEach(programme => {
                        const item = `<li><strong>Programme:</strong> ${programme.programme_name} | <strong>Module:</strong> ${programme.module_name}</li>`;
                        programmeList.innerHTML += item;
                    });
                } else {
                    programmeList.innerHTML = 'No programmes or modules found for your search query.';
                }
            });
    }


    /**
     * Function to filter programmes based on the selected level.
     * (Filtering functionality is to be implemented)
     */
    function filterProgrammes() {
        var level = document.getElementById("level").value;
        // Filtering logic for programmes based on the level (Undergraduate/Postgraduate) can be added here.
    }
</script>

</body>
</html>


