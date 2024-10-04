<?php

namespace LandingBundle\Entity;

use DateTime;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;

/**
 * Landing
 *
 * @ORM\Table(name="landing")
 * @ORM\Entity(repositoryClass="LandingBundle\Repository\LandingRepository")
 */
class Landing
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
     * @ORM\Column(name="titre", type="string", length=255, unique=true)
     */
    private $titre;

    /**
     * @var string
     *
     * @ORM\Column(name="url", type="string", length=255, unique=true)
     */
    private $url;

    /**
     * @var DateTime
     *
     * @ORM\Column(name="date", type="datetimetz", nullable=true)
     */
    private $date;

    /**
     * @var DateTime
     *
     * @ORM\Column(name="dateModif", type="datetimetz", nullable=true)
     */
    private $dateModif;

    /**
     * @var boolean
     *
     * @ORM\Column(name="publie", type="boolean", nullable=false)
     */
    private $publie;

    /**
     * @var int
     *
     * @ORM\Column(name="idTemplate", type="integer", nullable=true)
     */
    private $idTemplate;

    /**
     * @var int
     *
     * @ORM\Column(name="idCss", type="integer", nullable=true)
     */
    private $idCss;

    /**
     * @var int
     *
     * @ORM\Column(name="idAuteur", type="integer")
     */
    private $idAuteur;

    /**
     * @var string
     *
     * @ORM\Column(name="metaKeywords", type="text", nullable=true)
     */
    private $metaKeywords;

    /**
     * @var string
     *
     * @ORM\Column(name="metaDescription", type="text", nullable=true)
     */
    private $metaDescription;

    /**
     * @var string
     *
     * @ORM\Column(name="metaLang", type="string", length=25, nullable=true)
     */
    private $metaLang;

    /**
     * @var string
     *
     * @ORM\Column(name="metaAuthor", type="string", length=255, nullable=true)
     */
    private $metaAuthor;

    /**
      * @ORM\ManyToOne(targetEntity="LandingBundle\Entity\Template", inversedBy="pages")
      * @ORM\JoinColumn(name="idTemplate", referencedColumnName="id", nullable=false)
      */
    private $template;

    /**
      * @ORM\ManyToOne(targetEntity="LandingBundle\Entity\Css", inversedBy="pages")
      * @ORM\JoinColumn(name="idCss", referencedColumnName="id", nullable=false)
      */
    private $css;

    /**
      * @ORM\ManyToOne(targetEntity="LandingBundle\Entity\Auteur", inversedBy="pages")
      * @ORM\JoinColumn(name="idAuteur", referencedColumnName="id", nullable=true)
      */
    private $auteur;

    /**
     * @ORM\OneToMany(targetEntity="LandingBundle\Entity\Redactionnel", mappedBy="page")
     */
    private $redactionnels;

    /**
     * @ORM\OneToMany(targetEntity="LandingBundle\Entity\Lien", mappedBy="page")
     */
    private $liens;

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->redactionnels = new ArrayCollection();
        $this->liens = new ArrayCollection();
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
     * Set titre
     *
     * @param string $titre
     * @return Landing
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
     * @return Landing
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
     * Set date
     *
     * @param DateTime $date
     * @return Landing
     */
    public function setDate($date)
    {
        $this->date = $date;

        return $this;
    }

    /**
     * Get date
     *
     * @return DateTime
     */
    public function getDate()
    {
        return $this->date;
    }

    /**
     * Set idTemplate
     *
     * @param integer $idTemplate
     * @return Landing
     */
    public function setIdTemplate($idTemplate)
    {
        $this->idTemplate = $idTemplate;

        return $this;
    }

    /**
     * Get idTemplate
     *
     * @return integer
     */
    public function getIdTemplate()
    {
        return $this->idTemplate;
    }

    /**
     * Set idCss
     *
     * @param integer $idCss
     * @return Landing
     */
    public function setIdCss($idCss)
    {
        $this->idCss = $idCss;

        return $this;
    }

    /**
     * Get idCss
     *
     * @return integer
     */
    public function getIdCss()
    {
        return $this->idCss;
    }

    /**
     * Set idAuteur
     *
     * @param integer $idAuteur
     * @return Landing
     */
    public function setIdAuteur($idAuteur)
    {
        $this->idAuteur = $idAuteur;

        return $this;
    }

    /**
     * Get idAuteur
     *
     * @return integer
     */
    public function getIdAuteur()
    {
        return $this->idAuteur;
    }

    /**
     * Set metaKeywords
     *
     * @param string $metaKeywords
     * @return Landing
     */
    public function setMetaKeywords($metaKeywords)
    {
        $this->metaKeywords = $metaKeywords;

        return $this;
    }

    /**
     * Get metaKeywords
     *
     * @return string
     */
    public function getMetaKeywords()
    {
        return $this->metaKeywords;
    }

    /**
     * Set metaDescription
     *
     * @param string $metaDescription
     * @return Landing
     */
    public function setMetaDescription($metaDescription)
    {
        $this->metaDescription = $metaDescription;

        return $this;
    }

    /**
     * Get metaDescription
     *
     * @return string
     */
    public function getMetaDescription()
    {
        return $this->metaDescription;
    }

    /**
     * Set metaLang
     *
     * @param string $metaLang
     * @return Landing
     */
    public function setMetaLang($metaLang)
    {
        $this->metaLang = $metaLang;

        return $this;
    }

    /**
     * Get metaLang
     *
     * @return string
     */
    public function getMetaLang()
    {
        return $this->metaLang;
    }

    /**
     * Set metaAuthor
     *
     * @param string $metaAuthor
     * @return Landing
     */
    public function setMetaAuthor($metaAuthor)
    {
        $this->metaAuthor = $metaAuthor;

        return $this;
    }

    /**
     * Get metaAuthor
     *
     * @return string
     */
    public function getMetaAuthor()
    {
        return $this->metaAuthor;
    }

    /**
     * Set template
     *
     * @param Template $template
     * @return Landing
     */
    public function setTemplate($template)
    {
        $this->template = $template;

        return $this;
    }

    /**
     * Get template
     *
     * @return Template
     */
    public function getTemplate()
    {
        return $this->template;
    }

    /**
     * Set css
     *
     * @param Css $css
     * @return Landing
     */
    public function setCss($css)
    {
        $this->css = $css;

        return $this;
    }

    /**
     * Get css
     *
     * @return Css
     */
    public function getCss()
    {
        return $this->css;
    }

    /**
     * Set auteur
     *
     * @param Auteur $auteur
     * @return Landing
     */
    public function setAuteur($auteur)
    {
        $this->auteur = $auteur;

        return $this;
    }

    /**
     * Get auteur
     *
     * @return Auteur
     */
    public function getAuteur()
    {
        return $this->auteur;
    }

    /**
     * Add redactionnels
     *
     * @param Redactionnel $redactionnels
     * @return Landing
     */
    public function addRedactionnel($redactionnels)
    {
        $this->redactionnels[] = $redactionnels;

        return $this;
    }

    /**
     * Remove redactionnels
     *
     * @param Redactionnel $redactionnels
     */
    public function removeRedactionnel(Redactionnel $redactionnels)
    {
        $this->redactionnels->removeElement($redactionnels);
    }

    /**
     * Get redactionnels
     *
     * @return Collection
     */
    public function getRedactionnels()
    {
        return $this->redactionnels;
    }

    /**
     * Add liens
     *
     * @param Lien $liens
     * @return Landing
     */
    public function addLien(Lien $liens)
    {
        $this->liens[] = $liens;

        return $this;
    }

    /**
     * Remove liens
     *
     * @param Lien $liens
     */
    public function removeLien(Lien $liens)
    {
        $this->liens->removeElement($liens);
    }

    /**
     * Get liens
     *
     * @return Collection
     */
    public function getLiens()
    {
        return $this->liens;
    }

    /**
     * Set publie
     *
     * @param boolean $publie
     * @return Landing
     */
    public function setPublie($publie)
    {
        $this->publie = $publie;

        return $this;
    }

    /**
     * Get publie
     *
     * @return boolean 
     */
    public function getPublie()
    {
        return $this->publie;
    }

    /**
     * Set dateModif
     *
     * @param DateTime $dateModif
     * @return Landing
     */
    public function setDateModif($dateModif)
    {
        $this->dateModif = $dateModif;

        return $this;
    }

    /**
     * Get dateModif
     *
     * @return DateTime
     */
    public function getDateModif()
    {
        return $this->dateModif;
    }
}
