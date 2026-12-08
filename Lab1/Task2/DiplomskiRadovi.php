<?php
require_once __DIR__ . '/iRadovi.php';

class DiplomskiRadovi implements iRadovi
{
    private $id = null;
    private $naziv_rada = '';
    private $tekst_rada = '';
    private $link_rada = '';
    private $oib_tvrtke = '';
    private static $conn = null;

    public function __construct($data = [])
    {
        $this->create($data);
        self::initDatabase();
    }

    private static function initDatabase()
    {
        if (self::$conn !== null) return;
        $host = '127.0.0.1';
        $dbname = 'radovi';
        $username = 'root';
        $password = ''; // Promijenite ako MySQL root korisnik ima lozinku.

        self::$conn = new PDO(
            "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
            $username,
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );

        // Uklanja duplikate koji su možda nastali u ranijim pokretanjima.
        self::$conn->exec("DELETE d1 FROM diplomski_radovi d1
            INNER JOIN diplomski_radovi d2
            ON d1.link_rada = d2.link_rada AND d1.id > d2.id");
    }

    public function create($data)
    {
        $this->id = $data['id'] ?? null;
        $this->naziv_rada = $data['naziv_rada'] ?? '';
        $this->tekst_rada = $data['tekst_rada'] ?? '';
        $this->link_rada = $data['link_rada'] ?? '';
        $this->oib_tvrtke = $data['oib_tvrtke'] ?? '';
    }

    public function save()
    {
        // Najprije traži postojeći zapis po poveznici. Ovo radi i ako postojeća
        // tablica još nema UNIQUE indeks nad stupcem link_rada.
        $stmt = self::$conn->prepare(
            'SELECT id FROM diplomski_radovi WHERE link_rada = :link ORDER BY id ASC LIMIT 1'
        );
        $stmt->execute([':link' => $this->link_rada]);
        $existing = $stmt->fetch();

        if ($existing) {
            $this->id = $existing['id'];
            $stmt = self::$conn->prepare(
                'UPDATE diplomski_radovi
                 SET naziv_rada = :naziv, tekst_rada = :tekst, oib_tvrtke = :oib
                 WHERE id = :id'
            );
            $stmt->execute([
                ':naziv' => $this->naziv_rada,
                ':tekst' => $this->tekst_rada,
                ':oib' => $this->oib_tvrtke,
                ':id' => $this->id
            ]);
        } else {
            $stmt = self::$conn->prepare(
                'INSERT INTO diplomski_radovi (naziv_rada, tekst_rada, link_rada, oib_tvrtke)
                 VALUES (:naziv, :tekst, :link, :oib)'
            );
            $stmt->execute([
                ':naziv' => $this->naziv_rada,
                ':tekst' => $this->tekst_rada,
                ':link' => $this->link_rada,
                ':oib' => $this->oib_tvrtke
            ]);
            $this->id = self::$conn->lastInsertId();
        }

        return true;
    }

    // read() dohvaća sve zapise iz tablice i vraća ih kao objekte ove klase.
    public function read()
    {
        // Vraća samo jedan zapis po poveznici, i ako je baza ranije sadržavala duplikate.
        $stmt = self::$conn->query("SELECT d.* FROM diplomski_radovi d
            INNER JOIN (SELECT MIN(id) AS id FROM diplomski_radovi GROUP BY link_rada) x
            ON d.id = x.id ORDER BY d.id ASC");
        $radovi = [];
        while ($row = $stmt->fetch()) {
            $radovi[] = new self($row);
        }
        return $radovi;
    }

    public static function readAll()
    {
        return (new self())->read();
    }

    public static function readById($id)
    {
        $stmt = self::$conn->prepare('SELECT * FROM diplomski_radovi WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ? new self($row) : null;
    }

    public function get_id() { return $this->id; }
    public function get_naziv_rada() { return $this->naziv_rada; }
    public function get_tekst_rada() { return $this->tekst_rada; }
    public function get_link_rada() { return $this->link_rada; }
    public function get_oib_tvrtke() { return $this->oib_tvrtke; }
}
