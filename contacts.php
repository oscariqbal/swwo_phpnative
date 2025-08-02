<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Satria Wijaya Wedding Organizer</title>
    <link rel="stylesheet" href="contactstyle.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400..800;1,400..800&display=swap" rel="stylesheet">
    <link rel="icon" href="img/logo2.png">

</head>
<body>
    <nav>
        <a href="home.php">HOME</a>
        <div class="dropdown">
            <a href="services.php" class="dropbtn">SERVICES</a>
            <div class="dropdown-content">
                <a href="cathering.php">Cathering</a>
                <a href="decoration.php">Decoration</a>
                <a href="mc.php">MC</a>
                <a href="mua.php">MUA</a>
                <a href="soundsystem.php">Sound System</a>
                <a href="venue.php">Venue</a>
            </div>
        </div>
        <a href="home.php" class="logo-link"><img src="img/logo.png" alt="Logo"></a>
        <a href="about.php">ABOUT</a>
        <a href="contacts.php">CONTACTS</a>
    </nav>
    <header>
        <div class="wahyu-maeng"><img src="img/Contact/Nikahrev.png" alt=""></div>
        <div class="header-contact"><p style="font-size: 45; cursor: default;">Make your wedding dream come true <br>by filling this form</p>
            <p style="font-size: 20; cursor: default;">Feel free to ask more details about service you will get</p>
        </div>
    </header>
    <!-- Bagian Utama -->
    <div class="container">
        <!-- Bagian Formulir -->
        <div class="form-container">
            <!-- Button SUbmit -->
            <form action="contacts_action.php" method="post">
                <!-- Tata letak formulir -->
                <div class="form-row">
                    <div class="form-column">
                        <label for="nama_pria">Nama Pengantin Pria</label>
                        <input type="text" id="nama_pria" name="nama_pria" required>
                    </div>
                    <div class="form-column">
                        <label for="nama_wanita">Nama Pengantin Wanita</label>
                        <input type="text" id="nama_wanita" name="nama_wanita" required>
                    </div>
                </div>
                <label for="nomor_kontak">Nomor kontak yang bisa dihubungi</label>
                <input type="text" id="nomor_kontak" name="nomor_kontak" required>

                <label for="tanggal_acara">Rencana Tanggal Acara</label>
                <input type="date" id="tanggal_acara" name="tanggal_acara" required>

                <label for="lokasi_acara">Lokasi Acara</label>
                <input type="text" id="lokasi_acara" name="lokasi_acara" required>

                <label for="paket">Jenis layanan yang dibutuhkan</label>
                <select id="paket" name="paket" required>
                    <option value="">—Pilih salah satu—</option>
                </select>
                <!--<select id="paket" name="paket" required>
                    <option value="">—Pilih salah satu—</option>
                    <option value="Paket A">Paket A</option>
                    <option value="Paket B">Paket B</option>
                    <option value="Paket C">Paket C</option>
                </select>-->
                <label for="pesan">Pesan</label>
                <textarea id="pesan" name="pesan" rows="4"></textarea>
                <input type="submit" value="Submit">
            </form>
        </div>
        <!-- Bagain Informasi Perusahaan -->
        <div class="info-container">
            <div class="address">
                <h2>Address</h2><br>
                <p>Satria Wijaya Wedding Planner<br>Tegalwatu, Tegalroso, Kec. Parakan, Kabupaten Temanggung, Jawa Tengah 56254</p>
            </div>
            <div class="contact-info">
                <h2>Phone</h2><br>
                <p>+62 895 6051 13820</p><br>

                <h2>Email</h2><br>
                <p>swweddingorganizer@gmail.com</p>
            </div>
                <h2>Social Media</h2>
                <!-- Link Logo Socmed -->
                <div class="socmed-contact">
                   <div class="ig"><a href="https://www.instagram.com/gustantyo_p" target="_blank" rel="noopener noreferrer">
                    <svg width="30" height="30" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <g clip-path="url(#clip0_1_512)">
                      <path d="M15 2.70117C19.0078 2.70117 19.4824 2.71875 21.0586 2.78906C22.5234 2.85352 23.3145 3.09961 23.8418 3.30469C24.5391 3.57422 25.043 3.90234 25.5645 4.42383C26.0918 4.95117 26.4141 5.44922 26.6836 6.14648C26.8887 6.67383 27.1348 7.4707 27.1992 8.92969C27.2695 10.5117 27.2871 10.9863 27.2871 14.9883C27.2871 18.9961 27.2695 19.4707 27.1992 21.0469C27.1348 22.5117 26.8887 23.3027 26.6836 23.8301C26.4141 24.5273 26.0859 25.0313 25.5645 25.5527C25.0371 26.0801 24.5391 26.4023 23.8418 26.6719C23.3145 26.877 22.5176 27.123 21.0586 27.1875C19.4766 27.2578 19.002 27.2754 15 27.2754C10.9922 27.2754 10.5176 27.2578 8.94141 27.1875C7.47656 27.123 6.68555 26.877 6.1582 26.6719C5.46094 26.4023 4.95703 26.0742 4.43555 25.5527C3.9082 25.0254 3.58594 24.5273 3.31641 23.8301C3.11133 23.3027 2.86523 22.5059 2.80078 21.0469C2.73047 19.4648 2.71289 18.9902 2.71289 14.9883C2.71289 10.9805 2.73047 10.5059 2.80078 8.92969C2.86523 7.46484 3.11133 6.67383 3.31641 6.14648C3.58594 5.44922 3.91406 4.94531 4.43555 4.42383C4.96289 3.89648 5.46094 3.57422 6.1582 3.30469C6.68555 3.09961 7.48242 2.85352 8.94141 2.78906C10.5176 2.71875 10.9922 2.70117 15 2.70117ZM15 0C10.9277 0 10.418 0.0175781 8.81836 0.0878906C7.22461 0.158203 6.12891 0.416016 5.17969 0.785156C4.18945 1.17187 3.35156 1.68164 2.51953 2.51953C1.68164 3.35156 1.17188 4.18945 0.785156 5.17383C0.416016 6.12891 0.158203 7.21875 0.0878906 8.8125C0.0175781 10.418 0 10.9277 0 15C0 19.0723 0.0175781 19.582 0.0878906 21.1816C0.158203 22.7754 0.416016 23.8711 0.785156 24.8203C1.17188 25.8105 1.68164 26.6484 2.51953 27.4805C3.35156 28.3125 4.18945 28.8281 5.17383 29.209C6.12891 29.5781 7.21875 29.8359 8.8125 29.9062C10.4121 29.9766 10.9219 29.9941 14.9941 29.9941C19.0664 29.9941 19.5762 29.9766 21.1758 29.9062C22.7695 29.8359 23.8652 29.5781 24.8145 29.209C25.7988 28.8281 26.6367 28.3125 27.4688 27.4805C28.3008 26.6484 28.8164 25.8105 29.1973 24.8262C29.5664 23.8711 29.8242 22.7813 29.8945 21.1875C29.9648 19.5879 29.9824 19.0781 29.9824 15.0059C29.9824 10.9336 29.9648 10.4238 29.8945 8.82422C29.8242 7.23047 29.5664 6.13477 29.1973 5.18555C28.8281 4.18945 28.3184 3.35156 27.4805 2.51953C26.6484 1.6875 25.8105 1.17188 24.8262 0.791016C23.8711 0.421875 22.7813 0.164063 21.1875 0.09375C19.582 0.0175781 19.0723 0 15 0Z" fill="#803D3B"/>
                      <path d="M15 7.29492C10.7461 7.29492 7.29492 10.7461 7.29492 15C7.29492 19.2539 10.7461 22.7051 15 22.7051C19.2539 22.7051 22.7051 19.2539 22.7051 15C22.7051 10.7461 19.2539 7.29492 15 7.29492ZM15 19.998C12.2402 19.998 10.002 17.7598 10.002 15C10.002 12.2402 12.2402 10.002 15 10.002C17.7598 10.002 19.998 12.2402 19.998 15C19.998 17.7598 17.7598 19.998 15 19.998Z" fill="#803D3B"/>
                      <path d="M24.8086 6.99027C24.8086 7.98636 24 8.7891 23.0098 8.7891C22.0137 8.7891 21.2109 7.9805 21.2109 6.99027C21.2109 5.99417 22.0195 5.19144 23.0098 5.19144C24 5.19144 24.8086 6.00003 24.8086 6.99027Z" fill="#803D3B"/>
                      </g>
                      <defs>
                      <clipPath id="clip0_1_512">
                      <rect width="30" height="30" fill="white"/>
                      </clipPath>
                      </defs>
                    </svg>
                    </a></div>
                    <div class="instatulis">Instagram</div>
                    <div class="tt"><a href="https://tiktok.com/@qustantyo" target="_blank" rel="noopener noreferrer">
                    <svg width="30" height="30" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M20.0331 9.62918C21.9628 11.013 24.3258 11.8273 26.8781 11.8273V7.94725C25.4535 7.6427 24.1922 6.89553 23.2439 5.85627C21.6207 4.83977 20.4512 3.16278 20.1083 1.19998H16.5301V20.8883C16.522 23.1835 14.6659 25.042 12.377 25.042C11.0282 25.042 9.82993 24.3968 9.07103 23.3973C7.71586 22.7109 6.78654 21.3017 6.78654 19.6743C6.78654 17.3727 8.64569 15.5066 10.9395 15.5066C11.379 15.5066 11.8026 15.5752 12.1999 15.7018V11.7793C7.27401 11.8814 3.31238 15.9207 3.31238 20.8884C3.31238 23.3683 4.29892 25.6163 5.90008 27.2589C7.34456 28.2323 9.08344 28.8 10.9543 28.8C15.9684 28.8 20.0332 24.7207 20.0332 19.6886V9.62918H20.0331Z" fill="#803D3B"/>
                      <path d="M26.8782 7.94725V6.89811C25.5934 6.90006 24.3339 6.53899 23.2439 5.85617C24.2088 6.91633 25.4794 7.64733 26.8782 7.94725ZM20.1084 1.19998C20.0757 1.01239 20.0505 0.823564 20.0331 0.634017V0H15.0925V19.6885C15.0846 21.9835 13.2287 23.842 10.9395 23.842C10.2675 23.842 9.63298 23.6819 9.07106 23.3974C9.82996 24.3968 11.0282 25.0419 12.3771 25.0419C14.6658 25.0419 16.5221 23.1836 16.5301 20.8884V1.19998H20.1084ZM12.2002 11.7793V10.6624C11.7873 10.6057 11.3711 10.5773 10.9544 10.5775C5.93989 10.5774 1.875 14.6567 1.875 19.6885C1.875 22.8432 3.47258 25.6233 5.90021 27.2587C4.29905 25.6162 3.31251 23.368 3.31251 20.8883C3.31251 15.9207 7.27404 11.8814 12.2002 11.7793Z" fill="#803D3B"/>
                    </svg>
                    </a></div>
                    <div class="tiktoktulis">Tiktok</div>
                </div>
        </div>
    </div>
    <!--
    <div id="popupSuccess" class="popup">
        <p>Data berhasil disimpan!</p>
    </div>
    <div id="popupError" class="popup">
        <p>Gagal menyimpan data.</p>
    </div>
    -->
    <!-- Bagian Maps Lokasi Perusahaan -->
    <div class="maps"><iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.7551227485806!2d110.08351097454596!3d-7.268683471420152!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e70779aa2abbc83%3A0x48ccf85e98ab26ed!2sSatria%20Wijaya%20Wedding%20Organizer!5e0!3m2!1sid!2sid!4v1715680310635!5m2!1sid!2sid" width="1120" height="400" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>
    <div class="footnav">
        <a href="home.php">HOME</a>
        <a href="services.php">SERVICES</a>
        <a href="home.php" class="logo-link2"><img src="img/logo.png" alt=""></a>
        <a href="about.php">ABOUT</a>
        <a href="contacts.php">CONTACTS</a>
    </div>
    
    <div class="socmed">
        <a href="https://www.instagram.com/"Isi"/" target="_blank" rel="noopener noreferrer">
            <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
              <g clip-path="url(#clip0_1_512)">
              <path d="M15 2.70117C19.0078 2.70117 19.4824 2.71875 21.0586 2.78906C22.5234 2.85352 23.3145 3.09961 23.8418 3.30469C24.5391 3.57422 25.043 3.90234 25.5645 4.42383C26.0918 4.95117 26.4141 5.44922 26.6836 6.14648C26.8887 6.67383 27.1348 7.4707 27.1992 8.92969C27.2695 10.5117 27.2871 10.9863 27.2871 14.9883C27.2871 18.9961 27.2695 19.4707 27.1992 21.0469C27.1348 22.5117 26.8887 23.3027 26.6836 23.8301C26.4141 24.5273 26.0859 25.0313 25.5645 25.5527C25.0371 26.0801 24.5391 26.4023 23.8418 26.6719C23.3145 26.877 22.5176 27.123 21.0586 27.1875C19.4766 27.2578 19.002 27.2754 15 27.2754C10.9922 27.2754 10.5176 27.2578 8.94141 27.1875C7.47656 27.123 6.68555 26.877 6.1582 26.6719C5.46094 26.4023 4.95703 26.0742 4.43555 25.5527C3.9082 25.0254 3.58594 24.5273 3.31641 23.8301C3.11133 23.3027 2.86523 22.5059 2.80078 21.0469C2.73047 19.4648 2.71289 18.9902 2.71289 14.9883C2.71289 10.9805 2.73047 10.5059 2.80078 8.92969C2.86523 7.46484 3.11133 6.67383 3.31641 6.14648C3.58594 5.44922 3.91406 4.94531 4.43555 4.42383C4.96289 3.89648 5.46094 3.57422 6.1582 3.30469C6.68555 3.09961 7.48242 2.85352 8.94141 2.78906C10.5176 2.71875 10.9922 2.70117 15 2.70117ZM15 0C10.9277 0 10.418 0.0175781 8.81836 0.0878906C7.22461 0.158203 6.12891 0.416016 5.17969 0.785156C4.18945 1.17187 3.35156 1.68164 2.51953 2.51953C1.68164 3.35156 1.17188 4.18945 0.785156 5.17383C0.416016 6.12891 0.158203 7.21875 0.0878906 8.8125C0.0175781 10.418 0 10.9277 0 15C0 19.0723 0.0175781 19.582 0.0878906 21.1816C0.158203 22.7754 0.416016 23.8711 0.785156 24.8203C1.17188 25.8105 1.68164 26.6484 2.51953 27.4805C3.35156 28.3125 4.18945 28.8281 5.17383 29.209C6.12891 29.5781 7.21875 29.8359 8.8125 29.9062C10.4121 29.9766 10.9219 29.9941 14.9941 29.9941C19.0664 29.9941 19.5762 29.9766 21.1758 29.9062C22.7695 29.8359 23.8652 29.5781 24.8145 29.209C25.7988 28.8281 26.6367 28.3125 27.4688 27.4805C28.3008 26.6484 28.8164 25.8105 29.1973 24.8262C29.5664 23.8711 29.8242 22.7813 29.8945 21.1875C29.9648 19.5879 29.9824 19.0781 29.9824 15.0059C29.9824 10.9336 29.9648 10.4238 29.8945 8.82422C29.8242 7.23047 29.5664 6.13477 29.1973 5.18555C28.8281 4.18945 28.3184 3.35156 27.4805 2.51953C26.6484 1.6875 25.8105 1.17188 24.8262 0.791016C23.8711 0.421875 22.7813 0.164063 21.1875 0.09375C19.582 0.0175781 19.0723 0 15 0Z" fill="#803D3B"/>
              <path d="M15 7.29492C10.7461 7.29492 7.29492 10.7461 7.29492 15C7.29492 19.2539 10.7461 22.7051 15 22.7051C19.2539 22.7051 22.7051 19.2539 22.7051 15C22.7051 10.7461 19.2539 7.29492 15 7.29492ZM15 19.998C12.2402 19.998 10.002 17.7598 10.002 15C10.002 12.2402 12.2402 10.002 15 10.002C17.7598 10.002 19.998 12.2402 19.998 15C19.998 17.7598 17.7598 19.998 15 19.998Z" fill="#803D3B"/>
              <path d="M24.8086 6.99027C24.8086 7.98636 24 8.7891 23.0098 8.7891C22.0137 8.7891 21.2109 7.9805 21.2109 6.99027C21.2109 5.99417 22.0195 5.19144 23.0098 5.19144C24 5.19144 24.8086 6.00003 24.8086 6.99027Z" fill="#803D3B"/>
              </g>
              <defs>
              <clipPath id="clip0_1_512">
              <rect width="30" height="30" fill="white"/>
              </clipPath>
              </defs>
            </svg>
        </a>
        <a href="https://tiktok.com/@qustantyo" target="_blank" rel="noopener noreferrer">
            <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M20.0331 9.62918C21.9628 11.013 24.3258 11.8273 26.8781 11.8273V7.94725C25.4535 7.6427 24.1922 6.89553 23.2439 5.85627C21.6207 4.83977 20.4512 3.16278 20.1083 1.19998H16.5301V20.8883C16.522 23.1835 14.6659 25.042 12.377 25.042C11.0282 25.042 9.82993 24.3968 9.07103 23.3973C7.71586 22.7109 6.78654 21.3017 6.78654 19.6743C6.78654 17.3727 8.64569 15.5066 10.9395 15.5066C11.379 15.5066 11.8026 15.5752 12.1999 15.7018V11.7793C7.27401 11.8814 3.31238 15.9207 3.31238 20.8884C3.31238 23.3683 4.29892 25.6163 5.90008 27.2589C7.34456 28.2323 9.08344 28.8 10.9543 28.8C15.9684 28.8 20.0332 24.7207 20.0332 19.6886V9.62918H20.0331Z" fill="#803D3B"/>
              <path d="M26.8782 7.94725V6.89811C25.5934 6.90006 24.3339 6.53899 23.2439 5.85617C24.2088 6.91633 25.4794 7.64733 26.8782 7.94725ZM20.1084 1.19998C20.0757 1.01239 20.0505 0.823564 20.0331 0.634017V0H15.0925V19.6885C15.0846 21.9835 13.2287 23.842 10.9395 23.842C10.2675 23.842 9.63298 23.6819 9.07106 23.3974C9.82996 24.3968 11.0282 25.0419 12.3771 25.0419C14.6658 25.0419 16.5221 23.1836 16.5301 20.8884V1.19998H20.1084ZM12.2002 11.7793V10.6624C11.7873 10.6057 11.3711 10.5773 10.9544 10.5775C5.93989 10.5774 1.875 14.6567 1.875 19.6885C1.875 22.8432 3.47258 25.6233 5.90021 27.2587C4.29905 25.6162 3.31251 23.368 3.31251 20.8883C3.31251 15.9207 7.27404 11.8814 12.2002 11.7793Z" fill="#803D3B"/>
            </svg>
        </a>
    </div>
    <footer>
        <p>SW Group 2024, All Right Reserved</p>
    </footer>
     <!--<script src="contacts.js"></script>-->
     <script>
        $(document).ready(function() {
            $.ajax({
                url: 'get_paket.php',
                method: 'GET',
                dataType: 'json',
                success: function(data) {
                    var select = $('#paket');
                    select.empty();
                    select.append('<option value="">—Pilih salah satu—</option>');
                    
                    $.each(data, function(index, paket) {
                        select.append('<option value="' + services_cathering.id_cathering + '">' + services_cathering.nama_paket + '</option>');
                    });
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.error('Error fetching data:', textStatus, errorThrown);
                }
            });
        });
    </script>
</body>
</html>