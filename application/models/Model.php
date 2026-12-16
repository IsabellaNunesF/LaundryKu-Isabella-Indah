<?php
class Model {
    protected $db;
    public function __construct(PDO $db) { $this->db = $db; }

    protected function query($sql, array $p = []) { $s = $this->db->prepare($sql); $s->execute($p); return $s; }

    // Kode berikutnya, misalnya PLG002. FOR UPDATE: harus dipanggil di dalam transaksi.
    protected function idBaru($tabel, $kolom, $awalan) {
        $maks = $this->query("SELECT COALESCE(MAX(CAST(SUBSTRING($kolom, ?) AS UNSIGNED)), 0) FROM $tabel WHERE $kolom LIKE ? FOR UPDATE", [strlen($awalan) + 1, "$awalan%"])->fetchColumn();
        return kode($awalan, $maks + 1);
    }

    // INSERT dengan kode baru. Kunci dipegang sampai tersimpan, supaya dua permintaan tidak mendapat kode yang sama.
    protected function sisip($tabel, $kolom, $awalan, array $data) {
        if ($this->query("SELECT GET_LOCK(?, 10)", ["laundryku_$tabel"])->fetchColumn() != 1) throw new RuntimeException("Gagal mengunci kode $tabel.");
        $sendiri = !$this->db->inTransaction();
        try {
            if ($sendiri) $this->db->beginTransaction();
            $data = [$kolom => $this->idBaru($tabel, $kolom, $awalan)] + $data;
            $this->query("INSERT INTO $tabel (" . implode(',', array_keys($data)) . ') VALUES (' . implode(',', array_fill(0, count($data), '?')) . ')', array_values($data));
            if ($sendiri) $this->db->commit();
        } catch (Throwable $e) {
            if ($sendiri && $this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        } finally {
            $this->query("SELECT RELEASE_LOCK(?)", ["laundryku_$tabel"]);
        }
    }
}
