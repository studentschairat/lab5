<?php
require("connect_db.php");
$course_code = $_GET["course_code"];
$sql = "SELECT * FROM courses WHERE course_code='$course_code'";
$result = mysqli_query($conn, $sql);
$course = mysqli_fetch_assoc($result);

$sql = "SELECT E.*,S.student_name";
$sql .= " FROM exam_result AS E";
$sql .= " INNER JOIN students AS S ON E.student_code=S.student_code";
$sql .= " WHERE E.course_code='$course_code'";
$result = mysqli_query($conn, $sql);
echo "<center>";
echo "<h2>Exam Result: " . htmlspecialchars($course["course_name"]) . "(" . $course["course_code"] . ")<br>" . "</h2>";
echo "<table border=1 width=40%>";
echo "<tr><th>Student Code</th><th>Student Name</th><th>Point</th><th>Operation</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>".htmlspecialchars($row["student_code"])."</td>
            <td>".htmlspecialchars($row["student_name"])."</td>
            <td>".htmlspecialchars($row["point"])."</td>
            <td>
                <a href='edit_exam_result.php?id=".$row["id"]."'>Edit</a> |
                <a href='delete_exam_result.php?id=".$row["id"]."&course_code=$course_code'
                   onclick=\"return confirm('Are you sure you want to delete this item?');\">Delete</a>
            </td>
          </tr>";
}
echo "</table>";
echo "<br><a href='add_exam_result.php?course_code=$course_code'>Add</a>";  
echo "</center>";
?>
