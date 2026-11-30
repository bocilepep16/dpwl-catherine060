<?php
class Login_C extends Controller
{
    public function index()
    {
        $sisipns['psn'] = $this->session->set_flashdata('pesan');
        $this->load->view('login', $sisipns);
    }

    public function penyewa()
    {
        $this->session->set_userdata('userplg', 'penyewa');
        $this->load->view('login');
    }

    
    public function CekLogin()
    {
        $email = $this->load->post('email');
        $password = $this->load->post('pass');
        $cekdata = $this->load->model('Login_M');
        $datauser = $cekdata->ambildata($email);
        if ($datauser && password_verify($password, $datauser['password'])) {
            $this->session->set_userdata('emailuser', $email);
            $this->session->set_flashdata('pesan', 'Login berhasil sebagai ' . $this->session->userdata('emailuser'));
            redirect('Admin_C/index');
            exit();
        }

        $cekdata = $this->load->model('LoginPlg_M');
        $datauser = $cekdata->DataPlg($email);
        if ($datauser && $password === $datauser['sandi060']) {
            $this->session->set_userdata('userplg', 'penyewa');
            $this->session->set_userdata('EmailPlg', $email);
            $this->session->set_userdata('NmPlg', $datauser['nm_lngkp060']);
            $this->session->set_flashdata('pesan', 'Login berhasil...');
            redirect('Shopping/index');
            exit();
        } else {
            $this->session->set_flashdata('pesan', 'Gagal: Silahkan cek user, password Anda...');
            redirect('Login_C/index');
            exit();
        }
    }

    public function keluar()
    {
        $this->session->unset_userdata('userplg');
        $this->session->unset_userdata('EmailPlg');
        $this->session->unset_userdata('NmPlg');
        $this->session->unset_userdata('emailuser');
        $this->session->set_flashdata('pesan', 'Berhasil Logout');
        redirect('Login_C/index');
        exit;
    }
}