<?php
class Produk extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Produk_model');
        $this->load->helper(['form', 'url']);
    }

    public function index() {
        $search = $this->input->get('search') ?? '';
        $order = $this->input->get('order') ?? 'id';
        $dir = $this->input->get('dir') ?? 'asc';

        $data['produk'] = $this->Produk_model->get_all($search, $order, $dir);
        $this->load->view('produk/index', $data);
    }

    public function tambah() {
        if ($this->input->post()) {
            $data = [
                'name' => $this->input->post('name'),
                'price' => $this->input->post('price'),
                'stock' => $this->input->post('stock'),
                'formula' => $this->input->post('formula'),
                'created_at' => date('Y-m-d H:i:s'),
            ];
            $this->Produk_model->insert($data);
            redirect('produk');
        }
        $this->load->view('produk/form', ['action' => 'tambah']);
    }

    public function edit($id) {
        $produk = $this->Produk_model->get_by_id($id);
        if (!$produk) show_404();

        if ($this->input->post()) {
            $data = [
                'name' => $this->input->post('name'),
                'price' => $this->input->post('price'),
                'stock' => $this->input->post('stock'),
                'formula' => $this->input->post('formula'),
            ];
            $this->Produk_model->update($id, $data);
            redirect('produk');
        }
        $this->load->view('produk/form', ['produk' => $produk, 'action' => 'edit']);
    }

    public function hapus($id) {
        $this->Produk_model->delete($id);
        redirect('produk');
    }

    public function kalkulator() {
        $data['produk'] = $this->Produk_model->get_all();
        $this->load->view('produk/kalkulator', $data);
    }
}
