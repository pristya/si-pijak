<?php
defined('BASEPATH') or exit('No direct script access allowed');

class AdminModel extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Pindahkan pesanan ke status Confirmed
     *
     * @param int $id ID pesanan
     * @return bool True jika berhasil, False jika gagal
     */
    public function move_order_to_confirmed($id)
    {
        // Update status pesanan ke 'Confirmed'
        $this->db->where('id', $id);
        return $this->db->update('cart', ['process' => 'Confirmed']);
    }

    /**
     * Ambil semua pesanan dengan status tertentu
     *
     * @param string $status
     * @return array
     */
    public function get_orders_by_status($status)
    {
        $query = $this->db->get_where('cart', ['process' => $status]);
        return $query->result_array();
    }
}
