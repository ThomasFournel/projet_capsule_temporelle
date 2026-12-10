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
    public function getDateCreation(): string {return $this->date_creation;}
    public function getDateOuverture(): string {return $this->date_ouverture;}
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

    public function setDateOuverture(\Datetime $date_ouverture): void {
        $this->date_ouverture = $date_ouverture->format("Y-m-d");
    }

    public function getById(int $id) {
        $query = $this->db->prepare("SELECT `capsule`.*, `theme`.`nom_theme` FROM `capsule` LEFT JOIN `theme` ON `capsule`.`id_theme` = `theme`.`id_theme` WHERE id_capsule = :id");
        $query->bindValue(':id', $id, PDO::PARAM_INT);

        if (!$query->execute()) throw new Exception("Erreur lors de connection à la base de données, veuillez réessayer plus tard");

        $data = $query->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            return $data;
        } else {
            throw new Exception("Capsule non trouvée");
        }
    }

    public function getAll(): array {
        $query = $this->db->prepare("SELECT `capsule`.*, `theme`.`nom_theme` FROM `capsule` LEFT JOIN `theme` ON `capsule`.`id_theme` = `theme`.`id_theme` WHERE 1");
        if (!$query->execute()) throw new Exception("Erreur lors de connection à la base de données, veuillez réessayer plus tard");

        $data = $query->fetchAll(PDO::FETCH_ASSOC);
        if ($data) {
            return $data;
        } else {
            throw new Exception("Aucunes capsules trouvées");
        }
    }

    public function create() {
        $query = $this->db->prepare("INSERT INTO capsule (id_theme, titre, message, auteur, date_ouverture, destinataire) VALUES (:id_theme, :titre, :message, :auteur, :date_ouverture, :destinataire)");
        $query->bindValue(':id_theme', $this->id_theme, PDO::PARAM_INT);
        $query->bindValue(':titre', $this->titre, PDO::PARAM_STR);
        $query->bindValue(':message', $this->message, PDO::PARAM_STR);
        $query->bindValue(':auteur', $this->auteur, PDO::PARAM_STR);
        $query->bindValue(':date_ouverture', $this->date_ouverture, PDO::PARAM_STR);
        $query->bindValue(':destinataire', $this->destinataire, PDO::PARAM_STR);

        if (!$query->execute()) throw new Exception("Erreur lors de l'insertion de la capsule dans la base de données");
    }

    public function update() {
        $query = $this->db->prepare("UPDATE capsule SET id_theme = :id_theme, titre = :titre, message = :message, auteur = :auteur, date_ouverture = :date_ouverture, destinataire = :destinataire WHERE id_capsule = :id");
        $query->bindValue(':id', $this->id, PDO::PARAM_INT);
        $query->bindValue(':id_theme', $this->id_theme, PDO::PARAM_INT);
        $query->bindValue(':titre', $this->titre, PDO::PARAM_STR);
        $query->bindValue(':message', $this->message, PDO::PARAM_STR);
        $query->bindValue(':auteur', $this->auteur, PDO::PARAM_STR);
        $query->bindValue(':date_ouverture', $this->date_ouverture, PDO::PARAM_STR);
        $query->bindValue(':destinataire', $this->destinataire, PDO::PARAM_STR);

        if (!$query->execute()) throw new Exception("Erreur lors de la mise à jour de la capsule dans la base de données");
    }

    public function delete() {
        $query = $this->db->prepare("DELETE FROM capsule WHERE id_capsule = :id");
        $query->bindValue(':id', $this->id, PDO::PARAM_INT);

        if (!$query->execute()) throw new Exception("Erreur lors de la suppression de la capsule dans la base de données");
    }
}