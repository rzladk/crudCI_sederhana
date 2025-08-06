<?php
class Produk_model extends CI_Model {

    public function get_all($search = '', $order = 'id', $dir = 'asc') {
        $this->db->like('name', $search);
        $this->db->order_by($order, $dir);
        return $this->db->get('produk')->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where('produk', ['id' => $id])->row();
    }

    public function insert($data) {
        return $this->db->insert('produk', $data);
    }

    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('produk', $data);
    }

    public function delete($id) {
        return $this->db->delete('produk', ['id' => $id]);
    }
}
