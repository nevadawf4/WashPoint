<?php
class CustomerController extends Controller
{
    public function __construct()
    {
        $this->requireRole('pelanggan');
    }

    public function index()
    {
        $orders = $this->model('Order')->byUser($_SESSION['user']['id']);
        $this->view('customer/index', ['orders' => $orders]);
    }

    public function order()
    {
        $serviceModel = $this->model('Service');
        if ($this->isPost()) {
            $service = $serviceModel->find((int)($_POST['service_id'] ?? 0));
            $berat = (float)($_POST['berat'] ?? 0);
            $alamat = trim($_POST['alamat'] ?? '');

            if (!$service || $berat <= 0 || $alamat === '') {
                $this->flash('Lengkapi layanan, estimasi berat, dan alamat.', 'error');
                $this->redirect('customer/order');
            }
            $total = $berat * $service['harga_per_kg'];
            $this->model('Order')->create(
                $_SESSION['user']['id'], $service['id'], $berat, $total, $alamat, trim($_POST['catatan'] ?? '')
            );
            $this->flash('Pesanan berhasil dibuat.');
            $this->redirect('customer');
        }
        $this->view('customer/order', ['services' => $serviceModel->all()]);
    }
}
