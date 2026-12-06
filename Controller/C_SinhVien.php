<?php
// CONTROLLER: điểm vào duy nhất. Mọi link/form đều gửi tới C_SinhVien.php?mod=...
// Nhận yêu cầu -> gọi Model -> chọn View để hiển thị.
session_start();
include_once(__DIR__ . "/../Model/M_SinhVien.php");
include_once(__DIR__ . "/../Model/M_NguoiDung.php");

// In dữ liệu ra HTML an toàn (chống XSS), dùng trong các View
function h($s)
{
    return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8");
}

class Ctrl_SinhVien
{
    private $model;

    public function __construct()
    {
        $this->model = new Model_SinhVien();
    }

    public function invoke()
    {
        $mod = $_GET["mod"] ?? "xem";
        if ($mod === "dangnhap") {
            $this->dangNhap();
            return;
        }
        if (empty($_SESSION["nguoidung"])) {          // chưa đăng nhập thì không vào được trang nào khác
            $this->chuyenHuong("mod=dangnhap");
        }
        switch ($mod) {
            case "dangxuat": $this->dangXuat(); break;
            case "them":     $this->them();     break;
            case "sua":      $this->sua();      break;
            case "xoa":      $this->xoa();      break;
            default:         $this->xem();      break;
        }
    }

    // ---------- ĐĂNG NHẬP / ĐĂNG XUẤT ----------
    private function dangNhap()
    {
        if (!empty($_SESSION["nguoidung"])) {
            $this->chuyenHuong("mod=xem");
        }
        $tenDangNhap = "";
        $loi = "";
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $tenDangNhap = $this->post("tendangnhap");
            $matKhau = is_string($_POST["matkhau"] ?? null) ? $_POST["matkhau"] : "";
            $mNguoiDung = new Model_NguoiDung();
            if ($tenDangNhap !== "" && $matKhau !== "" && $mNguoiDung->kiemTraDangNhap($tenDangNhap, $matKhau)) {
                session_regenerate_id(true);           // đổi mã phiên sau khi đăng nhập (chống chiếm phiên)
                $_SESSION["nguoidung"] = $tenDangNhap;
                $this->chuyenHuong("mod=xem");
            }
            $loi = "Tên đăng nhập hoặc mật khẩu không đúng.";
        }
        include_once(__DIR__ . "/../View/DangNhap.html");
    }

    private function dangXuat()
    {
        $_SESSION = [];
        session_destroy();
        $this->chuyenHuong("mod=dangnhap");
    }

    // ---------- DANH SÁCH (lọc theo khoa) ----------
    private function xem()
    {
        $dsKhoa = $this->model->getAllKhoa();
        $khoa = is_string($_GET["khoa"] ?? null) ? $_GET["khoa"] : "";
        if (!array_key_exists($khoa, $dsKhoa)) {       // chỉ nhận mã khoa có trong CSDL
            $khoa = "";
        }
        $dsSinhVien = $this->model->getSinhVienList($khoa);
        $thongbao = $this->layThongBao();
        include_once(__DIR__ . "/../View/DanhSach.html");
    }

    // ---------- THÊM ----------
    private function them()
    {
        $dsKhoa = $this->model->getAllKhoa();
        $sv = new Entity_SinhVien();
        $loi = [];
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            [$sv, $loi] = $this->docForm($dsKhoa);
            if (!$loi) {
                try {
                    $this->model->insertSinhVien($sv);
                    $this->chuyenHuong("mod=xem&tb=them");
                } catch (mysqli_sql_exception $ex) {
                    if ($ex->getCode() !== 1062) {     // 1062 = trùng khoá chính
                        throw $ex;
                    }
                    $loi[] = "Mã SV " . $sv->maSV . " đã tồn tại.";
                }
            }
        }
        include_once(__DIR__ . "/../View/Them.html");
    }

    // ---------- SỬA ----------
    private function sua()
    {
        $laPost = $_SERVER["REQUEST_METHOD"] === "POST";
        $goc = $this->model->getSinhVien($laPost ? $this->post("masv") : $this->get("id"));
        if (!$goc) {
            $this->chuyenHuong("mod=xem&tb=khongthay");
        }
        $dsKhoa = $this->model->getAllKhoa();
        $sv = $goc;
        $loi = [];
        if ($laPost) {
            [$sv, $loi] = $this->docForm($dsKhoa);
            $sv->maSV = $goc->maSV;                    // không cho đổi mã SV
            if (!$loi) {
                $this->model->updateSinhVien($sv);
                $this->chuyenHuong("mod=xem&tb=sua");
            }
        }
        include_once(__DIR__ . "/../View/Sua.html");
    }

    // ---------- XOÁ ----------
    // GET: hiện thông tin để xác nhận. POST (bấm Xác nhận): xoá thật.
    private function xoa()
    {
        $laPost = $_SERVER["REQUEST_METHOD"] === "POST";
        $sv = $this->model->getSinhVien($laPost ? $this->post("masv") : $this->get("id"));
        if (!$sv) {
            $this->chuyenHuong("mod=xem&tb=khongthay");
        }
        if ($laPost) {
            $daXoa = $this->model->deleteSinhVien($sv->maSV);
            $this->chuyenHuong("mod=xem&tb=" . ($daXoa ? "xoa" : "khongthay"));
        }
        $dsKhoa = $this->model->getAllKhoa();
        include_once(__DIR__ . "/../View/Xoa.html");
    }

    // ---------- Hàm phụ ----------

    // Đọc và kiểm tra form Thêm/Sửa -> [Entity_SinhVien, mảng lỗi]
    private function docForm($dsKhoa)
    {
        $sv = new Entity_SinhVien($this->post("masv"), $this->post("hoten"),
                                  $this->post("gioitinh"), $this->post("makhoa"));
        $loi = [];
        if (!preg_match('/^[A-Za-z0-9]{1,15}$/', $sv->maSV)) {
            $loi[] = "Mã SV chỉ gồm chữ không dấu và số, tối đa 15 ký tự.";
        }
        if ($sv->hoTen === "" || mb_strlen($sv->hoTen) > 100) {
            $loi[] = "Họ tên không được để trống, tối đa 100 ký tự.";
        }
        if (!in_array($sv->gioiTinh, ["Nam", "Nữ"], true)) {
            $loi[] = "Vui lòng chọn giới tính.";
        }
        if (!array_key_exists($sv->maKhoa, $dsKhoa)) {
            $loi[] = "Vui lòng chọn khoa.";
        }
        return [$sv, $loi];
    }

    private function post($ten)
    {
        return is_string($_POST[$ten] ?? null) ? trim($_POST[$ten]) : "";
    }

    private function get($ten)
    {
        return is_string($_GET[$ten] ?? null) ? trim($_GET[$ten]) : "";
    }

    // Đổi mã thông báo trên URL (?tb=...) thành câu hiển thị, chỉ nhận các mã cố định
    private function layThongBao()
    {
        $ds = [
            "them"      => ["ok",  "Đã thêm sinh viên."],
            "sua"       => ["ok",  "Đã lưu thông tin sinh viên."],
            "xoa"       => ["ok",  "Đã xoá sinh viên."],
            "khongthay" => ["loi", "Không tìm thấy sinh viên."],
        ];
        return $ds[$_GET["tb"] ?? ""] ?? null;
    }

    // Post/Redirect/Get: ghi dữ liệu xong thì chuyển trang, F5 không gửi lại form
    private function chuyenHuong($query)
    {
        header("Location: C_SinhVien.php?" . $query);
        exit;
    }
}

$C_SinhVien = new Ctrl_SinhVien();
$C_SinhVien->invoke();
