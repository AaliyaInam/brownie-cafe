<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monthly Sales Report</title>
    <style>
    .sales-info {
        width: 100%;
        max-width: 600px;
        margin: 0 auto;
        border: 1px solid #ddd;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    table {
        width: 100%;
        border-collapse: collapse;
        background-color: whitesmoke;
    }
    th, td {
        padding: 8px 15px;
        text-align: left;
        border: 2px solid #ddd; /* Add border to both table header and cells */
    }
     th {
        background-color: rgb(111 202 203); /* Change header background color */
    } 
    td { 
        border-bottom: 2px solid rgb(111 202 203)1;
    } 
    .total-sales {
        display: flex;
        justify-content: space-between; /* Add space between the two elements */
        
    }
    .amount {
        text-align: right; /* Align the amount to the right */
    }
</style>


</head>
<body>

<?php
// SQL query to calculate total sales grouped by month and year
$sql = "SELECT YEAR(orderDate) as year, MONTH(orderDate) as month, SUM(amount) as total_sales
        FROM orders
        GROUP BY YEAR(orderDate), MONTH(orderDate)
        ORDER BY YEAR(orderDate) DESC, MONTH(orderDate) DESC";  // Sorting by year and month in descending order

// Prepare and execute the query for monthly sales
$stmt = $conn->prepare($sql);
if ($stmt === false) {
    die("Error in SQL query: " . $conn->error);
}
$stmt->execute();
$result = $stmt->get_result();

// Fetch the results and display them for monthly sales
if ($result->num_rows > 0) {
    echo "<h4>Total Sales by Month</h4>";
    echo "<table>
            <tr>
                <th>Month</th>
                <th>Total Sales (INR)</th>
            </tr>";
    
    // Loop through each month's sales
    while ($row = $result->fetch_assoc()) {
        $monthName = date('F', mktime(0, 0, 0, $row['month'], 10));
        $year = $row['year'];
        
        echo "<tr>
                <td>{$monthName} {$year}</td>
                <td>" . number_format($row['total_sales'], 2) . " INR</td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "<p>No monthly sales data available.</p>";
}

// SQL query for yearly sales
$sqlYearly = "SELECT YEAR(orderDate) as year, SUM(amount) as total_sales
              FROM orders
              GROUP BY YEAR(orderDate)
              ORDER BY YEAR(orderDate) DESC"; // Sorting by year in descending order

// Prepare and execute the query for yearly sales
$stmtYearly = $conn->prepare($sqlYearly);
if ($stmtYearly === false) {
    die("Error in SQL query: " . $conn->error);
}
$stmtYearly->execute();
$resultYearly = $stmtYearly->get_result();

// Fetch the results and display them for yearly sales
if ($resultYearly->num_rows > 0) {
    echo "<h4>Total Sales by Year</h4>";
    echo "<table>
            <tr>
                <th>Year</th>
                <th>Total Sales (INR)</th>
            </tr>";

    // Loop through each year's sales
    while ($rowYearly = $resultYearly->fetch_assoc()) {
        $year = $rowYearly['year'];
        
        echo "<tr>
                <td>{$year}</td>
                <td>" . number_format($rowYearly['total_sales'], 2) . " INR</td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "<p>No yearly sales data available.</p>";
}

// Close the database connections
$stmt->close();
$stmtYearly->close();
$conn->close();
?>

</body>
</html>
