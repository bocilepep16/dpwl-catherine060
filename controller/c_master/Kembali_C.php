
<?php
class Kembali_C extends Controller
{
    public function index()
    {
        $Kembali = $this->load->model('m_master/Kembali_M');
        $dt['dtkembali'] = $Kembali->daftar_kembali();
        $info['nm_user'] = explode('@', $this->session->userdata('emailuser'))[0];

        $this->load->view('layout/header');
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/daftarkembali_view', $dt);
        $this->load->view('layout/footer');
    }
}
