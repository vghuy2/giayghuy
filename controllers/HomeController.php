<?php

class HomeController
{
    public $modelSanPham;
    public $modelTaiKhoan;

    public function __construct()
    {
        $this->modelSanPham = new SanPham();
        $this->modelTaiKhoan = new TaiKhoan();
    }

    public function home()
    {
        $listSanPham = $this->modelSanPham->getAllSanPham();
        require_once './views/home.php';
    }
    public function trangchu()
    {
        echo "day la trang chu";
    }

    public function chiTietSanPham()
    {
        $id = $_GET['id_san_pham'];
        $sanPham = $this->modelSanPham->getDetailSanPham($id);
        $listAnhSanPham = $this->modelSanPham->getListAnhSanPham($id);
        $listBinhLuan = $this->modelSanPham->getBinhLuanFormSanPham($id);
        $listSanPhamCungDanhMuc = $this->modelSanPham->getListSanPhamDanhMuc($sanPham['danh_muc_id']);
        // var_dump($listSanPhamCungDanhMuc);die;

        if ($sanPham) {
            require_once './views/detailSanPham.php';
        } else {
            header("Location: " . BASE_URL);
            exit();
        }
    }

    public function formLogin()
    {
        require_once './views/auth/formLogin.php';
        deleteSessionError();
    }

    public function postLogin()
    {
        if ($_SERVER['REQUEST_METHOD'] == "POST") {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            $result = $this->modelTaiKhoan->checkLogin($email, $password);

            // Nếu đăng nhập thành công → $result sẽ là email
            if ($result == $email) {
                // Lấy lại thông tin user để lưu vào session
                $sql = "SELECT * FROM tai_khoans WHERE email = :email LIMIT 1";
                $stmt = $this->modelTaiKhoan->conn->prepare($sql);
                $stmt->execute(['email' => $email]);
                $userData = $stmt->fetch();

                $_SESSION['user_client'] = $userData;

                header("Location: " . BASE_URL );
                exit();
            }

            // Nếu thất bại → $result là chuỗi báo lỗi
            $_SESSION['error'] = $result;
            $_SESSION['flash'] = true;
            header("Location: " . BASE_URL . '?act=login');
            exit();
        }
    }
    public function addGioHang(){
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            if(isset($_SESSION['user_client'])){
                $mail = $this->modelTaiKhoan->getTaiKhoanFormEmail($_SESSION['user_client']);
                $gioHang = $this->modelGioHang->getGioHangFrommId($email['id']);
            }else{
                var_dump ('Lỗi chưa đăng nhập');
                die();
            }
            $sanPhamId = $_POST['san_pham_id'];
            $so_luong = $_POST['so_luong'];
            
        }
    }
}
?>