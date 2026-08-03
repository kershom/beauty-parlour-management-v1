<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'config.php';

// Pagination
$limit = 5; // Number of services per page
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Search and filter
$search = isset($_GET['search']) ? $_GET['search'] : '';
$category_id = isset($_GET['category_id']) ? $_GET['category_id'] : '';

// Fetch services with filters
$sql = "SELECT services.*, categories.name AS category_name 
        FROM services 
        LEFT JOIN categories ON services.category_id = categories.id 
        WHERE service_name LIKE ? 
        AND (category_id = ? OR ? = '') 
        LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
$search_param = "%$search%";
$stmt->bind_param("siiii", $search_param, $category_id, $category_id, $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();

// Fetch all categories for the filter dropdown
$categories_sql = "SELECT * FROM categories";
$categories_result = $conn->query($categories_sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services</title>
    <style>
        /* Import Google Font */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

        /* Global Styles */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f9f9f9;
            color: #333;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-image: url('beauty.jpg');
            /* Add a beauty-themed background image */
            background-size: cover;
            background-position: center;
        }

        .login-container {
            background: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
            animation: fadeIn 1s ease-in-out;
        }

        h1 {
            font-size: 24px;
            color: #ff6f61;
            /* Coral color for headings */
            margin-bottom: 20px;
        }

        .input-field {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }

        .input-field:focus {
            border-color: #ff6f61;
            outline: none;
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: linear-gradient(45deg, #ff6f61, #ff9a8b);
            /* Gradient button */
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button:hover {
            background: linear-gradient(45deg, #ff9a8b, #ff6f61);
        }

        .toggle-password {
            cursor: pointer;
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #888;
        }

        .password-wrapper {
            position: relative;
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>
    <div class="login-container">
        <h1>Services</h1>
        <form action="services.php" method="GET">
            <input type="text" name="search" placeholder="Search by service name" value="<?php echo $search; ?>">
            <select name="category_id">
                <option value="">All Categories</option>
                <?php while ($category = $categories_result->fetch_assoc()): ?>
                    <option value="<?php echo $category['id']; ?>" <?php echo ($category['id'] == $category_id) ? 'selected' : ''; ?>>
                        <?php echo $category['name']; ?>
                    </option>
                <?php endwhile; ?>
            </select>
            <button type="submit">Search</button>
        </form>
        <table>
            <tr>
                <th>Service Name</th>
                <th>Price</th>
                <th>Duration</th>
                <th>Category</th>
                <th>Actions</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['service_name']; ?></td>
                    <td><?php echo $row['price']; ?></td>
                    <td><?php echo $row['duration']; ?></td>
                    <td><?php echo $row['category_name']; ?></td>
                    <td><a href="book_appointment.php?id=<?php echo $row['id']; ?>">Book Appointment</a></td>
                </tr>
            <?php endwhile; ?>
        </table>
        <!-- Pagination -->
        <div class="pagination">
            <?php
            // Count total services for pagination
            $count_sql = "SELECT COUNT(*) AS total FROM services 
                          WHERE service_name LIKE ? 
                          AND (category_id = ? OR ? = '')";
            $count_stmt = $conn->prepare($count_sql);
            $count_stmt->bind_param("sii", $search_param, $category_id, $category_id);
            $count_stmt->execute();
            $count_result = $count_stmt->get_result();
            $total_services = $count_result->fetch_assoc()['total'];
            $total_pages = ceil($total_services / $limit);

            for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="services.php?page=<?php echo $i; ?>&search=<?php echo $search; ?>&category_id=<?php echo $category_id; ?>"
                    class="<?php echo ($i == $page) ? 'active' : ''; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
        </div>
        <a href="user_dashboard.php"><button>Back to Dashboard</button></a>
    </div>
</body>

</html>