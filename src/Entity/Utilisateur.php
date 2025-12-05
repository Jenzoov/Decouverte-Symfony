<?php
namespace App\Entity;

class Utilisateur {
    private $nom;
    private $email;
    private $date;

    public function getNom() {
        return $this->nom;
    }
    public function setNom($nomRecu) {
        $this->nom = $nomRecu;
    }
    public function getEmail() {
        return $this->email;
    }
    public function setEmail($emailRecu) {
        $this->email = $emailRecu;
    }
    public function getDate() {
        return $this->date;
    }
    public function setDate($dateRecu) {
        $this->date = $dateRecu;
    }
}
?>