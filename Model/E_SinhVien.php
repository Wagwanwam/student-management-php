<?php
// ENTITY: 1 đối tượng = 1 sinh viên (kèm tên khoa để hiển thị)
class Entity_SinhVien
{
    public $maSV;
    public $hoTen;
    public $gioiTinh;
    public $maKhoa;
    public $tenKhoa;

    public function __construct($maSV = "", $hoTen = "", $gioiTinh = "Nam", $maKhoa = "", $tenKhoa = "")
    {
        $this->maSV     = $maSV;
        $this->hoTen    = $hoTen;
        $this->gioiTinh = $gioiTinh;
        $this->maKhoa   = $maKhoa;
        $this->tenKhoa  = $tenKhoa;
    }
}
