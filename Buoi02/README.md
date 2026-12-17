# Bài tập PHP: Quản lý điểm sinh viên

## Nội dung thực hiện
- Tạo mảng gồm 5 sinh viên với các thuộc tính: `name`, `class`, `A11` (30%), `A12` (30%), `A2` (40%).
- Xây dựng hàm `tinhDiemTongKet()` tính điểm tổng kết học phần.
- Xây dựng hàm `phanLoaiSinhVien()` phân loại kết quả:
  - Giỏi: `>= 8`
  - Khá: `>= 6.5`
  - Trung bình: `>= 5`
  - Yếu: `< 5`
- **Yêu cầu 1:** In danh sách 5 sinh viên ra bảng.
- **Yêu cầu 2:** Form nhập thông tin sinh viên có validate dữ liệu phía server, sau đó hiển thị tên, điểm tổng kết và phân loại.

## Cách chạy
1. Đặt thư mục vào `htdocs` (XAMPP) hoặc `www` (Laragon).
2. Hoặc chạy nhanh bằng terminal tại thư mục dự án:
   ```bash
   php -S localhost:8000
