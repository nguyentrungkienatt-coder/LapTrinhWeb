<?php
function tinhDiemTongKet(float $a11, float $a12, float $a2): float {
    $tongKet = ($a11 * 0.3) + ($a12 * 0.3) + ($a2 * 0.4);
    return round($tongKet, 2); // Làm tròn 2 chữ số thập phân
}
function phanLoaiSinhVien(float $diemTongKet): string {
    if ($diemTongKet >= 8) {
        return "Giỏi";
    } elseif ($diemTongKet >= 6.5) {
        return "Khá";
    } elseif ($diemTongKet >= 5) {
        return "Trung bình";
    } else {
        return "Yếu";
    }
}
function validateDiem($value, string $tenCot, array &$errors): ?float {
    if ($value === '' || $value === null) {
        $errors[] = "Vui lòng nhập điểm $tenCot.";
        return null;
    }
    if (!is_numeric($value)) {
        $errors[] = "Điểm $tenCot phải là số.";
        return null;
    }
    $diem = (float)$value;
    if ($diem < 0 || $diem > 10) {
        $errors[] = "Điểm $tenCot phải nằm trong khoảng từ 0 đến 10.";
        return null;
    }
    return $diem;
}
danhSachSinhVien = [
    [
        'name'  => 'Nguyễn Trung Kiên',
        'class' => 'CNTTD2025B',
        'A11'   => 8.5,
        'A12'   => 8.0,
        'A2'    => 9.0,
    ],
    [
        'name'  => 'Trần Tấn Sang',
        'class' => 'CNTTD2025B',
        'A11'   => 7.0,
        'A12'   => 9.0,
        'A2'    => 7.5,
    ],
    [
        'name'  => 'Nguyễn Hữu lâm',
        'class' => 'CNTTD2025B',
        'A11'   => 9.0,
        'A12'   => 6.0,
        'A2'    => 5.0,
    ],
    [
        'name'  => 'Nguyễn Minh Hải',
        'class' => 'CNTTD2025B',
        'A11'   => 7.5,
        'A12'   => 7.5,
        'A2'    => 9.0,
    ],
    [
        'name'  => 'Nguyễn Quốc Vượng ',
        'class' => 'CNTTD2025B',
        'A11'   => 9.0,
        'A12'   => 7.5,
        'A2'    => 7.5,
    ],
    [
        'name'  => 'Nguyễn Huyền Diệu',
        'class' => 'CNTTD2025B',
        'A11'   => 7.5,
        'A12'   => 8.0,
        'A2'    => 6.5,
    ],
];
$errors = [];
$ketQuaForm = null;
$oldInput = [
    'name'  => '',
    'class' => '',
    'A11'   => '',
    'A12'   => '',
    'A2'    => '',
$errors = [];
$ketQuaForm = null;
$oldInput = [
    'name'  => '',
    'class' => '',
    'A11'   => '',
    'A12'   => '',
    'A2'    => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $oldInput['name']  = trim($_POST['name'] ?? '');
    $oldInput['class'] = trim($_POST['class'] ?? '');
    $oldInput['A11']   = trim($_POST['A11'] ?? '');
    $oldInput['A12']   = trim($_POST['A12'] ?? '');
    $oldInput['A2']    = trim($_POST['A2'] ?? '');
    if ($oldInput['name'] === '') {
        $errors[] = "Vui lòng nhập họ tên sinh viên.";
    }
    if ($oldInput['class'] === '') {
        $errors[] = "Vui lòng nhập tên lớp.";
    }
    $a11 = validateDiem($oldInput['A11'], 'A11', $errors);
    $a12 = validateDiem($oldInput['A12'], 'A12', $errors);
    $a2  = validateDiem($oldInput['A2'], 'A2', $errors);
    if (empty($errors)) {
        $tongKet  = tinhDiemTongKet($a11, $a12, $a2);
        $phanLoai = phanLoaiSinhVien($tongKet);

        $ketQuaForm = [
            'name'     => $oldInput['name'],
            'class'    => $oldInput['class'],
            'tongKet'  => $tongKet,
            'phanLoai' => $phanLoai,
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý điểm sinh viên</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        h2 {
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 8px;
            margin-top: 30px;
        }
        h2:first-of-type {
            margin-top: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px 12px;
            text-align: center;
        }
        th {
            background-color: #3498db;
            color: #fff;
        }
        td:nth-child(2) {
            text-align: left;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 15px;
        }
        .form-group {
            display: flex;
            flex-direction: column;
        }
        .form-group label {
            font-weight: bold;
            margin-bottom: 5px;
        }
        .form-group input {
            padding: 8px 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
        }
        .btn-submit {
            margin-top: 15px;
            padding: 10px 20px;
            background-color: #2ecc71;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-size: 15px;
            cursor: pointer;
        }
        .btn-submit:hover {
            background-color: #27ae60;
        }
        .error-box {
            background-color: #fdecea;
            color: #c0392b;
            border: 1px solid #f5c6cb;
            padding: 12px 15px;
            border-radius: 4px;
            margin-top: 15px;
        }
        .error-box ul {
            margin: 0;
            padding-left: 20px;
        }
        .result-box {
            background-color: #e8f8f5;
            border: 1px solid #a3e4d7;
            padding: 15px;
            border-radius: 4px;
            margin-top: 15px;
        }
        .result-box p {
            margin: 6px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Yêu cầu 1: Danh sách 6 sinh viên</h2>
        <table>
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Họ và tên</th>
                    <th>Lớp</th>
                    <th>A11 (30%)</th>
                    <th>A12 (30%)</th>
                    <th>A2 (40%)</th>
                    <th>Điểm tổng kết</th>
                    <th>Phân loại</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($danhSachSinhVien as $index => $sv): 
                    $diemTK   = tinhDiemTongKet($sv['A11'], $sv['A12'], $sv['A2']);
                    $phanLoai = phanLoaiSinhVien($diemTK);
                ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars($sv['name']) ?></td>
                    <td><?= htmlspecialchars($sv['class']) ?></td>
                    <td><?= $sv['A11'] ?></td>
                    <td><?= $sv['A12'] ?></td>
                    <td><?= $sv['A2'] ?></td>
                    <td><strong><?= $diemTK ?></strong></td>
                    <td><?= $phanLoai ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <h2>Yêu cầu 2: Nhập thông tin sinh viên</h2>
        <form method="POST" action="" novalidate>
            <div class="form-grid">
                <div class="form-group">
                    <label for="name">Họ và tên:</label>
                    <input type="text" id="name" name="name" value="<?= htmlspecialchars($oldInput['name']) ?>" placeholder="Ví dụ: Nguyễn Văn Nam">
                </div>
                <div class="form-group">
                    <label for="class">Lớp:</label>
                    <input type="text" id="class" name="class" value="<?= htmlspecialchars($oldInput['class']) ?>" placeholder="Ví dụ: CNTT1">
                </div>
                <div class="form-group">
                    <label for="A11">Điểm A11 (30%):</label>
                    <input type="number" step="0.1" min="0" max="10" id="A11" name="A11" value="<?= htmlspecialchars($oldInput['A11']) ?>" placeholder="0 - 10">
                </div>
                <div class="form-group">
                    <label for="A12">Điểm A12 (30%):</label>
                    <input type="number" step="0.1" min="0" max="10" id="A12" name="A12" value="<?= htmlspecialchars($oldInput['A12']) ?>" placeholder="0 - 10">
                </div>
                <div class="form-group">
                    <label for="A2">Điểm A2 (40%):</label>
                    <input type="number" step="0.1" min="0" max="10" id="A2" name="A2" value="<?= htmlspecialchars($oldInput['A2']) ?>" placeholder="0 - 10">
                </div>
            </div>
            <button type="submit" class="btn-submit">Tính điểm &amp; Phân loại</button>
        </form>
        <?php if (!empty($errors)): ?>
            <div class="error-box">
                <strong>Dữ liệu không hợp lệ:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        <?php if ($ketQuaForm !== null): ?>
            <div class="result-box">
                <strong>Kết quả sinh viên vừa nhập:</strong>
                <p>Họ và tên: <strong><?= htmlspecialchars($ketQuaForm['name']) ?></strong> (Lớp: <?= htmlspecialchars($ketQuaForm['class']) ?>)</p>
                <p>Điểm tổng kết: <strong><?= $ketQuaForm['tongKet'] ?></strong></p>
                <p>Phân loại: <strong><?= $ketQuaForm['phanLoai'] ?></strong></p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
