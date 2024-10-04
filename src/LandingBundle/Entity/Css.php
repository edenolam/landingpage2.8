<?php

namespace LandingBundle\Entity;

use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;

/**
 * Css
 *
 * @ORM\Table(name="css")
 * @ORM\Entity(repositoryClass="LandingBundle\Repository\CssRepository")
 */
class Css
{
    /**
     * @var int
     *
     * @ORM\Column(name="id", type="integer")
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    private $id;

    /**
     * @var string
     *
     * @ORM\Column(name="nom", type="string", length=255)
     */
    private $nom;

    /**
     * @var string
     *
     * @ORM\Column(name="fichier", type="string", length=255)
     */
    private $fichier;

    /**
     * @var string
     *
     * @ORM\Column(name="fichierLess", type="string", length=255, nullable=true)
     */
    private $fichierLess;

    /**
     * @ORM\OneToMany(targetEntity="Landing", mappedBy="css")
     */
    private $pages;




    /**
     * Constructor
     */
    public function __construct()
    {
        $this->pages = new ArrayCollection();
    }

    /**
     * Get id
     *
     * @return integer
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set nom
     *
     * @param string $nom
     * @return Css
     */
    public function setNom($nom)
    {
        $this->nom = $nom;

        return $this;
    }

    /**
     * Get nom
     *
     * @return string
     */
    public function getNom()
    {
        return $this->nom;
    }

    /**
     * Set fichier
     *
     * @param string $fichier
     * @return Css
     */
    public function setFichier($fichier)
    {
        $this->fichier = $fichier;

        return $this;
    }

    /**
     * Get fichier
     *
     * @return string
     */
    public function getFichier()
    {
        return $this->fichier;
    }

    /**
     * Set fichierLess
     *
     * @param string $fichierLess
     * @return Css
     */
    public function setFichierLess($fichierLess)
    {
        $this->fichierLess = $fichierLess;

        return $this;
    }

    /**
     * Get fichierLess
     *
     * @return string
     */
    public function getFichierLess()
    {
        return $this->fichierLess;
    }

    /**
     * Add pages
     *
     * @param Landing $pages
     * @return Css
     */
    public function addPage(Landing $pages)
    {
        $this->pages[] = $pages;

        return $this;
    }

    /**
     * Remove pages
     *
     * @param Landing $pages
     */
    public function removePage(Landing $pages)
    {
        $this->pages->removeElement($pages);
    }

    /**
     * Get pages
     *
     * @return Collection
     */
    public function getPages()
    {
        return $this->pages;
    }
}
