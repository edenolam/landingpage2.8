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
        $ext = $fichier->guessExtension();
        $end_filename = $seo . "." . $ext;
        $compteur = 0;
        while (file_exists($this->targetDir . "/" . $end_filename)) {
            $compteur++;
            $end_filename = $seo . "-" . $compteur . "." . $ext;
        }
        $fichier->move($this->targetDir, $end_filename);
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
