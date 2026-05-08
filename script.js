document.getElementById('mahasiswaForm').addEventListener('submit', function (e) {
    var id = document.getElementById('id').value;
    var nim = document.getElementById('nim').value;
    var nama = document.getElementById('nama_lengkap').value;
    var jurusan = document.getElementById('jurusan').value;
    var foto = document.getElementById('foto').files[0];

    if (id === '' || nim === '' || nama === '' || jurusan === '') {
        alert('Semua field harus diisi!');
        e.preventDefault();
        return;
    }

    if (foto) {
        var fileType = foto.type;
        var fileSize = foto.size;

        if (!fileType.match('image.*')) {
            alert('File harus berupa gambar!');
            e.preventDefault();
            return;
        }

        if (fileSize > 2000000) {
            alert('Ukuran file maksimal 2MB!');
            e.preventDefault();
            return;
        }
    }
});