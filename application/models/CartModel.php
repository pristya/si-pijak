<?php
defined('BASEPATH') or exit('No direct script access allowed');

class CartModel extends CI_Model
{

    // Fungsi untuk menambahkan item ke tabel cart
    public function add_cart($data)
    {
        return $this->db->insert('cart', $data);
    }

    // Fungsi untuk mengambil semua item dari cart
    public function get_cart()
    {
        return $this->db->get('cart')->result();
    }

    // Fungsi untuk memindahkan item dari cart ke orders
    public function place_order()
    {
        $cart_items = $this->get_cart();
        foreach ($cart_items as $item) {
            $order_data = [
                'id' => $item->id,
                'name' => $item->name,
                'category' => $item->category,
                'price' => $item->price,
                'total' => $item->total
            ];
            $this->db->insert('order', $order_data);
        }
        $this->db->empty_table('cart'); // Kosongkan cart setelah order dibuat
    }

}
