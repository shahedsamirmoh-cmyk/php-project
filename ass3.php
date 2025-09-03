<?php
$students = [
  ['20003', 'Ahmed Ali',      'ahmed@gmail.com',   88.7],
  ['30304', 'Mona Khalid',    'mona@gmail.com',    78.5],
  ['10002', 'Bilal Hmaza',    'bilal@gmail.com',   98.7],
  ['10005', 'Said Ali',       'said@gmail.com',    98.7],
  ['10007', 'Mohammed Ahmed', 'mohamed@gmail.com', 98.7],
];
usort($students, function($a, $b) { return $b[3] <=> $a[3]; });
?>
<!DOCTYPE html> 
<html>
<head>
  <meta charset="UTF-8">
  <title>Students Table</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f0f2f5;
      margin: 0;
      padding: 20px;
    }
    .BOX {
      max-width: 800px;
      margin: auto;
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .header {
      text-align: center;
      margin-bottom: 20px;
    }
    .badge {
      display: inline-block;
      padding: 6px 12px;
      background: #667eea;
      color: white;
      border-radius: 20px;
      font-weight: bold;
      margin-top: 10px;
   

    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }
    th, td {
      border: 1px solid #ddd;
      padding: 10px;
      text-align: center;
    }
    thead {
      background: #667eea;
      color: white;
    }
  </style>  
</head>
<body>
  <div class="BOX">
    <div class="header">
      <h1>Student Management System</h1>
      <p>Registered Student Information</p>
    </div>

    <div class="table">
      <table id="studentInTHETable">
        <thead>  
          <tr>
            <th>#</th>
            <th>Student No</th>
            <th>Name</th>
            <th>Email</th>
            <th>GPA</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>1</td>
            <td><?php echo $students[0][0]; ?></td>
            <td><?php echo $students[0][1]; ?></td>
            <td><?php echo $students[0][2]; ?></td>
            <td><?php echo $students[0][3]; ?></td>
          </tr>
          <tr>
            <td>2</td>
            <td><?php echo $students[1][0]; ?></td>
            <td><?php echo $students[1][1]; ?></td>
            <td><?php echo $students[1][2]; ?></td>
            <td><?php echo $students[1][3]; ?></td>
          </tr>
          <tr>
            <td>3</td>
            <td><?php echo $students[2][0]; ?></td>
            <td><?php echo $students[2][1]; ?></td>
            <td><?php echo $students[2][2]; ?></td>
            <td><?php echo $students[2][3]; ?></td>
          </tr>
          <tr>
            <td>4</td>
            <td><?php echo $students[3][0]; ?></td>
            <td><?php echo $students[3][1]; ?></td>
            <td><?php echo $students[3][2]; ?></td>
            <td><?php echo $students[3][3]; ?></td>
          </tr>
          <tr>
            <td>5</td>
            <td><?php echo $students[4][0]; ?></td>
            <td><?php echo $students[4][1]; ?></td>
            <td><?php echo $students[4][2]; ?></td>
            <td><?php echo $students[4][3]; ?></td>
          </tr>
        </tbody>
      </table>
    </div>

    <span class="badge">Total Students: <?php echo count($students); ?></span>
  </div>
</body>
</html>