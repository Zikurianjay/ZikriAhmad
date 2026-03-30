<?php

// Menghubungkan ke database
$koneksi = mysqli_connect("localhost", "root", "", "bukutamu1");
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Mengambil data dari POST
$nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
$instansi = mysqli_real_escape_string($koneksi, $_POST['instansi']);
// -- $email = mysqli_real_escape_string($koneksi, $_POST['email']); 
$no_HP = mysqli_real_escape_string($koneksi, $_POST['no_HP']);
$pesan = mysqli_real_escape_string($koneksi, $_POST['pesan']);

// Menggunakan PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$mail = new PHPMailer(true);

/*try {
     Pengaturan server
   $mail->SMTPDebug = SMTP::DEBUG_OFF;
  $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'mangaramaxim77@gmail.com';
    $mail->Password = 'teuk unlg arae laoh';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port = 465;

    // Penerima
    $mail->setFrom('from@Smansatulubukpakam.sch.id.com', 'Smansatulubukpakam.sch.id');
    $mail->addAddress($email, $nama);

    // Konten
    $mail->isHTML(true);
    $mail->Subject = 'Auto Email Send';
    $mail->Body = 'Halo Nama Saya Zikri Hobi Saya Olahraga, Salam Kenal Yaa..'
*/
   // if ($mail->send()) {
   
        $query = "INSERT INTO bukutamu1 (nama, instansi, email, no_HP, pesan, waktu_hadir) VALUES ('$nama', '$instansi', '$email', '$no_HP', '$pesan', NOW())";
        if (mysqli_query($koneksi, $query)) {
            echo "<script>alert('Pesan sudah tersimpan');window.location='index.php'</script>";
        } else {
            echo "Kesalahan: " . mysqli_error($koneksi);
        }
/*} catch (Exception $e) {
    echo "Pesan tidak dapat dikirim. Kesalahan Mailer: {$mail->ErrorInfo}";
}*/

// Mengirim pesan WhatsApp menggunakan Fonnte
$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => 'https://api.fonnte.com/send',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => array(
        'target' => $no_HP,
        'message' => ' Saya Cinta Roblox'),
    CURLOPT_HTTPHEADER => array(
        'Authorization: VCbZdDa7GTEuNttQfEfF'
    ),
));

$response = curl_exec($curl);

curl_close($curl);
echo $response;
?>
