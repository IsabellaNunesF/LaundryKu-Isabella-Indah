<?php
class Model {
    protected $db;
    public function __construct(PDO $db) { $this->db = $db; }

    protected function query($sql, array $p = []) { $s = $this->db->prepare($sql); $s->execute($p); return $s; }
}
