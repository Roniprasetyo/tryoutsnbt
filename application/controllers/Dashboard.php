<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function index()
    {
        $data['title'] = 'Tryout SNBT';
        $data['db_status'] = $this->db->conn_id ? 'Terhubung ke database db_tryout' : 'Database belum terhubung';
        $data['table_count'] = $this->db
            ->where('table_schema', 'db_tryout')
            ->count_all_results('information_schema.tables');

        $this->load->view('dashboard/index', $data);
    }
}
