<?php
session_start();
if(!isset($_SESSION['login'])) header("Location: login.php");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Outpass Form</title>
  <link rel="stylesheet" href="style.css">

  <script>
    function showOther() {
      const reason = document.getElementById("reason").value;
      document.getElementById("otherReason").style.display =
        reason === "Other" ? "block" : "none";
    }

    function toggleGuardian() {
      const withWhom = document.getElementById("with_whom").value;
      const guardianBox = document.getElementById("guardianBox");

      if (withWhom === "Guardian") {
        guardianBox.style.display = "block";
      } else {
        guardianBox.style.display = "none";
      }
    }
  </script>
</head>

<body>
  <form action="submit.php" method="POST" class="box">
    <h2>Outpass Request</h2>

    <input type="text" name="student_name" placeholder="Student Name" required>
    <input type="text" name="class_section" placeholder="Class & Section" required>

    <input type="text" value="<?php echo date('Y-m-d'); ?>" readonly>
    <input type="text" value="<?php echo date('H:i:s'); ?>" readonly>

    <select name="reason" id="reason" onchange="showOther()" required>
      <option value="">Select Reason</option>
      <option value="Medical">Medical</option>
      <option value="Family Emergency">Family Emergency</option>
      <option value="Competition">Competition</option>
      <option value="Personal Work">Personal Work</option>
      <option value="Other">Other</option>
    </select>

    <input type="text" name="other_reason" id="otherReason"
           placeholder="Enter reason" style="display:none">

    <select name="with_whom" id="with_whom" onchange="toggleGuardian()" required>
      <option value="">Going with</option>
      <option value="Father">Father</option>
      <option value="Mother">Mother</option>
      <option value="Guardian">Guardian</option>
    </select>

    


    <div id="guardianBox" style="display:none;">
      <input type="text" name="guardian_name" placeholder="Guardian Name">
    </div>
    <input type="text" name="van_number" placeholder="Van Number">

    <button type="submit">Submit</button>
  </form>
  
<div class="powered">
   Powered by Amrrish S.R and Sarveshh I.I
</div>
</body>
</html>
