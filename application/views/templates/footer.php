</section></div>
<footer class="main-footer"><strong>LaundryKu</strong> | Laundry Salma</footer>
</div>
<script src="<?= base_url('assets/adminlte/bower_components/jquery/dist/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/adminlte/bower_components/bootstrap/dist/js/bootstrap.min.js') ?>"></script>
<script src="<?= base_url('assets/adminlte/bower_components/datatables.net/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/adminlte/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js') ?>"></script>
<script src="<?= base_url('assets/adminlte/dist/js/adminlte.min.js') ?>"></script>
<script>
$('.content table').wrap('<div class="table-wrap"></div>');
$('.js-data-table').each(function () {
  var $t = $(this), $kepala = $t.find('tr:first');
  if ($t.find('td[colspan]').length) return; // tabel kosong
  $('<thead>').append($kepala).prependTo($t);
  // tanpa pengurutan: urutan dari server dipertahankan (tanggal ditulis dd-mm-yyyy)
  $t.DataTable({ordering: false, autoWidth: false, language: {
    search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ baris', info: '_START_ - _END_ dari _TOTAL_', infoEmpty: '0 data',
    zeroRecords: 'Tidak ditemukan.', infoFiltered: '(dari _MAX_)', paginate: {previous: 'Sebelumnya', next: 'Berikutnya'}}});
});
</script>
</body></html>
