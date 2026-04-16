<!DOCTYPE html>
<html lang="id">
<head>
        <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"
        <title>Modul Pertemuan 2</title>
        <style>
            body {
                font-family: arial sans-serif;
                background-color: #f4f4f4;
                margin: 0;
                padding: 0;
            }
            .container {
                width: 80%;
                margin: 40px auto;
                background: #fff;
                padding: 20px;
                border: 1px solid #ccc;
            }
            .box {
                border: 1px solid #999;
                padding: 15px;
                display: flex;
                align-items: center;
                gap: 20px;
            }
            
            .title h2 {
                font-size: 20px;
                margin-top: 15px 0 0 0;
                font-weight: normal;
                align-items: center;
            }
            .desc {
                text-align: center;
                font-size: 15px;
                margin-top: 10px;
                color: #444;
            }
            hr {
                margin-top: 10px;
            }
        </style>
    </head>
    <body>
        
    <div class="container">
        <div class="box">
            <img src="Logo_unsiq.jpg" alt="logo" ,  width="100">

             <div class="title">
                 <?php
                    echo "<h1>Selamat Datang di Mata Kuliah Pemrograman Web</h1>";
                    echo "<h2>Pertemuan 2: HTML Dasar</h2>";
                    ?>
            </div>
        </div>
    <div class="desc">
           <?php 
                echo "Mata Kuliah ini memperkenalkan dasar-dasar pemrograman web menggunakan HTML, CSS, dan JavaScript.<br>";
                echo "Pada pertemuan ini, kita fokus pada struktur dan elemen dasar HTML.";
            ?>
             
    </div>
    <hr>
    
            <p>HTML adalah bahasa markup yang digunakan untuk membuat struktur halaman web. Dengan HTML, kita bisa menampilkan teks, gambar dan link secara<br>
            terorganisir, Untuk informasi lengkap dari HTML dapat kunjungi link berikut <a href="itkampus.com/pengertian-html/">Penjelasan HTML</a></p>
            <h3>Topik Utama Pertemuan Ini:</h3>
            <ul>
                <li>Struktur HTML</li>
                <li>List (Unordered dan Ordered)</li>
                <li>Link dan Gambar</li>
                <li>Tabel</li>
            </ul>
            <h3>Langkah Praktikum:</h3>
            <ol>
                <li>Buat file index.php</li>
                <li>Tulis Kode HTML</li>
                <li>Simpan dan Buka Browser</li>
                <ul>    
                    <li>buka xampp</li>
                    <li>nyalakan server</li>
                    <li>buka Browser dengan url localhost/</li>
                </ul>
                <li>Verifikasi Berhasil</li>
            </ol>
             
    </div>

            
     </body>
     
     

</html>