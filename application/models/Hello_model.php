<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Hello_model extends CI_Model
{
    public function hello_nim()
    {
        return "hallo, perkenalkan saya ruli kurniawan NPM 2310020097";
    }

    public function hello_mvc()
    {
       return "ini menggunakan MVC buatan 2310020097";
    }

    public function simpan($data){
        return $this->db->insert('mahasiswa', $data);
    }

}
