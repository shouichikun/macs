<!-- SIDEBAR -->
<section id="sidebar">
    <a href="#" class="brand">
        <i class='bx bxs-smile'></i>
        <span class="text">Mac's Medical Clinic</span>
    </a>
    <ul class="side-menu top">
        <li class="active">
            <a href="#" class="ajax-link" data-page="Adashboard.php">
                <i class='bx bxs-dashboard'></i>
                <span class="text">Dashboard</span>
            </a>
        </li>
        <li>
            <a href="#" class="ajax-link" data-page="reservation.php">
                <i class='bx bxs-shopping-bag-alt'></i>
                <span class="text">Reservations</span>
            </a>
        </li>
        <li>
            <a href="#" class="ajax-link" data-page="archive.php">
                <i class='bx bxs-doughnut-chart'></i>
                <span class="text">Archive</span>
            </a>
        </li>
        <li>
            <a href="#" class="ajax-link" data-page="walkin.php">
                <i class='bx bxs-message-dots'></i>
                <span class="text">Walk In</span>
            </a>
        </li>
        <li>
            <a href="#" class="ajax-link" data-page="patientout.php">
                <i class='bx bxs-group'></i>
                <span class="text">Patient Out</span>
            </a>
        </li>
        <li>
            <a href="#" class="ajax-link" data-page="reports.php">
                <i class='bx bxs-group'></i>
                <span class="text">Reports</span>
            </a>
        </li>
    </ul>
    <ul class="side-menu">
        <li>
            <a href="#" class="ajax-link" data-page="settings.php">
                <i class='bx bxs-cog'></i>
                <span class="text">Settings</span>
            </a>
        </li>
        <li>
            <a href="#" class="logout">
                <i class='bx bxs-log-out-circle'></i>
                <span class="text">Logout</span>
            </a>
        </li>
    </ul>
</section>
<!-- END SIDEBAR -->

<!-- AJAX SCRIPT -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll(".ajax-link").forEach(link => {
            link.addEventListener("click", function(event) {
                event.preventDefault();
                let page = this.getAttribute("data-page");
                fetch(page)
                    .then(response => response.text())
                    .then(data => {
                        document.getElementById("main-content").innerHTML = data;
                    })
                    .catch(error => console.error("Error loading page:", error));
            });
        });
    });
</script>

<!-- MAIN CONTENT AREA -->
<div id="main-content">
    <!-- Loaded content will appear here -->
</div>
