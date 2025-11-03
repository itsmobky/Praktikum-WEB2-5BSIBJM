<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Prodi_model extends CI_Model
{

    public function lihatData()
    {
        return $this->db->get('prodi')->result();
    }

    public function getById($id)
    {
        $query = $this->db->get_where('prodi', ['id_prodi' => $id]);
        return $query->row();
    }

    public function metodeRow($id)
    {
        $query = $this->db->where('id_prodi', $id);
        $query = $this->db->get('prodi');
        return $query->row();
    }

    public function simpan($data)
    {
        return $this->db->insert('prodi', $data);
    }

    public function perbaharui($id, $data)
    {
        return $this->db->update('prodi', $data, ['id_prodi' => $id]);
    }

    public function hapus($id)
    {
        return $this->db->delete('prodi', ['id_prodi' => $id]);
    }

    // Validasi kode prodi unique (kecuali untuk dirinya sendiri saat edit)
    public function checkKodeProdi($kode, $id = null)
    {
        $this->db->where('kode_prodi', $kode);
        if ($id) {
            $this->db->where('id_prodi !=', $id);
        }
        return $this->db->get('prodi')->num_rows() > 0;
    }
}
