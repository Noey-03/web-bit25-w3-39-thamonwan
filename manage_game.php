<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

     <link rel="stylesheet" href="style.css">

     <style>
        ```css
/* ==========================================
   🌸 Cute Pink Game Table
   ========================================== */

@import url('https://fonts.googleapis.com/css2?family=Mali:wght@400;500;600;700&display=swap');

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 40px 20px;

    background: linear-gradient(135deg, #fff0f5, #ffe4ec);

    color: #6d5260;
    font-family: 'Mali', cursive, sans-serif;
}

/* กล่องตาราง */
table {
    width: 100%;
    max-width: 1100px;
    margin: auto;

    border-collapse: separate;
    border-spacing: 0;

    background: #ffffff;

    border: 3px solid #ffc4d6;
    border-radius: 20px;

    overflow: hidden;

    box-shadow: 0 10px 30px rgba(230, 120, 155, 0.18);
}

/* หัวตาราง */
thead {
    background: linear-gradient(135deg, #ff9fbd, #e879a3);
}

thead th {
    padding: 16px 12px;

    color: #ffffff;
    font-size: 16px;
    font-weight: 600;

    border: none;
}

/* ช่องในตาราง */
td {
    padding: 14px 12px;

    text-align: center;

    border-bottom: 1px solid #f8d6e1;

    font-size: 15px;
}

/* สลับสีแถว */
tbody tr:nth-child(even) {
    background-color: #fff8fa;
}

/* Hover แถว */
tr:hover td {
    background-color: #fff0f5;
}

/* ภาพปกเกม */
td img {
    width: 120px !important;
    height: 160px;

    object-fit: cover;

    border-radius: 12px;
    border: 3px solid #ffc4d6;

    box-shadow: 0 4px 10px rgba(220, 100, 140, 0.15);
}

/* ราคา */
td:nth-child(3) {
    color: #d85c8a;
    font-weight: 600;
}

/* ปุ่มจัดการ */
td a {
    display: inline-block;

    padding: 7px 14px;
    margin: 3px;

    border-radius: 15px;

    text-decoration: none;

    font-size: 14px;
    font-weight: 600;

    transition: all 0.2s ease;
}

/* ปุ่มแก้ไข */
td a:first-child {
    color: #ffffff;
    background-color: #f39ab8;
    box-shadow: 0 3px 8px rgba(230, 120, 155, 0.2);
}

td a:first-child:hover {
    background-color: #e879a3;
    transform: translateY(-2px);
}

/* ปุ่มลบ */
td a:last-child {
    color: #ffffff;
    background-color: #e88a8a;
    box-shadow: 0 3px 8px rgba(220, 100, 100, 0.15);
}

td a:last-child:hover {
    background-color: #d96b6b;
    transform: translateY(-2px);
}

/* ==========================================
   📱 Responsive
   ========================================== */

@media (max-width: 700px) {

    body {
        padding: 20px 10px;
    }

    table {
        font-size: 13px;
    }

    thead th {
        padding: 10px 5px;
        font-size: 13px;
    }

    td {
        padding: 10px 5px;
    }

    td img {
        width: 80px !important;
        height: 110px;
    }

    td a {
        display: block;
        margin: 4px 0;
    }
}
```

     </style>
</head>
<body>

<div class="header">
        <div class="header-inner">
            <h2>Game shop</h2>
        </div>
        <div class="top-menu">
                <a href="index.php">Home</a>
                <a href="add_game.php">Add</a>
                <a href="game_type.php">Type</a>
                <a href="manage_game.php">manage</a>
        </div>
    </div>

<?php
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);

    include 'action/connect.php';

    $sql = "SELECT * FROM games";

    $result = mysqli_query($con, $sql);
?>

<table border=1>
<thead>
    <th>รหัสเกม</th>
    <th>ชื่อเกม</th>
    <th>ราคา</th>
    <th>ภาพปก</th>
    <th>ประเภท</th>
    <th>จัดการ</th>
</thead>

<?php
    foreach($result as $game){
?>
<tr>
    <td> <?= $game["game_id"] ?> </td>
    <td> <?= $game["game_name"] ?> </td>
    <td> <?= $game["game_price"] ?> </td>
    <td>
    <img
        src="<?= $game["game_cover"] ?>"
        style="width:200px"
    >
    </td>
    <td> <?= $game["type_id"] ?> </td>
    <td>
        <!-- แก้ไข -->
        <a href="edit_game.php?id=<?= $game['game_id'] ?>">แก้ไข</a>
        <!-- ลบ -->
        <a href="action/delete_game.php?id=<?= $game['game_id'] ?>">ลบ</a>
    </td>
</tr>
<?php
}
?>

</table>

<footer class="footer">
        <p>© 2026 Game Shop ✨ | จัดทำโดย นักศึกษาวิทยาลัยอาชีวศึกษา</p>
    </footer>

</body>
</html>