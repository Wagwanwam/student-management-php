<?php
// Kết nối CSDL dùng chung cho các Model, mỗi request chỉ kết nối 1 lần
function ketNoi()
{
    static $link = null;
    if ($link === null) {
        try {
            $link = mysqli_connect("localhost", "root", "", "TestCNW");
            mysqli_set_charset($link, "utf8mb4");   // hiển thị đúng tiếng Việt
        } catch (mysqli_sql_exception $ex) {
            die("Không thể kết nối CSDL: " . htmlspecialchars($ex->getMessage())
                . "<br>Kiểm tra: đã Start MySQL trong XAMPP và đã Import file database/TestCNW.sql chưa?");
        }
    }
    return $link;
}
