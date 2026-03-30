<?php
if (isset($_GET['file'])) {
    $fileName = basename($_GET['file']); // Keamanan: membersihkan path
    $filePath = 'uploads/' . $fileName;

    if (!empty($fileName) && file_exists($filePath)) {
        // Atur Header agar browser mendownload file
        header("Cache-Control: public");
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$fileName");
        header("Content-Type: application/zip");
        header("Content-Transfer-Encoding: binary");

        // Baca file dan kirim ke output buffer
        readfile($filePath);
        exit;
    } else {
        echo "File tidak ditemukan.";
    }
}
?>