<?php

namespace LandingBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * Redactionnel
 *
 * @ORM\Table(name="redactionnel")
 * @ORM\Entity(repositoryClass="LandingBundle\Repository\RedactionnelRepository")
 */
class Redactionnel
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
     * @ORM\Column(name="titre", type="string", length=255, nullable=true)
     */
    private $titre;

    /**
     * @var string
     *
     * @ORM\Column(name="contenu", type="text", nullable=true)
     */
    private $contenu;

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
      * @ORM\ManyToOne(targetEntity="Landing", inversedBy="redactionnels")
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
     * @return Redactionnel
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
     * @return Redactionnel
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
     * Set contenu
     *
     * @param string $contenu
     * @return Redactionnel
     */
    public function setContenu($contenu)
    {
        $this->contenu = $contenu;

        return $this;
    }

    /**
     * Get contenu
     *
     * @return string 
     */
    public function getContenu()
    {
        return $this->contenu;
    }

    /**
     * Set ordre
     *
     * @param integer $ordre
     * @return Redactionnel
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
     * @return Redactionnel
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
     * @return Redactionnel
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
