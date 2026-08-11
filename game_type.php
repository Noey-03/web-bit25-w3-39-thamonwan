<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ประเภทเกม ✨</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mali:wght@400;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="header">
        <div class="header-inner">
            <h2>Game shop</h2>
        </div>
        <div class="top-menu">
                <a href="index.php">Home</a>
                <a href="add_game.php">Add</a>
                <a href="game_type.php">type</a>
                <a href="manage_game.php">manage</a>
            </div>
    </div>

    
    <?php
        //แสดง error
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);

        include 'action/connect.php';

        $sql = "SELECT * FROM game_types";
        $result = mysqli_query($con, $sql);
    ?>

    <div class="game-table-container">
        
        <h1 class="page-title">🍭 ประเภทเกมทั้งหมด 🍭</h1>

        <table class="game-table">
            <thead>
                <tr>
                    <th>รหัสประเภท</th>
                    <th>ชื่อประเภทเกม</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach($result as $type) { ?>
                    <tr>
                        <td class="game-id">🐾 #<?= $type["type_id"] ?></td>
                        <td class="game-name" style="font-size: 16px;"><?= $type["type_name"] ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        <div class="footer-actions" style="text-align: left;">
            <a href="index.php" class="btn-room" style="background: linear-gradient(120deg, #a1c4fd 0%, #c2e9fb 100%); box-shadow: 0 6px 15px rgba(161, 196, 253, 0.4); font-size: 15px; padding: 10px 25px;">
                🔙 กลับไปหน้าข้อมูลเกม
            </a>
        </div>
    </div>

    <footer class="footer">
        <p>© 2026 Game Shop ✨ | จัดทำโดย นักศึกษาวิทยาลัยอาชีวศึกษา</p>

        <div class="footer-links">
            
            <a href="#">ติดต่อ</a>
        </div>
    </footer>
</body>
</html>