<?php

namespace LandingBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Lien
 *
 * @ORM\Table(name="lien")
 * @ORM\Entity(repositoryClass="LandingBundle\Repository\LienRepository")
 */
class Lien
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
     * @var int
     *
     * @ORM\Column(name="idLanding", type="integer")
     */
    private $idLanding;

    /**
     * @var string
     *
     * @ORM\Column(name="titre", type="string", length=255)
     */
    private $titre;

    /**
     * @var string
     *
     * @ORM\Column(name="url", type="string", length=255)
     */
    private $url;

    /**
     * @var int
     *
     * @ORM\Column(name="ordre", type="integer")
     */
    private $ordre;

    /**
     * @var int
     *
     * @ORM\Column(name="masque", type="boolean")
     */
    private $masque;

    /**
      * @ORM\ManyToOne(targetEntity="Landing", inversedBy="liens")
      * @ORM\JoinColumn(name="idLanding", referencedColumnName="id", nullable=false)
      */
    private $page;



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
     * Set idLanding
     *
     * @param integer $idLanding
     * @return Lien
     */
    public function setIdLanding($idLanding)
    {
        $this->idLanding = $idLanding;

        return $this;
    }

    /**
     * Get idLanding
     *
     * @return integer 
     */
    public function getIdLanding()
    {
        return $this->idLanding;
    }

    /**
     * Set titre
     *
     * @param string $titre
     * @return Lien
     */
    public function setTitre($titre)
    {
        $this->titre = $titre;

        return $this;
    }

    /**
     * Get titre
     *
     * @return string 
     */
    public function getTitre()
    {
        return $this->titre;
    }

    /**
     * Set url
     *
     * @param string $url
     * @return Lien
     */
    public function setUrl($url)
    {
        $this->url = $url;

        return $this;
    }

    /**
     * Get url
     *
     * @return string 
     */
    public function getUrl()
    {
        return $this->url;
    }

    /**
     * Set ordre
     *
     * @param integer $ordre
     * @return Lien
     */
    public function setOrdre($ordre)
    {
        $this->ordre = $ordre;

        return $this;
    }

    /**
     * Get ordre
     *
     * @return integer 
     */
    public function getOrdre()
    {
        return $this->ordre;
    }

    /**
     * Set masque
     *
     * @param boolean $masque
     * @return Lien
     */
    public function setMasque($masque)
    {
        $this->masque = $masque;

        return $this;
    }

    /**
     * Get masque
     *
     * @return boolean 
     */
    public function getMasque()
    {
        return $this->masque;
    }

    /**
     * Set page
     *
     * @param Landing $page
     * @return Lien
     */
    public function setPage(Landing $page)
    {
        $this->page = $page;

        return $this;
    }

    /**
     * Get page
     *
     * @return Landing
     */
    public function getPage()
    {
        return $this->page;
    }
}
