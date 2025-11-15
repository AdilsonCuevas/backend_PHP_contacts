<?php

require_once './Repository/config/database.php';

class ContactRepository
{
    private $db;

    public function __construct()
    {
        $this->db = database::connect();
    }

    public function getAll()
    {
        return $this->db->query("SELECT * FROM contacts")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $phoneJson = (isset($data['phones']) && is_array($data['phones'])) ? json_encode($data['phones']) : json_encode([]);

        $stmt = $this->db->prepare("INSERT INTO contacts (first_name, last_name, email, age, phones) VALUES (:first_name, :last_name, :email, :age, :phones)");
        return $stmt->execute([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'age' => $data['age'],
            'phones' => $phoneJson
        ]);
    }

    public function update($id, $data)
    {
        $phoneJson = (isset($data['phones']) && is_array($data['phones'])) ? json_encode($data['phones']) : json_encode([]);

        $stmt = $this->db->prepare("UPDATE contacts SET first_name = :first_name, last_name = :last_name, email = :email, age = :age, phones = :phones WHERE id = :id");
        return $stmt->execute([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'age' => $data['age'],
            'phones' => $phoneJson,
            'id' => $id
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM contacts WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM contacts WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
