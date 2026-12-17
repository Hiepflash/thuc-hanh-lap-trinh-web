
<?php
// Tao mang gom 5 sinh vien
$sinhviens = [
    [
        "name" => "Nguyen Van An",
        "class" => "CNTT1",
        "A11" => 8,
        "A12" => 9,
        "A2" => 8
    ],
    [
        "name" => "Tran Thi Binh",
        "class" => "CNTT1",
        "A11" => 7,
        "A12" => 8,
        "A2" => 7
    ],
    [
        "name" => "Le Van Cuong",
        "class" => "CNTT2",
        "A11" => 5,
        "A12" => 6,
        "A2" => 5
    ],
    [
        "name" => "Pham Thi Dung",
        "class" => "CNTT2",
        "A11" => 9,
        "A12" => 9,
        "A2" => 10
    ],
    [
        "name" => "Hoang Van Em",
        "class" => "CNTT3",
        "A11" => 4,
        "A12" => 5,
        "A2" => 4
    ]
];

// Ham tinh diem tong ket
function tinhDiem($A11, $A12, $A2) {
    return $A11 * 0.3 + $A12 * 0.3 + $A2 * 0.4;
}

// Ham phan loai sinh vien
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
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sach sinh vien - Buoi 2</title>
    <style>
        body {
            font-family: Arial;
            margin: 30px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: lightblue;
        }
    </style>
</head>
<body>

<h2>DANH SACH SINH VIEN</h2>

<table>
    <tr>
        <th>STT</th>
        <th>Ho ten</th>
        <th>Lop</th>
        <th>A11 (30%)</th>
        <th>A12 (30%)</th>
        <th>A2 (40%)</th>
        <th>Diem tong ket</th>
        <th>Phan loai</th>
    </tr>

    <?php foreach ($sinhviens as $key => $sv): ?>
        <?php
            $diem = tinhDiem(
                $sv["A11"],
                $sv["A12"],
                $sv["A2"]
            );
        ?>
        <tr>
            <td><?= $key + 1 ?></td>
            <td><?= htmlspecialchars($sv["name"]) ?></td>
            <td><?= htmlspecialchars($sv["class"]) ?></td>
            <td><?= $sv["A11"] ?></td>
            <td><?= $sv["A12"] ?></td>
            <td><?= $sv["A2"] ?></td>
            <td><?= number_format($diem, 2) ?></td>
            <td><?= phanLoai($diem) ?></td>
        </tr>
    <?php endforeach; ?>

</table>

<br>
<a href="form.php">Nhap thong tin sinh vien</a>

</body>
</html>
