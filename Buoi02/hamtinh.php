<?php
function tinhDiemTongKet(float $a11, float $a12, float $a2): float {
    $tongKet = ($a11 * 0.3) + ($a12 * 0.3) + ($a2 * 0.4);
    return round($tongKet, 2);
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
