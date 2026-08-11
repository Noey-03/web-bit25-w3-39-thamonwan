<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Shop✨</title>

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
                <a href="game_type.php">Type</a>
                <a href="manage_game.php">Manage</a>
        </div>
    </div>
    
    <?php
    //แสดง error
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    
    include 'action/connect.php';

    // เลือกทั้งหมด จาก ตาราง games
    $sql = "SELECT * FROM games";
    $result = mysqli_query($con, $sql);
    ?>

<div class="game-table-container">
    <table class="game-table">
        <thead>
            <tr>
                <th>รหัสเกม</th>
                <th>ชื่อเกม</th>
                <th>ราคา</th>
                <th>ภาพปก</th>
                <th>ประเภท</th>
            </tr>
        </thead>
        <tbody>
            <?php
                foreach($result as $game){
                    ?>
                    <tr>
                        <td class="game-id">🍭 #<?= $game["game_id"]?> </td>
                        <td class="game-name"><?= $game["game_name"]?></td>
                        <td class="price-tag"><?= number_format($game["game_price"])?> ฿</td>
                        <td> 
                            <img 
                                src="<?= $game["game_cover"]?>" 
                                class="game-cover" 
                                alt="Game Cover"
                            >
                        </td>
                        <td> <span class="type-badge">🐾 <?= $game["type_id"]?></span></td>
                    </tr>
                    <?php
                }
            ?>
        </tbody>
    </table>

    <div class="footer-actions">
        <a href="game_type.php" class="btn-room">💖 ประเภทเกม 💖</a>
    </div>
</div>

    <footer class="footer">
        <p>© 2026 Game Shop ✨ | จัดทำโดย นักศึกษาวิทยาลัยอาชีวศึกษา</p>
    </footer>
</body>
</html>