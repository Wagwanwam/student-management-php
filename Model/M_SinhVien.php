<?php
// MODEL: nơi duy nhất làm việc với bảng sinhvien và khoa. Mọi câu SQL có dữ liệu người dùng đều dùng prepared statement.
include_once(__DIR__ . "/KetNoi.php");
include_once(__DIR__ . "/E_SinhVien.php");

class Model_SinhVien
{
    private $link;

    private const SELECT_SV = "SELECT s.MaSV, s.HoTen, s.GioiTinh, s.MaKhoa, k.TenKhoa
                               FROM sinhvien s JOIN khoa k ON k.MaKhoa = s.MaKhoa";

    public function __construct()
    {
        $this->link = ketNoi();
    }

    private function toEntity($row)
    {
        return new Entity_SinhVien($row["MaSV"], $row["HoTen"], $row["GioiTinh"], $row["MaKhoa"], $row["TenKhoa"]);
    }

    // Danh sách khoa dạng [MaKhoa => TenKhoa], dùng cho ô chọn khoa và để kiểm tra mã khoa hợp lệ
    public function getAllKhoa()
    {
        $rs = mysqli_query($this->link, "SELECT MaKhoa, TenKhoa FROM khoa ORDER BY TenKhoa");
        $ds = [];
        while ($row = mysqli_fetch_assoc($rs)) {
            $ds[$row["MaKhoa"]] = $row["TenKhoa"];
        }
        return $ds;
    }

    // Lấy sinh viên, lọc theo khoa nếu có mã khoa
    public function getSinhVienList($maKhoa = "")
    {
        if ($maKhoa !== "") {
            $stmt = mysqli_prepare($this->link, self::SELECT_SV . " WHERE s.MaKhoa = ? ORDER BY s.MaSV");
            mysqli_stmt_bind_param($stmt, "s", $maKhoa);
        } else {
            $stmt = mysqli_prepare($this->link, self::SELECT_SV . " ORDER BY s.MaSV");
        }
        mysqli_stmt_execute($stmt);
        $rs = mysqli_stmt_get_result($stmt);
        $ds = [];
        while ($row = mysqli_fetch_assoc($rs)) {
            $ds[] = $this->toEntity($row);
        }
        return $ds;
    }

    // 1 sinh viên theo mã, null nếu không có
    public function getSinhVien($maSV)
    {
        $stmt = mysqli_prepare($this->link, self::SELECT_SV . " WHERE s.MaSV = ?");
        mysqli_stmt_bind_param($stmt, "s", $maSV);
        mysqli_stmt_execute($stmt);
        $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        return $row ? $this->toEntity($row) : null;
    }

    // Trùng mã SV thì MySQL ném mysqli_sql_exception mã 1062, Controller sẽ bắt
    public function insertSinhVien($sv)
    {
        $stmt = mysqli_prepare($this->link, "INSERT INTO sinhvien (MaSV, HoTen, GioiTinh, MaKhoa) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $sv->maSV, $sv->hoTen, $sv->gioiTinh, $sv->maKhoa);
        mysqli_stmt_execute($stmt);
    }

    // Không sửa MaSV (khoá chính)
    public function updateSinhVien($sv)
    {
        $stmt = mysqli_prepare($this->link, "UPDATE sinhvien SET HoTen = ?, GioiTinh = ?, MaKhoa = ? WHERE MaSV = ?");
        mysqli_stmt_bind_param($stmt, "ssss", $sv->hoTen, $sv->gioiTinh, $sv->maKhoa, $sv->maSV);
        mysqli_stmt_execute($stmt);
    }

    // true nếu xoá được
    public function deleteSinhVien($maSV)
    {
        $stmt = mysqli_prepare($this->link, "DELETE FROM sinhvien WHERE MaSV = ?");
        mysqli_stmt_bind_param($stmt, "s", $maSV);
        mysqli_stmt_execute($stmt);
        return mysqli_stmt_affected_rows($stmt) > 0;
    }
}
