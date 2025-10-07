<?php
session_start();
include 'db_config.php';

// Initialize error message variable (not strictly used here, but good practice)
$error_message = '';

if (!isset($_SESSION['admin_logged_in'])) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $admin_name = $_POST['admin_name'];
        $admin_pass = $_POST['admin_pass'];

        if ($admin_name === 'jiyaa' && $admin_pass === '12345') {
            $_SESSION['admin_logged_in'] = true;
            header("Location: admin_dashboard.php");
            exit;
        } else {
            // Using a simple message output, as the user provided this structure
            echo "<script>
                // Note: Using alert here as provided by user's base code, 
                // but for production, this should be replaced with a non-JS UI message.
                alert('Invalid Admin Credentials'); 
                window.location.href='admin_dashboard.php';
            </script>";
            exit;
        }
    } else {
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>Admin Login</title>
			  
            <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
			<link rel="stylesheet" href="styles.css">
            
        </head>
        <body>
		    <header>
    <div class=""><h1><b>PetPal</b></h1></div>
    <nav>
      <ul>
        <li><a href="index.html">Home</a></li>
		<li><a href="about.html">About</a></li>
        <li><a href="shop.html">Shop</a></li>
        <li><a href="cart.html">Cart</a></li>
        <li><a href="login.html" class="active">Login</a></li>
        <li><a href="faq.html">FAQs</a></li>
        <li><a href="contact.html">Contact Us</a></li>
        <li><a href="feedback.html">Feedback</a></li>
		<li><a href="admin_dashboard.php">Admin Dashboard</a></li>
      </ul>
    </nav>
  </header>
  <main class="form-page">
            <div class="login-box">
                <form method="POST">
                    <h2>Admin Login</h2>
                    <input type="text" name="admin_name" placeholder="Admin Name" required><br>
                    <input type="password" name="admin_pass" placeholder="Password" required><br>
                    <input type="submit" value="Login">
                </form>
            </div>
			</main>

  <footer>
    <p>&copy; 2025 PetPal Accessories | Designed with ?</p>
  </footer>
			
        </body>
        </html>
        <?php
        exit;
    }
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    // In a real application, check for successful query execution and use prepared statements
    mysqli_query($conn, "DELETE FROM users WHERE id=$id"); 
    header("Location: admin_dashboard.php");
    exit;
}

if (isset($_POST['update'])) {
    $id = (int)$_POST['id'];
    // Basic sanitization as provided in the original structure
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    // In a real application, check for successful query execution and use prepared statements
    mysqli_query($conn, "UPDATE users SET name='$name', email='$email' WHERE id=$id");
    header("Location: admin_dashboard.php");
    exit;
}

// Fetch user data
$result = mysqli_query($conn, "SELECT * FROM users");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --color-primary-orange: #FF8C42; 
            --color-coral-button: #FF7043;
            --color-light-bg: #fcf8f6;
            --color-text-dark: #333;
            --color-success: #28a745;
            --color-danger: #dc3545;
        }

        body { 
            font-family: 'Inter', sans-serif; 
            background-color: var(--color-light-bg); 
            color: var(--color-text-dark);
            margin: 0;
            padding: 0;
        }

        /* --- Dashboard Header/Logout Styles --- */
        .header-bar {
            background-color: var(--color-primary-orange);
            padding: 20px;
            position: relative;
            text-align: center;
        }
        .header-bar h2 {
            color: white;
            margin: 0;
            font-weight: 700;
        }

        a.logout { 
            background-color: white; 
            color: var(--color-primary-orange); 
            padding: 8px 15px; 
            border-radius: 6px; 
            font-weight: 600;
            text-decoration: none;
            position: absolute; 
            top: 50%; 
            right: 20px; 
            transform: translateY(-50%);
            transition: background-color 0.2s, color 0.2s;
            border: 2px solid white;
            z-index: 10;
        }
        a.logout:hover {
            background-color: #f0f0f0;
        }

        /* --- Table Styles --- */
        table { 
            width: 95%; 
            max-width: 1200px;
            margin: 40px auto; 
            border-collapse: separate; 
            border-spacing: 0;
            background: white; 
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            border-radius: 10px;
            overflow: hidden; 
        }
        th, td { 
            padding: 15px 10px; 
            border-bottom: 1px solid #eee; 
            text-align: center; 
            font-size: 0.9rem;
        }
        th { 
            background-color: var(--color-primary-orange); 
            color: white; 
            font-weight: 600;
            text-transform: uppercase;
        }
        tr:last-child td {
            border-bottom: none;
        }
        tr:hover {
            background-color: #fafafa;
        }
        
        /* Table Input Fields */
        td input[type="text"], td input[type="email"] {
            width: 90%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 5px;
            text-align: center;
            box-sizing: border-box;
            transition: border-color 0.2s;
        }
        td input[type="text"]:focus, td input[type="email"]:focus {
            border-color: var(--color-primary-orange);
            outline: none;
        }

        /* Action Buttons */
        a, button { 
            text-decoration: none; 
            color: white; 
            padding: 8px 12px; 
            border-radius: 5px; 
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s, transform 0.1s;
            margin: 3px;
            display: inline-block;
        }
        
        button[name="update"] { 
            background-color: var(--color-success); /* Green for Update */
        }
        button[name="update"]:hover {
            background-color: #218838;
            transform: translateY(-1px);
        }
        
        a.delete { 
            background-color: var(--color-danger); /* Red for Delete */
        }
        a.delete:hover {
            background-color: #c82333;
            transform: translateY(-1px);
        }

        /* Inline form reset */
        form { display: inline; }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            table {
                width: 98%;
                margin: 20px auto;
            }
            th, td {
                padding: 10px 5px;
                font-size: 0.75rem;
            }
            a.logout {
                position: relative;
                transform: none;
                top: auto;
                right: auto;
                margin-top: 10px;
                display: block;
                width: 100px;
                text-align: center;
            }
            .header-bar {
                padding: 15px 10px;
                display: flex;
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>

<div class="header-bar">
    <a href="logout.php" class="logout">Logout</a>
    <h2>Admin Dashboard - User Records</h2>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Password (Hashed)</th>
        <th>Action</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <form method="POST" action="">
                <td><?php echo htmlspecialchars($row['id']); ?></td>
                <td><input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>"></td>
                <td><input type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>"></td>
                <td><?php echo htmlspecialchars($row['pass']); ?></td>
                <td>
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($row['id']); ?>">
                    <button type="submit" name="update">Update</button>
                    <!-- Note: confirm() is used here as it was in the user-provided code, though generally avoided in modern web apps -->
                    <a href="?delete=<?php echo htmlspecialchars($row['id']); ?>" class="delete" onClick="return confirm('Delete this record?')">Delete</a>
                </td>
            </form>
        </tr>
    <?php } ?>
</table>

</body>
</html>
