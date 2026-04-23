<?php

class Home extends Controller {
    public function index() {
        $data['judul'] = 'Sistem Penghitungan Profit';
        $firebase = new Firebase();
        $pekerjaans = $firebase->get('pekerjaan');
        $data['pekerjaans'] = $pekerjaans ? $pekerjaans : [];
        $this->view('home/index', $data);
    }

    public function tambah() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $firebase = new Firebase();
            $dataBaru = [
                'kode_pekerjaan'     => $_POST['kode_pekerjaan'],
                'nama_pekerjaan'     => $_POST['nama_pekerjaan'],
                'modal_awal'         => (int)$_POST['modal_awal'],
                'total_pengeluaran'  => 0,
                'tanggal_dibuat'     => date('Y-m-d H:i:s')
            ];
            $firebase->insert('pekerjaan', $dataBaru);
            header('Location: ' . BASEURL . '/index.php?url=home/index');
            exit;
        }
    }

    public function show($id) {
        $id = urldecode($id);
        $data['judul'] = 'Detail Proyek';
        $firebase = new Firebase();
        $pekerjaan = $firebase->get('pekerjaan/' . $id);
        if(!$pekerjaan) {
            header('Location: ' . BASEURL . '/index.php?url=home/index');
            exit;
        }
        $data['id'] = $id;
        $data['p'] = $pekerjaan;
        $data['transaksi'] = isset($pekerjaan['transaksi']) ? $pekerjaan['transaksi'] : [];
        $this->view('home/show', $data);
    }

    public function tambah_pengeluaran($id) {
        $id = urldecode($id);
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $firebase = new Firebase();
            $pekerjaan = $firebase->get('pekerjaan/' . $id);
            if(!$pekerjaan) exit;
            $nominal = (int)$_POST['nominal'];
            $transaksiBaru = [
                'keterangan' => $_POST['keterangan'],
                'nominal'    => $nominal,
                'tanggal'    => date('Y-m-d H:i:s')
            ];
            $firebase->insert('pekerjaan/' . $id . '/transaksi', $transaksiBaru);
            $totalLama = isset($pekerjaan['total_pengeluaran']) ? (int)$pekerjaan['total_pengeluaran'] : 0;
            $totalBaru = $totalLama + $nominal;
            $firebase->update('pekerjaan/' . $id, ['total_pengeluaran' => $totalBaru]);
            header('Location: ' . BASEURL . '/index.php?url=home/show/' . urlencode($id));
            exit;
        }
    }

    public function konfirmasi_pajak($id) {
        $id = urldecode($id);
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $firebase = new Firebase();
            $dataUpdate = [
                'dpp'                => (int)$_POST['dpp'],
                'ppn'                => (int)$_POST['ppn'],
                'pajak_dikonfirmasi' => true
            ];
            $firebase->update('pekerjaan/' . $id, $dataUpdate);
            header('Location: ' . BASEURL . '/home/show/' . urlencode($id));
            exit;
        }
    }

    public function hapus($id) {
        $id = urldecode($id);
        $firebase = new Firebase();
        $firebase->delete('pekerjaan/' . $id);
        header('Location: ' . BASEURL . '/home/index');
        exit;
    }
    }
