<?php

namespace Models;

use Exception;
use PDO;

class Capsule extends Database {
    private int $id;
    private int $id_theme;
    private string $titre;
    private string $message;
    private string $auteur;
    private string $date_creation;
    private string $date_ouverture;
    private string $destinataire;

    public function getId(): int {return $this->id;}
    public function getThemeId(): int {return $this->id_theme;}
    public function getTheme() {return (new Models\Theme())->getById($this->id_theme);}
    public function getTitre(): string {return $this->titre;}
    public function getMessage(): string {return $this->message;}
    public function getAuteur(): string {return $this->auteur;}
    public function getDateCreation(): \Datetime {return stringToDateTime($this->date_creation, 'Y-m-d H:i:s');}
    public function getDateOuverture(): \Datetime {return stringToDateTime($this->date_ouverture, 'Y-m-d');}
    public function getDestinataire(): string {return $this->destinataire;}

    public function setThemeId(int $id_theme): void {
        if ($id_theme < 0) throw new Exception("Le thème donné n'existe pas");
        $this->id_theme = $id_theme;
    }

    // varchar(100)
    public function setTitre(string $titre = ""): void {
        if ($titre === "") throw new Exception("Le titre ne peut pas être vide");
        if (strlen($titre) > 100) throw new Exception("Le titre ne peut pas dépasser 100 caractères");
        $this->titre = $titre;
    }

    public function setMessage(string $message): void {
        $this->message = $message;
    }

    // varchar(50)
    public function setAuteur(string $auteur): void {
        if ($auteur === "") throw new Exception("Le nom de l'auteur ne peut pas être vide");
        if (strlen($auteur) > 50) throw new Exception("Le nom de l'auteur ne peut pas dépasser 50 caractères");
        $this->auteur = $auteur;
    }

    // varchar(50)
    public function setDestinataire(string $destinataire): void {
        if ($destinataire === "") throw new Exception("Le nom du destinataire ne peut pas être vide");
        if (strlen($destinataire) > 50) throw new Exception("Le nom du destinataire ne peut pas dépasser 50 caractères");
        $this->destinataire = $destinataire;
    }

    public function setDateCreation(\Datetime $date_creation): void {
        $this->date_creation = $date_creation;
    }

    public function setDateOuverture(\Datetime $date_ouverture): void {
        $this->date_ouverture = $date_ouverture;
    }

    public function getById(int $id): Capsule {
        $query = $this->db->prepare("SELECT * FROM capsule WHERE id = :id");
        $query->bindValue(':id', $id, PDO::PARAM_INT);

        if (!$query->execute()) throw new Exception("Erreur lors de connection à la base de données, veuillez réessayer plus tard");

        $data = $query->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            return $this->create_from_data($data);
        } else {
            throw new Exception("Capsule non trouvée");
        }
    }

    public function getAll(): array {
        $query = $this->db->prepare("SELECT * FROM capsule");
        if (!$query->execute()) throw new Exception("Erreur lors de connection à la base de données, veuillez réessayer plus tard");

        $data = $query->fetchAll(PDO::FETCH_ASSOC);
        $capsuleList = [];
        foreach ($data as $row) {
            $capsuleList[] = $this->create_from_data($row);
        }
        return $capsuleList;
    }

    private function create_from_data(array $data): Capsule {
        $capsule = new Capsule();
        $capsule->id = (int)$data['id_capsule'];
        $capsule->id_theme = (int)$data['id_theme'];
        $capsule->titre = (string)$data['titre'];
        $capsule->message = (string)$data['message'];
        $capsule->auteur = (string)$data['auteur'];
        $capsule->date_creation = (string)$data['date_creation'];
        $capsule->date_ouverture = (string)$data['date_ouverture'];
        $capsule->destinataire = (string)$data['destinataire'];
        return $capsule;
    }

    public function create(): bool {
        $query = $this->db->prepare("INSERT INTO capsule (id_theme, titre, message, auteur, date_creation, date_ouverture, destinataire) VALUES (:id_theme, :titre, :message, :auteur, :date_creation, :date_ouverture, :destinataire)");
        $query->bindValue(':id_theme', $this->id_theme, PDO::PARAM_INT);
        $query->bindValue(':titre', $this->titre, PDO::PARAM_STR);
        $query->bindValue(':message', $this->message, PDO::PARAM_STR);
        $query->bindValue(':auteur', $this->auteur, PDO::PARAM_STR);
        $query->bindValue(':date_creation', $this->date_creation, PDO::PARAM_STR);
        $query->bindValue(':date_ouverture', $this->date_ouverture, PDO::PARAM_STR);
        $query->bindValue(':destinataire', $this->destinataire, PDO::PARAM_STR);

        if (!$query->execute()) throw new Exception("Erreur lors de l'insertion de la capsule dans la base de données");
    }

    public function update(): bool {
        $query = $this->db->prepare("UPDATE capsule SET id_theme = :id_theme, titre = :titre, message = :message, auteur = :auteur, date_creation = :date_creation, date_ouverture = :date_ouverture, destinataire = :destinataire WHERE id = :id");
        $query->bindValue(':id', $this->id, PDO::PARAM_INT);
        $query->bindValue(':id_theme', $this->id_theme, PDO::PARAM_INT);
        $query->bindValue(':titre', $this->titre, PDO::PARAM_STR);
        $query->bindValue(':message', $this->message, PDO::PARAM_STR);
        $query->bindValue(':auteur', $this->auteur, PDO::PARAM_STR);
        $query->bindValue(':date_creation', $this->date_creation, PDO::PARAM_STR);
        $query->bindValue(':date_ouverture', $this->date_ouverture, PDO::PARAM_STR);
        $query->bindValue(':destinataire', $this->destinataire, PDO::PARAM_STR);

        if (!$query->execute()) throw new Exception("Erreur lors de la mise à jour de la capsule dans la base de données");
    }

    public function delete(): bool {
        $query = $this->db->prepare("DELETE FROM capsule WHERE id = :id");
        $query->bindValue(':id', $this->id, PDO::PARAM_INT);

        if (!$query->execute()) throw new Exception("Erreur lors de la suppression de la capsule dans la base de données");
    }
}