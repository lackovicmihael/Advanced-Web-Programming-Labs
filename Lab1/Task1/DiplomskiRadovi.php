<?php
require_once __DIR__ . '/iRadovi.php';

class DiplomskiRadovi implements iRadovi
{
    private $naziv_rada = '';
    private $tekst_rada = '';
    private $link_rada = '';
    private $oib_tvrtke = '';

    public function __construct($data = [])
    {
        $this->create($data);
    }

    public function create($data)
    {
        $this->naziv_rada = $data['naziv_rada'] ?? '';
        $this->tekst_rada = $data['tekst_rada'] ?? '';
        $this->link_rada = $data['link_rada'] ?? '';
        $this->oib_tvrtke = $data['oib_tvrtke'] ?? '';
    }

    public function read()
    {
        return [
            'naziv_rada' => $this->naziv_rada,
            'tekst_rada' => $this->tekst_rada,
            'link_rada' => $this->link_rada,
            'oib_tvrtke' => $this->oib_tvrtke
        ];
    }

    // U zadatku 1 save() vraća spremljene podatke objekta.
    // Stvarno spremanje u MySQL implementirano je u Zad2.
    public function save()
    {
        return $this->read();
    }

    public function get_naziv_rada() { return $this->naziv_rada; }
    public function get_tekst_rada() { return $this->tekst_rada; }
    public function get_link_rada() { return $this->link_rada; }
    public function get_oib_tvrtke() { return $this->oib_tvrtke; }
}
