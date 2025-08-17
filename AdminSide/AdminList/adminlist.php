<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../Navbar/navbar.css">
  <link rel="stylesheet" href="../AdminList/adminlist.css">
  <title>Admin List</title>
  <style>
    /* === Layout === */
    .container {
      display: flex;
      min-height: 100vh;
      background-color: #f5f6fa;
    }

    .content {
      flex: 1;
      padding: 30px 40px;
      box-sizing: border-box;
      max-width: 1300px; /* Set max width for content */
      margin: 0 auto; /* Center content */
    }

    .main-wrapper {
      width: 100%;
    }

    /* === Header Section for Search and Greeting === */
    .topbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
      background-color: #fff;
      padding: 15px 20px;
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
      width: 130%;
    }

    .topbar h1 {
      font-size: 22px;
      color: #333;
      margin: 0;
      flex: 1;
       /* Center the title */
    }

    .search-box {
      display: flex;
      align-items: center;
      background-color: #eef1f5;
      border-radius: 6px;
      padding: px 12px;
      width: 350px;
    }

    .search-box input {
      border: none;
      background: transparent;
      outline: none;
      flex: 1;
      padding: 8px;
      font-size: 16px;
    }

    .search-box button {
      background: none;
      border: none;
      cursor: pointer;
      font-size: 18px;
    }

    /* === Greeting Section Update === */
    .right {
      display: flex;
      align-items: center;
      gap: 20px;
    }

    .top {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 15px;
    }

    .theme-toggler {
      display: flex;
      align-items: center;
    }

    .theme-toggler span {
      font-size: 20px;
      cursor: pointer;
    }

    .profile {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .info {
      text-align: right;
    }

    .info p {
      margin: 0;
      font-size: 16px;
      font-weight: bold;
    }

    .profile-photo img {
      width: 35px;
      height: 35px;
      border-radius: 50%;
    }

    /* === Table Styles === */
    table {
      width: 130%;
      border-collapse: collapse;
      background: white;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
      font-size: 16px;
      table-layout: auto;
    }

    th, td {
      padding: 14px 18px;
      text-align: left;
      font-size: 16px;
      white-space: nowrap;
    }

    th {
      background-color: #0080ff;
      color: white;
      font-size: 18px;
      font-weight: 600;
    }

    tr:nth-child(even) {
      background-color: #f9f9f9;
    }

    .status-active {
      color: #2e7d32;
      background-color: #c8e6c9;
      padding: 6px 12px;
      border-radius: 12px;
      font-weight: bold;
    }

    .status-inactive {
      color: #c62828;
      background-color: #ffcdd2;
      padding: 6px 12px;
      border-radius: 12px;
      font-weight: bold;
    }

    .actions {
      display: flex;
      gap: 8px;
    }

    .actions button {
      margin-right: 8px;
      padding: 8px 15px;
      font-size: 14px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }

    .edit-btn {
      background-color: #4caf50;
      color: white;
    }

    .delete-btn {
      background-color: #f44336;
      color: white;
    }

     .add-btn {
    
    background-color: #ffffffff; /* Green background */
    color: navy; /* White text */
    font-size: 16px;
    padding: 12px 25px;
    border: none;
    border-radius: 50px; /* Rounded edges for a modern look */
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 20px; /* Space between icon and text */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    transition: background-color 0.3s ease, transform 0.2s ease;
  }

  /* Add icon to the button */
  .add-btn::before {
    content: "+";
    font-size: 20px;
    font-weight: bold;
  }

  /* Hover effect */
  .add-btn:hover {
    background-color: #1178ffff; /* Slightly darker green on hover */
    transform: translateY(-2px); /* Button lift effect */
  }

  /* Focus effect */
  .add-btn:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(148, 197, 243, 0.5); /* Glow effect when focused */
  }

  .right .theme-toggler{
    background: var(--color-light);
    display: flex;
    justify-content: space-between;
    align-items: center;
    height: 1.9rem;
    width: 4.5rem;
    cursor: pointer;
    border-radius: var(--border-radius-1);
}

.right .theme-toggler span{
    font-size: 1.2rem;
    width: 50%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
}
.right .theme-toggler span.active{
    background: var(--color-primary);
    border-radius: var(--border-radius-1);
    color: white;
}

  </style>
</head>
<body>
  <div class="container">
    <?php include '../Navbar/navbar.php'; ?>

    <div class="content">
      <div class="main-wrapper">
        <!-- ✅ Topbar with Search + Icons + Greeting -->
        <div class="topbar">
          <h1>Admin Management</h1>
      
          <div class="right">
            
              
              <div class="theme-toggler">
                <span class="material-symbols-outlined active">wb_sunny</span>
                <span class="material-symbols-outlined">dark_mode</span>
              </div>
              <div class="profile">
                <div class="info">
                  <p>Hey, <b>Adrian</b></p>
                  <small class="text-muted">Admin</small>
                </div>
                <div class="profile-photo">
                  <img src="../Images/avatar.svg">
                </div>
              </div>
            </div>
          </div>
        </div>

        <?php
        // DB connect
        $host = "localhost";
        $dbusername = "root";
        $dbpassword = "";
        $dbname = "findmystufflog";

        $conn = new mysqli($host, $dbusername, $dbpassword, $dbname);
        if ($conn->connect_error) {
          die("Connection failed: ".$conn->connect_error);
        }

        $table = "login";
        $sql = "SELECT admin_id, name, faculty_id, email, username, COALESCE(status,'inactive') AS status, created_at FROM $table ORDER BY admin_id DESC";
        $result = $conn->query($sql);

        echo "<div class='header'>";
        echo "<h2>Admin List</h2>";
        echo "<button class='add-btn'> Add Admin</button>";
        echo "</div>";

        if ($result && $result->num_rows > 0) {
          echo "<table>";
          echo "<tr>
                  <th>ID</th>
                  <th>Name</th>
                  <th>Faculty ID</th>
                  <th>Email</th>
                  <th>Username</th>
                  <th>Status</th>
                  <th>Created At</th>
                  <th>Actions</th>
                </tr>";

          while ($row = $result->fetch_assoc()) {
            $statusClass = ($row['status'] === 'active') ? "status-active" : "status-inactive";

            // Clean name to avoid line breaks
            $name = preg_replace("/[\r\n]+/", " ", $row['name']);

            echo "<tr>";
            echo "<td>".htmlspecialchars($row['admin_id'])."</td>";
            echo "<td>".htmlspecialchars($name)."</td>";
            echo "<td>".htmlspecialchars($row['faculty_id'] ?? '')."</td>";
            echo "<td>".htmlspecialchars($row['email'] ?? '')."</td>";
            echo "<td>".htmlspecialchars($row['username'])."</td>";
            echo "<td><span class='$statusClass'>".ucfirst($row['status'])."</span></td>";
            echo "<td>".htmlspecialchars($row['created_at'])."</td>";
            echo "<td class='actions'>
                    <button class='edit-btn'>Edit</button>
                    <button class='delete-btn'>Delete</button>
                  </td>";
            echo "</tr>";
          }

          echo "</table>";
        } else {
          echo "<h3>No admins found.</h3>";
        }

        $conn->close();
        ?>
      </div>
    </div>
  </div>
</body>
</html>
