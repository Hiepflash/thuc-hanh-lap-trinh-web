
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giới thiệu Phạm Đức Hiệp</title>
    <style>
        body {
            font-family: Arial;
            background: #eaf2ff;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px #ccc;
        }

        h1, h2 {
            color: #2563eb;
        }

        .avatar {
            background: #2563eb;
            color: white;
            width: 90px;
            height: 90px;
            border-radius: 50%;
            text-align: center;
            line-height: 90px;
            font-size: 35px;
            margin: auto;
        }

        .center {
            text-align: center;
        }

        .project {
            background: #f1f5f9;
            padding: 15px;
            margin: 12px 0;
            border-radius: 8px;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="center">
        <div class="avatar">H</div>
        <h1>PHẠM ĐỨC HIỆP</h1>
        <p>Sinh viên ngành Công nghệ thông tin</p>
    </div>

    <hr>

    <h2>1. Giới thiệu bản thân</h2>
    <p>
        Xin chào! Mình là Phạm Đức Hiệp.
        Mình yêu thích công nghệ thông tin,
        đặc biệt là lĩnh vực lập trình website.
        Mình luôn cố gắng học hỏi và nâng cao
        kiến thức lập trình.
    </p>

    <h2>2. Kỹ năng</h2>
    <ul>
        <li>HTML, CSS</li>
        <li>JavaScript</li>
        <li>PHP</li>
        <li>MySQL</li>
    </ul>

    <h2>3. Các dự án</h2>

    <div class="project">
        <h3>Website bán hàng</h3>
        <p>Xây dựng website bán hàng bằng PHP và MySQL.</p>
    </div>

    <div class="project">
        <h3>Website quản lý sinh viên</h3>
        <p>Quản lý thông tin và dữ liệu sinh viên.</p>
    </div>

    <div class="project">
        <h3>Hệ thống đặt lịch gặp giảng viên</h3>
        <p>
            Xây dựng website hỗ trợ sinh viên
            đặt lịch tư vấn và hẹn gặp giảng viên.
        </p>
    </div>

    <h2>4. Mục tiêu</h2>
    <p>
        Phát triển kỹ năng lập trình web,
        học hỏi thêm PHP, MySQL và xây dựng
        các sản phẩm có tính ứng dụng thực tế.
    
    </div>

<hr>

<h2>5. BÀI TẬP THỰC HÀNH LẬP TRÌNH WEB</h2>

<p>
    Các bài tập thực hành học phần Lập trình Web
    của sinh viên Phạm Đức Hiệp.
</p>

<style>
.lesson {
    display: block;
    background: #2563eb;
    color: white;
    padding: 13px;
    margin: 10px 0;
    border-radius: 8px;
    text-decoration: none;
}
.lesson:hover {
    background: #1e40af;
}
</style>

<?php for ($i = 1; $i <= 9; $i++): ?>

    <a class="lesson"
       href="Buoi-<?php echo sprintf('%02d', $i); ?>/index.php">
       Bài thực hành buổi <?php echo $i; ?>
    </a>

<?php endfor; ?>
</p>

    <hr>

    <div class="center">
        <p>© 2026 - Phạm Đức Hiệp</p>
</div>

</body>
</html>
