<?php
session_start();
if (!isset($_SESSION["logined"]) || $_SESSION["logined"] !== true) {
    header("Location: login.php");
    exit;
}
include("database.php");
if (!isset($_SESSION["pass1"])) {
    die("Access denied");
}
$stu_id = $_SESSION["User_id"];
$sqlYears = "SELECT year FROM `year`";
$yearsResult = mysqli_query($conn, $sqlYears);
if (mysqli_num_rows($yearsResult) > 0) {
    while ($yearRow = mysqli_fetch_assoc($yearsResult)) {
        $yearValue = $yearRow['year'];   // ✅ don't overwrite $row
         $sql = "
SELECT
    s.user_id,
    s.Full_name,
    c.Class1_year,
    c.problem_insert,
    t.stat_id,
    t.stut_department
FROM mekdela_amba_info s
JOIN case_table c 
    ON s.user_id = c.user_id
JOIN status_table t 
    ON t.stat_id = c.stat_id
WHERE s.user_id = ?
AND c.Class1_year = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $stu_id, $yearValue);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if (mysqli_num_rows($res) > 0) {
            $firstRow = mysqli_fetch_assoc($res);
            echo "<div class='card'>";
            echo "<h2><strong>Academic Year of Clearance:</strong> {$firstRow['Class1_year']}</h2>";
            echo "<div class='info'>";
            echo "<p><strong>Student ID:</strong> {$firstRow['user_id']}</p>";
            echo "<p><strong>Full Name:</strong> {$firstRow['Full_name']}</p>";
            echo "</div>";
           echo" <style>
    body{
        margin:0;
        padding:0;
        font-family: 'Segoe UI', sans-serif;
        background:#eef3f8;
    }
    .card{
        max-width: 1100px;
        margin: 40px auto;
        background:white;
        padding: 30px;
        border-radius: 18px;
        box-shadow:0 15px 35px rgba(0,0,0,0.1);
    }
    h2{
        text-align:center;
        color:#003d99;
        margin-bottom:20px;
        font-size:28px;
    }
    .info{
        background:#e8f1ff;
        padding:15px;
        border-radius:10px;
        margin-bottom:25px;
        font-size:17px;
    }
    .info p{
        margin:8px 0;
        color:#00387a;
    }
    table{
        width:100%;
        border-collapse:collapse;
        margin-top:15px;
        overflow:hidden;
        border-radius:12px;
        box-shadow:0 8px 20px rgba(0,0,0,0.1);
    }
    th{
        background:#005ad3;
        color:white;
        padding:14px;
        font-size:16px;
    }
    td{
        padding:12px;
        font-size:15px;
        color:#00335b;
    }
    tr:nth-child(even){
        background:#f5f9ff;
    }
    tr:hover{
        background:#e4edff;
        transition:0.3s;
    }
    /* Signed / Not Signed Colors */
    .signed{
        color:white;
        background:#27a844;
        padding:6px 10px;
        border-radius:8px;
        font-weight:bold;
        display:inline-block;
    }
    .notsigned{
        color:white;
        background:#d62828;
        padding:6px 10px;
        border-radius:8px;
        font-weight:bold;
        display:inline-block;
    }
    .footer-img{
        width:100%;
        height:60vh;
        margin-top:25px;
        border-radius:12px;
        object-fit:cover;
        box-shadow:0 12px 25px rgba(0,0,0,0.15);
    }
</style>
<div class='card'>
";
            echo "<table>
        <tr>
        <th>stu_id</th>
            <th>Department</th>
            <th>Problem</th>
        </tr>";
              echo "<tr>
        <td>{$firstRow['stat_id']}</td>
        <td>{$firstRow['stut_department']}</td>
        <td>{$firstRow['problem_insert']}</td>
    </tr>";
            // ✅ Remaining rows
             while ($row = mysqli_fetch_assoc($res )) {
        echo "<tr>
            <td>{$row['stat_id']}</td>
            <td>{$row['stut_department']}</td>
            <td>{$row['problem_insert']}</td>
        </tr>";
    }
    echo "</table>";
} 
    }echo "</div>"; // end card
        }
        else {
    echo "No records found";
            }
?>