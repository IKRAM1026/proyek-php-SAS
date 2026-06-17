<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ujian</title>
    <link rel="stylesheet" href="Assets/style.css">
</head>
<body>
    
    <h1>Sistem Pengiriman Paket</h1>
    <form method="POST" action=""  >
        <label for="namaPengirim">Nama Pembeli:</label>
        <input type="text" id="namaPengirim" name="namaPengirim"><br><br>

        <label for="alamatPengirim">Alamat:</label>
        <input type="text" id="alamatPengirim" name="alamatPengirim"><br><br>

        <label for="nomorResi">Nomor Resi:</label>
        <input type="text" id="nomorResi" name="nomorResi"><br><br>

        <label for="berat">Berat Paket (Kg):</label>
        <input type="text" id="berat" name="berat" ><br><br>

        <button type="submit">Cek Pengiriman</button>
    </form>


    <h3 id="riwayat">Riwayat Pengiriman Paket</h3>

    <div id="riwayatPengiriman">

        <?php if (empty($_POST['namaPengirim']) || empty($_POST['alamatPengirim']) || empty($_POST['nomorResi']) || empty($_POST['berat'])) { ?>
        <center><h1>TIDAK DAPAT DICETAK</h1></center>
        <?php } else { ?>

        <p><strong>Nama Pembeli:</strong> <span><?php echo $nama; ?></span></p>
        <p><strong>Alamat:</strong> <span><?php echo $alamat; ?></span></p>
        <p><strong>Nomor Resi:</strong> <span><?php echo $paket1->getNomorResi(); ?></span></p>
        <p><strong>Validasi Resi:</strong> <span><?php echo $validasi; ?></span></p>
        <p><strong>Berat Paket:</strong> <span><?php echo $berat; ?> Kg</span></p>
        <p><strong>Kurir:</strong> <span><?php echo $kurir1->namaKurir(); ?></span></p>
        <p><strong>Gudang:</strong> <span><?php echo $gudang1->tempatGudang(); ?></span></p>

<?php } ?>

</div>

    <div id="statusPaket">
        <h3>Status Paket</h3>
        <ul>
            <li><span><?php echo $paket1->cekStatus(); ?></span></li>
            <li><span><?php echo $kurir1->antarPaket(); ?></span></li>
            <li>Dalam Pengiriman </li>
            <li><span><?php echo $paket2->konfirmasiPenerimaan(); ?></span></li>
        </ul>
    </div>

</body>
</html>

<?php

class User {
    
    public $nama;
    public $alamat;

    public function tampilUser() {
        return "Nama Pembeli: " . $this->nama . "<br>" .
               "Alamat: " . $this->alamat;
    }
}
class Pembeli extends User {

    public function lacakPaket(){
        return $this->nama . " sedang melacak paket dengan nomor resi.";
    }
}
class kurir extends User {

    public function namaKurir() {
        return $this->nama;
    }
    public function antarPaket() {
        return "Paket sedang di antar oleh " . $this->nama;
    }
}
class Paket {
    private $nomorResi;
    public $berat;
    public $status;
    public $konfirmasi;

    public function __construct($status, $konfirmasi = "") {
        $this->status = $status;
        $this->konfirmasi = $konfirmasi;
    }

    public function setNomorResi($nomorResi){
        $this->nomorResi = $nomorResi;
    }

    public function getNomorResi(){
        return $this->nomorResi;
    }

    public function cekStatus() {
        return $this->status;
    }
    public function konfirmasiPenerimaan() {
        return $this->konfirmasi;
    }
}
class Gudang {
    
    public $lokasi;

    public function tempatGudang() {
        return $this->lokasi;
    }

}

$kurir1 = new kurir();
$kurir1->nama = "Budi Kurir";
$gudang1 = new Gudang();
$gudang1->lokasi = "Jakarta Selatan";
$paket1 = new Paket("Paket sedang di lacak");
$paket2 = new Paket("Paket telah diterima oleh penerima", "Paket telah diterima oleh penerima");

$nama = isset($_POST['namaPengirim']) ? $_POST['namaPengirim'] : '';
$alamat = isset($_POST['alamatPengirim']) ? $_POST['alamatPengirim'] : '';
$nomorResi = isset($_POST['nomorResi']) ? $_POST['nomorResi'] : '';
$berat = isset($_POST['berat']) ? $_POST['berat'] : '';

$paket1->setNomorResi($nomorResi);

if (empty($nomorResi)) {
    $validasi = "Tidak Valid.";
} else {
    $validasi = "Valid.";
}

?>