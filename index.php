<?php
session_start();

/* =========================
   DB CONNECTION
========================= */

try {
    $pdo = new PDO(
            "mysql:host=127.0.0.1;dbname=bicycle_theft;charset=utf8mb4",
            "root",
            "",
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (Exception $e) {
    die("DB Connection Failed: " . $e->getMessage());
}

/* =========================
   AUTO CREATE ADMIN (SEED)
========================= */

$check = $pdo->prepare("SELECT id FROM users WHERE email=?");
$check->execute(["admin@police.com"]);

if (!$check->fetch()) {

    $stmt = $pdo->prepare("INSERT INTO users
    (fullname,email,password,role,badge_number,police_station,verified)
    VALUES (?,?,?,?,?,?,1)");

    $stmt->execute([
            "Police Administrator",
            "admin@police.com",
            password_hash("admin123", PASSWORD_DEFAULT),
            "admin_police",
            "ADMIN001",
            "Central Police HQ"
    ]);
}

/* =========================
   UPLOADS
========================= */

if (!file_exists("uploads")) {
    mkdir("uploads", 0777, true);
}

/* =========================
   STYLE
========================= */

$STYLE = "
<style>

/* =========================
   GLOBAL RESET + BASE
========================= */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', Arial, sans-serif;
}

body{
    background:#0b1220;
    color:#eaf0ff;
}

/* =========================
   NAVBAR (GLASS EFFECT)
========================= */
.navbar{
    background:rgba(13,27,42,0.75);
    backdrop-filter: blur(10px);
    padding:18px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    position:sticky;
    top:0;
    z-index:1000;
    border-bottom:1px solid rgba(255,255,255,0.08);
}

.logo{
    font-size:26px;
    font-weight:800;
    letter-spacing:1px;
    color:#00d4ff;
}

.nav-links a{
    color:#eaf0ff;
    text-decoration:none;
    margin-left:18px;
    font-weight:600;
    transition:0.3s;
    opacity:0.85;
}

.nav-links a:hover{
    color:#00d4ff;
    opacity:1;
}

/* =========================
   HERO (PREMIUM LOOK)
========================= */
.hero{
    min-height:92vh;
    background:
        linear-gradient(120deg, rgba(0,0,0,0.85), rgba(0,0,0,0.55)),
        url('https://images.unsplash.com/photo-1511994298241-608e28f14fde?q=80&w=1974');
    background-size:cover;
    background-position:center;
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;
    padding:40px;
}

.hero h1{
    font-size:74px;
    font-weight:900;
    color:#ffffff;
    text-shadow:0 10px 30px rgba(0,0,0,0.8);
    margin-bottom:10px;
}

.hero p{
    font-size:22px;
    color:#cfe8ff;
    margin-bottom:25px;
}

/* =========================
   BUTTONS (GLOW EFFECT)
========================= */
.btn{
    background:linear-gradient(135deg,#00d4ff,#007bff);
    color:white;
    padding:12px 22px;
    border:none;
    border-radius:10px;
    text-decoration:none;
    display:inline-block;
    font-weight:700;
    transition:0.3s;
    box-shadow:0 10px 25px rgba(0,180,255,0.25);
}

.btn:hover{
    transform:translateY(-2px);
    box-shadow:0 15px 30px rgba(0,180,255,0.4);
}

/* =========================
   LAYOUT CONTAINER
========================= */
.container{
    width:92%;
    margin:auto;
    padding:40px 0;
}

/* =========================
   FORMS (GLASS CARD)
========================= */
.form-container{
    width:420px;
    margin:70px auto;
    background:rgba(255,255,255,0.06);
    backdrop-filter: blur(12px);
    padding:30px;
    border-radius:16px;
    box-shadow:0 20px 60px rgba(0,0,0,0.5);
    border:1px solid rgba(255,255,255,0.08);
}

input,select,textarea{
    width:100%;
    padding:12px;
    margin:10px 0;
    border-radius:10px;
    border:1px solid rgba(255,255,255,0.1);
    background:rgba(0,0,0,0.3);
    color:#fff;
    outline:none;
}

input::placeholder,
textarea::placeholder{
    color:#a9c7ff;
}

/* =========================
   CARDS (MODERN GRID)
========================= */
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:22px;
}

.card{
    background:rgba(255,255,255,0.06);
    backdrop-filter: blur(10px);
    border-radius:16px;
    overflow:hidden;
    box-shadow:0 10px 40px rgba(0,0,0,0.4);
    border:1px solid rgba(255,255,255,0.08);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-6px);
}

.card img{
    width:100%;
    height:210px;
    object-fit:cover;
}

.card-body{
    padding:16px;
}

.card h3{
    color:#ffffff;
    margin-bottom:8px;
}

/* =========================
   FOOTER
========================= */
.footer{
    background:#050a14;
    color:#7aa7ff;
    text-align:center;
    padding:25px;
    margin-top:60px;
    border-top:1px solid rgba(255,255,255,0.08);
}

/* =========================
   HEADINGS
========================= */
h2{
    font-size:28px;
    margin-bottom:20px;
    color:#ffffff;
}

p{
    color:#cfe8ff;
}

</style>
";

/* =========================
   PAGE ROUTER
========================= */

$page = $_GET['page'] ?? 'home';

/* =========================
   HOME
========================= */

if ($page == "home") {

    echo $STYLE;

    echo '
<div class="navbar">
    <div class="logo">BikeSecure</div>

    <div class="nav-links">
        <a href="?page=register">Register</a>
        <a href="?page=login">Login</a>
        <a href="?page=police_login">Police Login</a>
    </div>
</div>

    <div class="hero">
        <div>
            <h1>Protect Your Bicycle</h1>
            <p>Register bikes, report thefts, and track investigations</p>
            <a class="btn" href="?page=register">Get Started</a>
        </div>
    </div>

    <div class="footer">
        Bicycle Theft Reduction System © 2026
    </div>';
}

/* =========================
   REGISTER USER
========================= */

elseif ($page == "register") {

    if ($_POST) {

        try {

            $stmt = $pdo->prepare("INSERT INTO users(fullname,email,password,role) VALUES (?,?,?, 'public')");
            $stmt->execute([
                    $_POST['fullname'],
                    $_POST['email'],
                    password_hash($_POST['password'], PASSWORD_DEFAULT)
            ]);

            // success → go login
            echo "<script>
                alert('Registration successful! Please login.');
                window.location='?page=login';
            </script>";
            exit;

        } catch (PDOException $e) {

            // duplicate email error code = 1062
            if ($e->getCode() == 23000) {

                echo "<script>
                    alert('User already exists. Redirecting to login page.');
                    window.location='?page=login';
                </script>";
                exit;
            }

            die("Database error: " . $e->getMessage());
        }
    }

    echo $STYLE;

    echo '<div class="form-container">
        <h2>Register</h2>
        <form method="POST">
            <input name="fullname" placeholder="Full Name" required>
            <input name="email" placeholder="Email" required>
            <input name="password" type="password" placeholder="Password" required>
            <button class="btn">Register</button>
        </form>
    </div>';
}

/* =========================
   USER LOGIN
========================= */

elseif ($page == "login") {

    if ($_POST) {

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
        $stmt->execute([$_POST['email']]);
        $user = $stmt->fetch();

        if ($user && password_verify($_POST['password'], $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];

            header("Location: ?page=dashboard");
            exit;

        } else {
            echo "<script>alert('Invalid login details');</script>";
        }
    }

    echo $STYLE;

    echo '<div class="form-container">
        <h2>User Login</h2>

        <form method="POST">
            <input name="email" type="email" placeholder="Enter your email" required>
            <input name="password" type="password" placeholder="Enter your password" required>
            <button class="btn">Login</button>
        </form>
    </div>';
}

/* =========================
   POLICE LOGIN
========================= */

elseif ($page == "police_login") {

    if ($_POST) {

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
        $stmt->execute([$_POST['email']]);
        $officer = $stmt->fetch();

        if (!$officer) {
            echo "<script>alert('Account does not exist');</script>";
        }

        elseif (!in_array($officer['role'], ['police','admin_police'])) {
            echo "<script>alert('Not a police account');</script>";
        }

        elseif ($officer['badge_number'] !== $_POST['badge_number']) {
            echo "<script>alert('Invalid badge number');</script>";
        }

        elseif (!password_verify($_POST['password'], $officer['password'])) {
            echo "<script>alert('Wrong password');</script>";
        }

        else {
            $_SESSION['user_id'] = $officer['id'];
            $_SESSION['role'] = $officer['role'];

            if ($officer['role'] == "admin_police") {
                header("Location: ?page=admin_dashboard");
            } else {
                header("Location: ?page=police_dashboard");
            }

            exit;
        }
    }

    echo $STYLE;

    echo '<div class="form-container">
        <h2>Police Login</h2>

        <form method="POST">
            <input name="email" placeholder="Police Email" required>
            <input name="badge_number" placeholder="Badge Number" required>
            <input name="password" type="password" placeholder="Password" required>
            <button class="btn">Login</button>
        </form>
    </div>';
}

/* =========================
   DASHBOARD (FULL BIKE INFO RESTORED)
========================= */

elseif ($page == "dashboard") {

    if (!isset($_SESSION['user_id'])) die("Login required");

    $stmt = $pdo->prepare("SELECT * FROM bicycles WHERE user_id=?");
    $stmt->execute([$_SESSION['user_id']]);
    $bikes = $stmt->fetchAll();

    echo $STYLE;

    echo "<div class='container'>
        <h2>Your Bicycles</h2>
        <a class='btn' href='?page=register_bike'>Add Bike</a>
        <a class='btn' href='?page=logout'>Logout</a>
        <div class='cards'>";

    foreach ($bikes as $b) {

        $r = $pdo->prepare("SELECT * FROM theft_reports WHERE bicycle_id=?");
        $r->execute([$b['id']]);
        $report = $r->fetch();

        $status = $report ? $report['status'] : "Not Reported";

        echo "
        <div class='card'>
            <img src='uploads/{$b['image']}'>
            <div class='card-body'>
                <h3>{$b['brand']} {$b['model']}</h3>
                <p><b>Type:</b> {$b['bike_type']}</p>
                <p><b>Colour:</b> {$b['colour']}</p>
                <p><b>Frame:</b> {$b['frame_number']}</p>
                <p><b>Status:</b> $status</p>
                <a class='btn' href='?page=report_theft&id={$b['id']}'>Report Theft</a>
            </div>
        </div>";
    }

    echo "</div></div>";
}

/* =========================
   BIKE REGISTER
========================= */

elseif ($page == "register_bike") {

    if ($_POST) {

        $file = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/".$file);

        $stmt = $pdo->prepare("INSERT INTO bicycles
        (user_id,mpn,brand,model,bike_type,wheel_size,colour,gears,brake_type,suspension,frame_number,image)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");

        $stmt->execute([
                $_SESSION['user_id'],
                $_POST['mpn'],
                $_POST['brand'],
                $_POST['model'],
                $_POST['bike_type'],
                $_POST['wheel_size'],
                $_POST['colour'],
                $_POST['gears'],
                $_POST['brake_type'],
                $_POST['suspension'],
                $_POST['frame_number'],
                $file
        ]);

        header("Location: ?page=dashboard");
        exit;
    }

    echo $STYLE;

    echo '<div class="form-container">
        <h2>Register Bike</h2>
        <form method="POST" enctype="multipart/form-data">
            <input name="mpn" placeholder="MPN">
            <input name="brand" placeholder="Brand">
            <input name="model" placeholder="Model">
            <input name="bike_type" placeholder="Type">
            <input name="wheel_size" placeholder="Wheel Size">
            <input name="colour" placeholder="Colour">
            <input name="gears" placeholder="Gears">
            <input name="brake_type" placeholder="Brake Type">
            <input name="suspension" placeholder="Suspension">
            <input name="frame_number" placeholder="Frame Number">
            <input type="file" name="image">
            <button class="btn">Save</button>
        </form>
    </div>';
}

/* =========================
   Police_Dashboard
========================= */
elseif ($page == "police_dashboard") {

    if (!isset($_SESSION['user_id'])) die("Login required");

    if (!in_array($_SESSION['role'], ['police','admin_police'])) {
        die("Access denied");
    }

    $filter = $_GET['filter'] ?? '';

    $sql = "SELECT * FROM theft_reports ORDER BY date_reported DESC";

    if ($filter == "week") {
        $sql = "SELECT * FROM theft_reports WHERE date_reported >= NOW() - INTERVAL 7 DAY ORDER BY date_reported DESC";
    } elseif ($filter == "month") {
        $sql = "SELECT * FROM theft_reports WHERE date_reported >= NOW() - INTERVAL 30 DAY ORDER BY date_reported DESC";
    } elseif ($filter == "year") {
        $sql = "SELECT * FROM theft_reports WHERE date_reported >= NOW() - INTERVAL 365 DAY ORDER BY date_reported DESC";
    }

    $reports = $pdo->query($sql)->fetchAll();

    echo $STYLE;

    echo '
    <div class="navbar">
        <div class="logo">Police Dashboard</div>

        <div class="nav-links">
            <a href="?page=police_dashboard">All</a>
            <a href="?page=police_dashboard&filter=week">Week</a>
            <a href="?page=police_dashboard&filter=month">Month</a>
            <a href="?page=police_dashboard&filter=year">Year</a>

            <a href="?page=logout">Logout</a>
        </div>
    </div>

    <div class="container">
        <h2>Investigation Dashboard</h2>

        <div class="cards">';

    foreach ($reports as $r) {

        $b = $pdo->prepare("SELECT * FROM bicycles WHERE id=?");
        $b->execute([$r['bicycle_id']]);
        $bike = $b->fetch();

        echo '
        <div class="card">
            <img src="uploads/'.$bike['image'].'">

            <div class="card-body">
                <h3>'.$bike['brand'].' '.$bike['model'].'</h3>
                <p><b>Location:</b> '.$r['location'].'</p>
                <p><b>Status:</b> '.$r['status'].'</p>

                <a class="btn" href="?page=update_status&id='.$r['id'].'">
                    Update Status
                </a>
            </div>
        </div>';
    }

    echo '</div></div>';
}

/* =========================
   ADMIN_DASHBOARD
========================= */
elseif ($page == "admin_dashboard") {

    if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin_police") {
        die("Access Denied");
    }

    echo $STYLE;

    echo '
    <div class="navbar">
        <div class="logo">Admin Dashboard</div>

        <div class="nav-links">
            <a href="?page=home">Home</a>
            <a href="?page=police_dashboard">Investigations</a>
            <a href="?page=create_police">Create Officer</a>
            <a href="?page=logout">Logout</a>
        </div>
    </div>

    <div class="container">
        <h2>Admin Control Panel</h2>

        <p>Welcome Admin. You can manage police accounts and investigations here.</p>

        <a class="btn" href="?page=create_police">Create Police Officer</a>
        <a class="btn" href="?page=police_dashboard">View Investigations</a>
    </div>';
}

/* =========================
   Report_Theft
========================= */
elseif ($page == "report_theft") {

    $id = $_GET['id'];

    if ($_POST) {

        $stmt = $pdo->prepare("
            INSERT INTO theft_reports (bicycle_id, location, description, status, date_reported)
            VALUES (?, ?, ?, 'Investigation Open', NOW())
        ");

        $stmt->execute([
                $id,
                $_POST['location'],
                $_POST['description']
        ]);

        header("Location: ?page=dashboard");
        exit;
    }

    echo $STYLE;

    echo '<div class="form-container">
        <h2>Report Stolen Bicycle</h2>

        <form method="POST">
            <input name="location" placeholder="Theft Location" required>
            <textarea name="description" placeholder="Description" required></textarea>
            <button class="btn">Submit Report</button>
        </form>
    </div>';
}

/* =========================
   UPDATE_STATUS
========================= */
elseif ($page == "update_status") {

    if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['police','admin_police'])) {
        die("Access Denied");
    }

    $id = $_GET['id'];

    // Get existing report
    $stmt = $pdo->prepare("SELECT * FROM theft_reports WHERE id=?");
    $stmt->execute([$id]);
    $report = $stmt->fetch();

    if (!$report) {
        die("Report not found");
    }

    if ($_POST) {

        $stmt = $pdo->prepare("
            UPDATE theft_reports
            SET status=?
            WHERE id=?
        ");

        $stmt->execute([
                $_POST['status'],
                $id
        ]);

        header("Location: ?page=police_dashboard");
        exit;
    }

    echo $STYLE;

    echo '<div class="form-container">
        <h2>Update Investigation</h2>

        <form method="POST">
            <select name="status" required>
                <option value="Investigation Open">Investigation Open</option>
                <option value="Under Investigation">Under Investigation</option>
                <option value="Bicycle Recovered">Bicycle Recovered</option>
                <option value="Investigation Closed">Investigation Closed</option>
            </select>

            <button class="btn">Update Status</button>
        </form>
    </div>';
}

/* =========================
   CREATE_OFFICER
========================= */
elseif ($page == "create_police") {

    if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin_police") {
        die("Access Denied");
    }

    if ($_POST) {

        // Check duplicate officer
        $check = $pdo->prepare("SELECT id FROM users WHERE email=? OR badge_number=?");
        $check->execute([$_POST['email'], $_POST['badge_number']]);

        if ($check->fetch()) {
            echo "<script>alert('Officer already exists'); window.location='?page=create_police';</script>";
            exit;
        }

        $stmt = $pdo->prepare("
            INSERT INTO users
            (fullname, email, password, role, badge_number, police_station, verified)
            VALUES (?, ?, ?, 'police', ?, ?, 1)
        ");

        $stmt->execute([
                $_POST['fullname'],
                $_POST['email'],
                password_hash($_POST['password'], PASSWORD_DEFAULT),
                $_POST['badge_number'],
                $_POST['police_station']
        ]);

        echo "<script>alert('Police officer created successfully'); window.location='?page=police_dashboard';</script>";
        exit;
    }

    echo $STYLE;

    echo '<div class="form-container">
        <h2>Create Police Officer</h2>

        <form method="POST">

            <input name="fullname" placeholder="Full Name" required>
            <input name="email" placeholder="Police Email" required>
            <input name="badge_number" placeholder="Badge Number" required>
            <input name="police_station" placeholder="Police Station" required>
            <input name="password" type="password" placeholder="Password" required>

            <button class="btn">Create Officer</button>

        </form>
    </div>';
}

/* =========================
   LOGOUT
========================= */

elseif ($page == "logout") {
    session_destroy();
    header("Location: ?page=home");
}
?>
