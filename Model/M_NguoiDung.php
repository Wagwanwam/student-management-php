<?php
// MODEL: kiểm tra đăng nhập với bảng nguoidung (mật khẩu đã băm bằng password_hash)
include_once(__DIR__ . "/KetNoi.php");

class Model_NguoiDung
{
    private $link;

    public function __construct()
    {
        $this->link = ketNoi();
    }

    public function kiemTraDangNhap($tenDangNhap, $matKhau)
    {
        $stmt = mysqli_prepare($this->link, "SELECT MatKhau FROM nguoidung WHERE TenDangNhap = ?");
        mysqli_stmt_bind_param($stmt, "s", $tenDangNhap);
        mysqli_stmt_execute($stmt);
        $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        return $row && password_verify($matKhau, $row["MatKhau"]);
    }
}
