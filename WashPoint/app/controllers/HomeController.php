<?php
class HomeController extends Controller
{
    public function index()
    {
        $services = $this->model('Service')->all();
        $this->view('home/index', ['services' => $services]);
    }
}
