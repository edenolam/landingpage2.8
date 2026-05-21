<?php

namespace LandingBundle\Services;

use Symfony\Component\HttpFoundation\File\UploadedFile;
use Cocur\Slugify\Slugify;

class Fichiers
{
    private $targetDir;

    public function __construct($targetDir)
    {
        $this->targetDir = $targetDir;
    }

    public function upload(UploadedFile $fichier, $chaine, $ext)
    {
        $slug = new Slugify();
        $seo = $slug->slugify($chaine);
        // Récupération de l'extension (priorité à l'originale)
        $ext = $fichier->getClientOriginalExtension() ?: $fichier->guessExtension();
        // Validation de l'extension
        $allowedExtensions = ['css', 'less', 'html', 'twig'];
        if (!in_array(strtolower($ext), $allowedExtensions)) {
            throw new \InvalidArgumentException("Extension non autorisée : " . $ext);
        }
        // Génération du nom de fichier avec un préfixe aléatoire
        $randomPrefix = substr(md5(uniqid('', true)), 0, 8);
        $end_filename = $randomPrefix . "-" . $seo . "." . $ext;
        $filePath = $this->targetDir . "/" . $end_filename;
        // Vérification de l'unicité du nom
        $compteur = 0;
        while (file_exists($filePath)) {
            $compteur++;
            $end_filename = $randomPrefix . "-" . $seo . "-" . $compteur . "." . $ext;
            $filePath = $this->targetDir . "/" . $end_filename;
        }
        // Déplacement du fichier
        try {
            $fichier->move($this->targetDir, $end_filename);
        } catch (\Exception $e) {
            throw new \RuntimeException("Erreur lors du téléversement : " . $e->getMessage());
        }
        return $end_filename;
    }


    //nomOriginal : $objet->getFichier() (ou ->getFichierLess() par ex), nomCourant: $objet->getNom(), ext : css, less, html.twig
    public function remplace(UploadedFile $fichier, $nomOriginal, $nomCourant, $ext)
    {
        //archive de nomOriginal
        $deplace = $this->archive($nomOriginal);
        //appel upload (fichier, nomCourant, ext)
        //retour nom du fichier final
        return $this->upload($fichier, $nomCourant, $ext);
    }


    public function archive($nomOriginal)
    {
        //Supprime une image du répertoire → on déplace dans un dossier d'archive "au cas où"
        $tdir = $this->targetDir . "/" . date("YmdHis"); //Nom du dossier d'archive
        @mkdir($tdir, 0775); //Création du dossier
        @touch($tdir . "/index.html"); //Fichier index pour éviter qu'on puisse voir l'image
        $old = $this->targetDir . "/" . $nomOriginal; //Ancien path
        $new = $tdir . "/" . $nomOriginal; //Nouveau path
        @rename($old, $new); //Déplacement
        return true;
    }

    public function fichierExist($fichier)
    {
        $filename = $this->targetDir . "/" . $fichier;
        return file_exists($filename);
    }

    public function afficheFichier($fichier)
    {
        return file_get_contents($this->targetDir . "/" . $fichier);
    }
}
