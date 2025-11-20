<?php

require_once('C:\xampp\htdocs\tcpdf\tcpdf.php');
$koneksi = mysqli_connect("localhost:3307", "root", "", "pa1");

function createDataDisplay($data, $type) {
    $html = '<div style="display: flex; flex-wrap: wrap;">';
    $index = 1; // Mulai dari 1.1
        foreach ($data as $row) {
            $html .= '<div style="solid #ddd; padding: 20px; margin: 3px; width: 50%; box-sizing: border-box;">';
            if ($type == 'undangan') {
                $html .= '<h2 style="font-size: 14px; margin: 10000px 0 1px 0;">' . $index . '. Data Undangan</h2>';
                $html .= '<p><strong>Status:</strong> ' . $row['status'] . '</p>';
                $html .= '<p><strong>ParBoru:</strong> ' . $row['parboru'] . '</p>';
                $html .= '<p><strong>ParAnak:</strong> ' . $row['paranak'] . '</p>';
            } elseif ($type == 'jambar') {
                $html .= '<h2 style="font-size: 14px; margin: 10000px 0 1px 0;">' . $index . '. Data Jambar</h2>';
                $html .= '<p><strong>Jambar:</strong> ' . $row['jambar'] . '</p>';
                $html .= '<p><strong>Penerima:</strong> ' . $row['penerima'] . '</p>';
            } elseif ($type == 'ulos') {
                $html .= '<h2 style="font-size: 14px; margin: 10000px 0 1px 0;">' . $index . '. Data Ulos</h2>';
                $html .= '<p><strong>Nama:</strong> ' . $row['nama'] . '</p>';
                $html .= '<p><strong>Pemberi:</strong> ' . $row['pemberi'] . '</p>';
                $html .= '<p><strong>Penerima:</strong> ' . $row['penerima'] . '</p>';
            }
            $html .= '</div>';
            $index++;
        }
        $html .= '</div>';
        return $html;
    }

if (isset($_POST['submitUndangan']) || isset($_POST['submitJambar']) || isset($_POST['submitUlos'])) {
  $query = "SELECT status, parboru, paranak FROM undangan";
    $result = mysqli_query($koneksi, $query);
    $query = "SELECT jambar, penerima FROM jambar";
    $result = mysqli_query($koneksi, $query);
    $query = "SELECT status, parboru, paranak FROM undangan";
    $result = mysqli_query($koneksi, $query);




    
    if ($result) {
        $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
        $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(20, 20, 20);
        $pdf->AddPage();
        $pdf->SetFont('helvetica', '', 10);

        if (isset($_POST['submitUndangan'])) {
            $html = createDataDisplay($data, 'undangan');
            $filename = 'data_undangan.pdf';
        } elseif (isset($_POST['submitJambar'])) {
            $html = createDataDisplay($data, 'jambar');
            $filename = 'data_jambar.pdf';
        } elseif (isset($_POST['submitUlos'])) {
            $html = createDataDisplay($data, 'ulos');
            $filename = 'data_ulos.pdf';
        }

        $pdf->writeHTML($html, true, false, true, false, '');

        ob_end_clean();
        $pdf->Output($filename, 'D');
        exit(); // pastikan untuk keluar setelah mengirim file
    } else {
        ob_end_clean(); // pastikan buffer output dibersihkan
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>