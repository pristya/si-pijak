<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property CI_Loader $load
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_Form_validation $form_validation
 * @property CI_DB $db
 * @property CI_Model $AdminModel
 * @property CI_Model $Order_model
 */

class Admin extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url', 'form']);
        $this->load->library(['session']);
        $this->load->model('AdminModel');
        $this->load->model('Order_model');
    }

    public function index()
    {
        $data['title'] = 'Manage Orders';
        $data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();

        // Ambil data pesanan dari tabel orders dengan status "Awaiting Confirm"
        $data['orders'] = $this->AdminModel->get_orders_by_status('Awaiting Confirm');

        // Load views
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('admin/index', $data);
        $this->load->view('templates/footer');
    }

    // Menampilkan pesanan yang belum dikonfirmasi
    public function admin_orders()
    {
        $data['title'] = 'Manage Orders';
        $data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();

        // Ambil data pesanan dengan status "Awaiting Confirm"
        $data['orders'] = $this->db->get_where('orders', ['process' => 'Awaiting Confirm'])->result_array();

        // Load views
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('admin/index', $data);
        $this->load->view('templates/footer');
    }

    // Konfirmasi pesanan
    public function confirm_order($id)
    {
        // Periksa apakah ID valid
        if (!$id) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Invalid order ID.</div>');
            redirect('admin/index');  // Kembali ke halaman admin/index
        }

        // Pindahkan pesanan ke status Confirmed
        if ($this->AdminModel->move_order_to_confirmed($id)) {
            $this->session->set_flashdata('message', '<div class="alert alert-success">Order confirmed successfully.</div>');
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Failed to confirm order.</div>');
        }

        redirect('admin/index');  // Kembali ke halaman admin/index
    }
}
