const flashData = $('.flash-data').data('flashdata');
if (flashData) {
        swal({
                title: 'Sukses !!',
                text: '' + flashData,
                type: 'success'
        });
}

//tombol-hapus
// $('.btn-hapus').on('click', function (e) {
//         e.preventDefault();
//         const href = $(this).attr('href');

//         swal({
//                 icon: 'warning',
//                 title: 'Apakah anda yakin?',
//                 text: "Data akan dihapus!",
//                 showCancelButton: true,
//                 confirmButtonColor: '#3085d6',
//                 cancelButtonColor: '#d33',
//                 confirmButtonText: 'Hapus!'
//         }).then((result) => {
//                 if (result.value) {
//                         document.location.href = href;
//                 }
//         })
// });