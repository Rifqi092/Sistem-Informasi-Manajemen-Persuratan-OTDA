$(document).ready(function () {
    // $('#dataKategori').DataTable();
    // $('#dataRekanan').DataTable();
    // $('#dataSupplier').DataTable();


    $('#dataUser').DataTable({
        language: {
            paginate: {
                previous: '<<', // Ubah teks "Previous"
                next: '>>'      // Ubah teks "Next"
            }
        }

    });
    $('#dataBagian').DataTable({
        language: {
            paginate: {
                previous: '<<', // Ubah teks "Previous"
                next: '>>'      // Ubah teks "Next"
            }
        }

    });
    $('#dataKota').DataTable({
        language: {
            paginate: {
                previous: '<<', // Ubah teks "Previous"
                next: '>>'      // Ubah teks "Next"
            }
        }

    });

    // $('#filterKategori').change(function () {
    //     table.draw(); // Perbarui tabel
    // });

    $('#dataReservasi').DataTable({
        language: {
            paginate: {
                previous: '<<', // Ubah teks "Previous"
                next: '>>'      // Ubah teks "Next"
            }
        }

    });
    $('#dataMasuk').DataTable({
        language: {
            paginate: {
                previous: '<<', // Ubah teks "Previous"
                next: '>>'      // Ubah teks "Next"
            }
        }


    });
    $('#dataStaff').DataTable({
        language: {
            paginate: {
                previous: '<<', // Ubah teks "Previous"
                next: '>>'      // Ubah teks "Next"
            }
        }


    });

    $('.mydatatable').DataTable({
        language: {
            paginate: {
                previous: '<<', // Ubah teks "Previous"
                next: '>>'      // Ubah teks "Next"
            }
        }


    });
    // $('#dataBarangMasuk').DataTable();
    // $('#dataBarangKeluar').DataTable();
    $('.select2').select2({
        // theme: 'bootstrap-5',
        // width: '100%'
    })
});


$('#myModal').on('shown.bs.modal', function () {
    $('#myInput').trigger('focus')
})

$(document).ready(function () {
    $('#dataKeluar').DataTable({
        language: {
            paginate: {
                previous: '<<', // Ubah teks "Previous"
                next: '>>'      // Ubah teks "Next"
            }
        },
    });

    $('#kategori').change(function () {
        table.column(4)
            .search($(this).val())
            .draw();
    });
});
