<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

// Delete Record
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM data WHERE hash_id=$id");
    header("Location: dashboard.php");
    exit();
}

// Pagination
$limit = 5; // records per page
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$start = ($page-1) * $limit;

$totalRes = $conn->query("SELECT COUNT(*) as total FROM data");
$totalRow = $totalRes->fetch_assoc();
$totalPages = ceil($totalRow['total'] / $limit);

$res = $conn->query("SELECT * FROM data ORDER BY id DESC LIMIT $start, $limit");

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-light" style="background: linear-gradient(90deg, #e2e8f7, #182848); box-shadow: 0 4px 6px rgba(33, 33, 33, 0.1);">

  <div class="container-fluid">
    <!-- Project Logo + Title -->
    <a class="navbar-brand d-flex align-items-center" href="#">
        <img src="logo.png" alt="Logo" height="30" class="d-inline-block align-text-top me-2">
        <span class="fw-bold">Smart Glass Dashboard</span>
    </a>

    <!-- Navbar toggler for mobile -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" 
            aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Navbar content -->
    <div class="collapse navbar-collapse justify-content-end" id="navbarContent">
        <ul class="navbar-nav align-items-center">
            <!-- Greeting -->
            <li class="nav-item me-3">
                <span class="nav-link text-white">Hello, <strong><?php echo $_SESSION['user_name']; ?></strong></span>
            </li>


            <!-- Logout button -->
            <li class="nav-item">
                <a href="logout.php" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </li>
        </ul>
    </div>
  </div>
</nav>


<div class="container mt-4">
    <h3>Dashboard</h3>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>App ID</th>
                <th>Notification Title</th>
                <th>App Text</th>
                <th>Time</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php $sr=1; while($row = $res->fetch_assoc()){ ?>
            <tr>
                <td><?php echo $sr++; ?></td>
                <td><?php echo $row['app_name']; ?></td>
                <td><?php echo $row['app_title']; ?></td>
                <td><?php echo $row['app_text']; ?></td>
                <td><?php echo $row['time']; ?></td>
                <td><?php echo $row['date']; ?></td>
                <td><a href="dashboard.php?delete=<?php echo $row['hash_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <!-- Pagination -->
    <nav>
        <ul class="pagination">
            <?php for($i=1; $i<=$totalPages; $i++){ ?>
                <li class="page-item <?php if($i==$page) echo 'active'; ?>">
                    <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                </li>
            <?php } ?>
        </ul>
    </nav>
</div>
<?php include("footer.php"); ?>
</body>
</html>
