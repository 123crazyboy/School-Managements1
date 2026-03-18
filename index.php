<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Management System - Dashboard</title>
    <link rel="stylesheet" href="Styles/home.css">
        
</head>
<body>
    <header>
        <div class="header-content">
            <div class="logo">📚 SchoolHub</div>
            <div class="header-time" id="currentTime"></div>
        </div>
    </header>

    <div class="container">
        <div class="title-section">
            <h1>Dashboard</h1>
            <p>Welcome to your School Management System. Manage students, teachers, and classes efficiently.</p>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Students</div>
                <div class="stat-value">1,248</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Active Teachers</div>
                <div class="stat-value">84</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Classes</div>
                <div class="stat-value">42</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Attendance Rate</div>
                <div class="stat-value">94.2%</div>
            </div>
        </div>

        <!-- Navigation Cards -->
        <div class="nav-grid">
            <a href="Student.php" class="nav-card">
                <div class="card-icon">👨‍🎓</div>
                <h3 class="card-title">Student Management</h3>
                <p class="card-description">Manage student profiles, enrollment, and academic records with ease.</p>
                <button class="card-button">
                    Open <span>→</span>
                </button>
            </a>

            <a href="Teacher.php" class="nav-card">
                <div class="card-icon">👨‍🏫</div>
                <h3 class="card-title">Teacher Management</h3>
                <p class="card-description">Oversee teacher information, schedules, and performance metrics.</p>
                <button class="card-button">
                    Open <span>→</span>
                </button>
            </a>

            <a href="class.php" class="nav-card">
                <div class="card-icon">📚</div>
                <h3 class="card-title">Class List</h3>
                <p class="card-description">View and organize all classes, sections, and their respective details.</p>
                <button class="card-button">
                    Open <span>→</span>
                </button>
            </a>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <h2>Quick Actions</h2>
            <div class="action-buttons">
                <a href="Student.php" class="action-btn">+ Add Student</a>
                <a href="Teacher.php" class="action-btn">+ Add Teacher</a>
                <a href="class.php" class="action-btn">+ Add Class</a>
                <a href="#" class="action-btn">📊 Reports</a>
                <a href="#" class="action-btn">⚙️ Settings</a>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 School Management System. All rights reserved.</p>
    </footer>

    <script>
        // Update current time
        function updateTime() {
            const now = new Date();
            const options = { weekday: 'short', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' };
            document.getElementById('currentTime').textContent = now.toLocaleDateString('en-US', options);
        }

        updateTime();
        setInterval(updateTime, 60000);

        // Add click feedback to nav cards
        document.querySelectorAll('.nav-card').forEach(card => {
            card.addEventListener('click', (e) => {
                if (e.target.tagName !== 'BUTTON' && !e.target.closest('button')) {
                    const href = card.getAttribute('href');
                    if (href) window.location.href = href;
                }
            });
        });
    </script>
</body>
</html>