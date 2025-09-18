<!DOCTYPE html>
<html>
<head>
  <title>Practice 4</title>
</head>
<body>
  <h1>Practice 4</h1>

  <form method="post">
    <label for="number">Enter a number:</label>
    <input type="number" name="number" id="number" min="1" required>
    <button type="submit">Generate</button>
  </form>

  <br>

  <?php
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $n = intval($_POST["number"]);

    echo "<h2>Multiplication Table up to $n</h2>";
    echo "<table border='1' cellpadding='5'>";

    // Print header row
    echo "<tr><th>*</th>";
    for ($i = 1; $i <= $n; $i++) {
      echo "<th>$i</th>";
    }
    echo "</tr>";

    // Print table rows
    for ($row = 1; $row <= $n; $row++) {
      echo "<tr>";
      echo "<th>$row</th>"; // row index
      for ($col = 1; $col <= $n; $col++) {
        echo "<td>" . ($row * $col) . "</td>";
      }
      echo "</tr>";
    }

    echo "</table>";
  }
  ?>
</body>
</html>
