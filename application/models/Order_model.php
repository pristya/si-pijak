<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property CI_Loader $load
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_Form_validation $form_validation
 * @property CI_DB $db
 * @property CI_Model $AdminModel
 */

class Order_model extends CI_Model
{
    // Mengupdate status pesanan di tabel cart    
    public function __construct()
    {
        parent::__construct();
    }

    public function update_order_process($order_id, $process)
    {
        $data = ['process' => $process]; // Mengubah kolom 'process'
        $this->db->where('id', $order_id);
        $this->db->update('cart', $data);
    }



    // Memindahkan pesanan ke tabel 'orders' (jika diperlukan)
    public function move_to_orders($order_id)
    {
        // Mendapatkan detail pesanan dari tabel cart
        $this->db->where('id', $order_id);
        $order = $this->db->get('cart')->row_array();

        // Memasukkan pesanan ke tabel 'orders'
        if ($order) {
            $this->db->insert('orders', [
                'name' => $order['name'],
                'price' => $order['price'],
                'image' => $order['image'],
                'status' => 'confirmed',
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            // Opsional: menghapus pesanan dari tabel cart
            $this->db->where('id', $order_id);
            $this->db->delete('cart');
        }
    }
}