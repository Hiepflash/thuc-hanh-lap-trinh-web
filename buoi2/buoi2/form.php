
<?php
// Ham tinh diem tong ket
function tinhDiem($A11, $A12, $A2) {
    return $A11 * 0.3 + $A12 * 0.3 + $A2 * 0.4;
}

// Ham phan loai
function phanLoai($diem) {
    if ($diem >= 8) {
        return "Gioi";
    } elseif ($diem >= 6.5) {
        return "Kha";
    } elseif ($diem >= 5) {
        return "Trung binh";
    } else {
        return "Khong dat";
    }
}

$name = "";
$class = "";
$A11 = "";
$A12 = "";
$A2 = "";

$errors = [];
$result = false;

// Kiem tra khi nguoi dung nhan nut Gui
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $class = trim($_POST["class"] ?? "");

    $A11 = $_POST["A11"] ?? "";
    $A12 = $_POST["A12"] ?? "";
    $A2 = $_POST["A2"] ?? "";

    // Validate ho ten
    if ($name == "") {
        $errors[] = "Ho ten khong duoc de trong";
    }

    // Validate lop
    if ($class == "") {
        $errors[] = "Lop khong duoc de trong";
    }

    // Validate diem A11
    if ($A11 === "" || !is_numeric($A11) ||
        $A11 < 0 || $A11 > 10) {
        $errors[] = "Diem A11 phai tu 0 den 10";
    }

    // Validate diem A12
    if ($A12 === "" || !is_numeric($A12) ||
        $A12 < 0 || $A12 > 10) {
        $errors[] = "Diem A12 phai tu 0 den 10";
    }

    // Validate diem A2
    if ($A2 === "" || !is_numeric($A2) ||
        $A2 < 0 || $A2 > 10) {
        $errors[] = "Diem A2 phai tu 0 den 10";
    }

    // Neu khong co loi thi tinh diem
    if (empty($errors)) {
        $diem = tinhDiem(
            (float)$A11,
            (float)$A12,
            (float)$A2
        );

        $loai = phanLoai($diem);
        $result = true;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Form sinh vien - Buoi 2</title>
    <style>
        body {
            font-family: Arial;
            margin: 30px;
        }

        input {
            width: 300px;
            padding: 8px;
            margin: 8px 0;
        }

        button {
            padding: 10px 20px;
            background-color: blue;
            color: white;
            border: none;
            cursor: pointer;
        }

        .error {
            color: red;
        }

        .result {
            background-color: #e0ffe0;
            padding: 15px;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<h2>FORM NHAP THONG TIN SINH VIEN</h2>

<?php if (!empty($errors)): ?>
    <div class="error">
        <?php foreach ($errors as $error): ?>
            <p><?= htmlspecialchars($error) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="POST" action="">

    <label>Ho ten sinh vien:</label><br>
    <input type="text" name="name"
        value="<?= htmlspecialchars($name) ?>">
    <br>

    <label>Lop:</label><br>
    <input type="text" name="class"
        value="<?= htmlspecialchars($class) ?>">
    <br>

    <label>Diem A11:</label><br>
    <input type="number" name="A11" min="0" max="10"
        step="0.01"
        value="<?= htmlspecialchars((string)$A11) ?>">
    <br>

    <label>Diem A12:</label><br>
    <input type="number" name="A12" min="0" max="10"
        step="0.01"
        value="<?= htmlspecialchars((string)$A12) ?>">
    <br>

    <label>Diem A2:</label><br>
    <input type="number" name="A2" min="0" max="10"
        step="0.01"
        value="<?= htmlspecialchars((string)$A2) ?>">
    <br><br>

    <button type="submit">Tinh diem</button>

</form>

<?php if ($result): ?>
    <div class="result">
        <h3>KET QUA SINH VIEN</h3>

        <p>Ho ten:
            <?= htmlspecialchars($name) ?>
        </p>

        <p>Diem tong ket:
            <strong><?= number_format($diem, 2) ?></strong>
        </p>

        <p>Phan loai:
            <strong><?= $loai ?></strong>
        </p>
    </div>
<?php endif; ?>

<br>
<a href="index.php">Quay lai danh sach sinh vien</a>

</body>
</html>
