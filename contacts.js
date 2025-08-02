document.getElementById('myForm').addEventListener('submit', function(event) {
    event.preventDefault(); // Menghentikan pengiriman form standar

    // Mengambil data form
    var formData = new FormData(this);

    // Mengirim data ke server (contoh AJAX untuk PHP)
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'submit.php', true);
    xhr.onload = function() {
        if (xhr.status === 200) {
            // Menampilkan pop-up sukses
            document.getElementById('popupSuccess').style.display = 'block';
        } else {
            // Menampilkan pop-up error
            document.getElementById('popupError').style.display = 'block';
        }
    };
    xhr.send(formData);
});
