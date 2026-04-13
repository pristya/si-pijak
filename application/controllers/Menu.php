<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property CI_Loader $load
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_Form_validation $form_validation
 * @property CI_DB $db
 * @property CI_Upload $upload
 */

class Menu extends CI_Controller
{


    public function __construct()
    {
        parent::__construct();
        $this->load->model('CartModel');
        $this->load->database();
        $this->load->model('CartModel', 'cartModel');
    }
    public function store()
    {
        $data['title'] = 'Store';
        $data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('menu/store');
        $this->load->view('templates/footer');
    }

    public function peoples()
    {
        $data['title'] = 'Peoples';
        $data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('menu/peoples');
        $this->load->view('templates/footer');
    }


    public function bundling()
    {
        $data['title'] = 'Bundling Packet';
        $data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('menu/bundling');
        $this->load->view('templates/footer');
    }

    public function rental()
    {
        $data['title'] = 'Rental Camera';
        $data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('menu/rental');
        $this->load->view('templates/footer');
    }

    public function add_to_cart()
    {
        // Load session library
        $this->load->library('session');

        // Get the data from AJAX
        $input = json_decode(file_get_contents('php://input'), true);

        // Initialize cart in session if not exists
        if (!$this->session->has_userdata('cart')) {
            $this->session->set_userdata('cart', []);
        }

        // Append new item to the cart
        $cart = $this->session->userdata('cart');
        $cart[] = $input;
        $this->session->set_userdata('cart', $cart);

        // Return success response
        echo json_encode(['success' => true]);
    }

    public function cart()
    {
        // Load session library
        $this->load->library('session');

        // Retrieve cart data from session
        $data['cart'] = $this->session->userdata('cart') ?? [];

        // Add additional data for the views
        $data['title'] = 'Cart';
        $data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();

        // Load views with data
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('menu/cart', $data); // Pass $data to the cart view
        $this->load->view('templates/footer');
    }
    public function process_user_data()
    {
        $this->load->database();
        $this->load->library('upload');

        // Konfigurasi upload file
        $config['upload_path'] = 'assets/img/uploads';
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['max_size'] = 2048; // Maksimal 2MB per file
        $config['file_name'] = uniqid();
        $this->upload->initialize($config);


        // Array untuk menyimpan nama file yang diunggah
        $uploaded_files = [];

        // Proses upload photo
        if (!empty($_FILES['photo']['name'])) {
            if ($this->upload->do_upload('photo')) {
                $uploaded_files['photo'] = $this->upload->data('file_name');
            } else {
                echo json_encode(['success' => false, 'message' => 'Photo upload failed: ' . $this->upload->display_errors('', '')]);
                return;
            }
        }

        // Proses upload photoWithId
        if (!empty($_FILES['photoWithId']['name'])) {
            if ($this->upload->do_upload('photoWithId')) {
                $uploaded_files['photoWithId'] = $this->upload->data('file_name');
            } else {
                echo json_encode(['success' => false, 'message' => 'Photo with ID upload failed: ' . $this->upload->display_errors('', '')]);
                return;
            }
        }

        // Proses upload signature
        if (!empty($_FILES['signature']['name'])) {
            if ($this->upload->do_upload('signature')) {
                $uploaded_files['signature'] = $this->upload->data('file_name');
            } else {
                echo json_encode(['success' => false, 'message' => 'Signature upload failed: ' . $this->upload->display_errors('', '')]);
                return;
            }
        }

        // Ambil data dari POST
        $data = [
            'name' => $this->input->post('name'),
            'nik' => $this->input->post('nik'),
            'gender' => $this->input->post('gender'),
            'address' => $this->input->post('address'),
            'phone' => $this->input->post('phone'),
            'rental_date' => $this->input->post('rentalDate'),
            'rental_duration' => $this->input->post('rentalDuration'),
            'return_date' => $this->input->post('returnDate'),
            'photo' => isset($uploaded_files['photo']) ? $uploaded_files['photo'] : null,
            'photo_with_id' => isset($uploaded_files['photoWithId']) ? $uploaded_files['photoWithId'] : null,
            'signature' => isset($uploaded_files['signature']) ? $uploaded_files['signature'] : null,
        ];

        // Validasi sederhana
        foreach ($data as $key => $value) {
            if (empty($value) && !in_array($key, ['photo', 'photo_with_id', 'signature'])) {
                echo json_encode(['success' => false, 'message' => "Field {$key} is required"]);
                return;
            }
        }

        // Insert data ke database
        if ($this->db->insert('users', $data)) {
            echo json_encode(['success' => true, 'message' => 'Data successfully saved']);
        } else {
            $error = $this->db->error();
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $error['message']]);
        }
    }


    public function remove_from_cart($index)
    {
        $this->load->library('session');

        // Get cart from session
        $cart = $this->session->userdata('cart');

        // Remove item at specified index
        if (isset($cart[$index])) {
            unset($cart[$index]);
            $cart = array_values($cart); // Reindex array
            $this->session->set_userdata('cart', $cart);
        }

        // Redirect back to cart
        redirect('menu/cart');
    }

    public function save_order()
    {
        if ($this->input->method() === 'post') {
            $cartData = json_decode($this->input->raw_input_stream, true);

            if (!empty($cartData)) {
                foreach ($cartData as $item) {
                    // Siapkan data untuk disimpan ke tabel 'cart'
                    $data = [
                        'name' => $item['name'], // Nama produk
                        'price' => floatval(str_replace(['Rp.', ','], '', $item['price'])), // Harga produk
                        'image' => $item['image'], // URL gambar produk
                        'process' => 'Awaiting Confirm', // Status awal
                        'created_at' => date('Y-m-d H:i:s'), // Timestamp
                    ];

                    // Masukkan data ke tabel 'cart'
                    $this->db->insert('cart', $data);
                }

                // Kosongkan cart di session
                $this->session->unset_userdata('cart');

                // Kirimkan respon sukses
                echo json_encode(['success' => true, 'message' => 'Order saved successfully']);
            } else {
                // Jika cart kosong, kirimkan pesan error
                echo json_encode(['success' => false, 'message' => 'Cart is empty']);
            }
        }
    }




    public function order()
    {
        // Ambil data pesanan dari tabel 'cart' dengan status 'Confirmed'
        $data['title'] = 'Manage Orders';
        $data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();

        // Pastikan data 'user' ada sebelum dipassing ke view
        if (empty($data['user'])) {
            $data['user'] = []; // Bisa memberikan array kosong jika tidak ada data user
        }
        $data['orders'] = $this->db->get_where('cart', ['process' => 'Confirmed'])->result_array();  // Ambil data dengan process 'Confirmed'

        // Load tampilan
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('menu/order', $data);
        $this->load->view('templates/footer');
    }
}
