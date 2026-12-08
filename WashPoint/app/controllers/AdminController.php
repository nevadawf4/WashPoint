<?php
class AdminController extends Controller
{
    public function __construct()
    {
        $this->requireRole('admin');
    }

    public function index()
    {
        $this->view('admin/index', ['orders' => $this->model('Order')->all(), 'statuses' => Order::STATUS]);
    }

    public function status()
    {
        if ($this->isPost()) {
            $this->model('Order')->updateStatus((int)$_POST['id'], $_POST['status'] ?? '');
            $this->flash('Status pesanan diperbarui.');
        }
        $this->redirect('admin');
    }
}
