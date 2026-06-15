<?php 

class Folder {
	
	public function kosongkan($folder_path) {
        // $folder_path = './uploads/'; // Ganti dengan path folder yang ingin kamu kosongkan
        $time_limit = time() - 3600; // Waktu satu jam yang lalu dari waktu saat ini

        // Cek apakah folder ada
        if (is_dir($folder_path)) {
            // Loop untuk menghapus semua file di folder
            $files = glob($folder_path . '*'); // Ambil semua file dalam folder
            foreach ($files as $file) {
                if (is_file($file)) {
                    $file_mod_time = filemtime($file); // Waktu modifikasi file
                    // Jika file dimodifikasi dalam satu jam terakhir, hapus
                    if ($file_mod_time >= $time_limit) {
                        unlink($file);
                        echo "File {$file} berhasil dihapus.<br>";
                    }
                }
            }
            echo "Folder berhasil dikosongkan.";
            // exit;
        } else {
            echo "Folder tidak ditemukan.";
        }
    }
}

