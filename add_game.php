<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">

    <style>
 /* =========================
   Edit Game Form Style
========================= */

body{
    background:#fcf6f5;
    color:#5d576b;
    font-family:'Mali', cursive, sans-serif;
    padding:40px;
}

/* กล่องฟอร์ม - จัดกึ่งกลางหน้าจอ */
form{
    max-width:600px;
    margin:40px auto;
    background:#ffffff;
    padding:35px;
    border-radius:25px;
    border:3px solid #ffe3e3;
    box-shadow:0 10px 25px rgba(255,154,158,.15);
    box-sizing: border-box; /* เพิ่มเพื่อไม่ให้ padding ดันขอบ */
}

/* หัวข้อ label */
label{
    display:block;
    margin-bottom:8px;
    color:#ff758c;
    font-size:17px;
    font-weight:700;
    text-align: left; /* จัดข้อความ label ชิดซ้ายให้เท่ากันทุกช่อง */
}

/* ช่องกรอกข้อมูล และ Select */
input,
select{
    width: 100%;
    box-sizing: border-box; /* ป้องกันไม่ให้ padding ทำให้ขนาดกว้างเกินกล่อง */
    padding:12px 15px;
    margin-bottom:20px;
    border:2px solid #ffe3e3;
    border-radius:15px;
    background:#fffafa;
    color:#5d576b;
    font-size:16px;
    font-family:'Mali', cursive;
    outline:none;
    transition:.3s;
}

/* ตอนคลิกช่องกรอก */
input:focus,
select:focus{
    border-color:#ff9a9e;
    background:#ffffff;
    box-shadow:0 0 10px rgba(255,154,158,.3);
}

/* ปุ่มบันทึก */
button{
    display:block;
    width: 200px; /* ปรับขนาดปุ่มให้พอดีคำ */
    margin: 10px auto 0 auto; /* จัดปุ่มให้อยู่กึ่งกลางกล่องฟอร์ม */
    padding:14px;
    border:none;
    border-radius:50px;
    background:linear-gradient(120deg,#ff9a9e,#fecfef);
    color:white;
    font-size:18px;
    font-weight:700;
    font-family:'Mali', cursive;
    cursor:pointer;
    transition:.3s;
}

button:hover{
    transform:translateY(-3px);
    box-shadow:0 8px 20px rgba(255,154,158,.4);
}

button:active{
    transform:scale(.98);
}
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
    
    <form action="action/insert_game.php" method="post">

        <label for="">รหัสเกม</label>
        <input type="text" name="game_id"> <br>

        <label for="">ชื่อเกม</label>
        <input type="text" name="game_name"> <br>

        <label for="">ราคา</label>
        <input type="text" name="game_price"> <br>

        <label for="">ลิงก์ภาพปก</label>
        <input type="text" name="game_cover"> <br>

        <?php
            include 'action/connect.php';

            $sql = "SELECT * FROM game_types";

            $result = mysqli_query($con, $sql);

        ?>
        <label for="">ประเภท</label>
        <select name="type_id" id="">
            <?php
                foreach($result as $type){
                    ?>
                        <option value=" <?= $type["type_id"] ?> "> <?= $type["type_name"] ?> </option>
                    <?php
                }
            ?>
        </select>

        <br>
        <button>บันทึก</button>


    </form>

    <footer class="footer">
        <p>© 2026 Game Shop ✨ | จัดทำโดย นักศึกษาวิทยาลัยอาชีวศึกษา</p>
    </footer>
</body>
</html>