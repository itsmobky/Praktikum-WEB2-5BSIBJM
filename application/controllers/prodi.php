<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Prodi extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Prodi_model');
    }

    public function index()
    {
        $data['prodi'] = $this->Prodi_model->lihatData();
        $this->load->view('prodi/prodi_view', $data);
    }

    public function prodi_row($id)
    {
        $data['row'] = $this->Prodi_model->metodeRow($id);
        echo json_encode($data);
    }

    public function resultArray_view($id = null)
    {
        if ($id === null) {
            $data['prodi'] = $this->Prodi_model->lihatData();
        } else {
            $data['prodi'] = [$this->Prodi_model->metodeRow($id)];
        }
        $this->load->view('prodi/resultArray_view', $data);
    }

    public function tambah()
    {
        $this->load->view('prodi/prodi_tambah');
    }

    public function simpan()
    {
        // Validasi
        $this->form_validation->set_rules('kode_prodi', 'Kode Prodi', 'required|max_length[10]');
        $this->form_validation->set_rules('nama_prodi', 'Nama Prodi', 'required|max_length[255]');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('prodi/prodi_tambah');
        } else {
            // Cek kode prodi unique
            if ($this->Prodi_model->checkKodeProdi($this->input->post('kode_prodi'))) {
                $this->session->set_flashdata('error', 'Kode Prodi sudah digunakan!');
                $this->load->view('prodi/prodi_tambah');
                return;
            }

            $data = [
                'kode_prodi' => $this->input->post('kode_prodi'),
                'nama_prodi' => $this->input->post('nama_prodi')
            ];

            if ($this->Prodi_model->simpan($data)) {
                $this->session->set_flashdata('success', 'Data prodi berhasil disimpan!');
            } else {
                $this->session->set_flashdata('error', 'Gagal menyimpan data prodi!');
            }

            redirect('prodi');
        }
    }

    public function edit($id)
    {
        $data['prodi'] = $this->Prodi_model->getById($id);
        if (!$data['prodi']) {
            show_404();
        }
        $this->load->view('prodi/prodi_edit', $data);
    }

    public function perbaharui($id)
    {
        // Validasi
        $this->form_validation->set_rules('kode_prodi', 'Kode Prodi', 'required|max_length[10]');
        $this->form_validation->set_rules('nama_prodi', 'Nama Prodi', 'required|max_length[255]');

        if ($this->form_validation->run() == FALSE) {
            $data['prodi'] = $this->Prodi_model->getById($id);
            $this->load->view('prodi/prodi_edit', $data);
        } else {
            // Cek kode prodi unique (kecuali untuk data yang sedang diedit)
            if ($this->Prodi_model->checkKodeProdi($this->input->post('kode_prodi'), $id)) {
                $this->session->set_flashdata('error', 'Kode Prodi sudah digunakan!');
                $data['prodi'] = $this->Prodi_model->getById($id);
                $this->load->view('prodi/prodi_edit', $data);
                return;
            }

            $data = [
                'kode_prodi' => $this->input->post('kode_prodi'),
                'nama_prodi' => $this->input->post('nama_prodi')
            ];

            if ($this->Prodi_model->perbaharui($id, $data)) {
                $this->session->set_flashdata('success', 'Data prodi berhasil diperbarui!');
            } else {
                $this->session->set_flashdata('error', 'Gagal memperbarui data prodi!');
            }

            redirect('prodi');
        }
    }

    public function hapus($id)
    {
        if ($this->Prodi_model->hapus($id)) {
            $this->session->set_flashdata('success', 'Data prodi berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus data prodi!');
        }
        redirect('prodi');
    }
}
