<?php
namespace LandingBundle\Controller;

use LandingBundle\Entity\Auteur;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Request;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Symfony\Component\HttpFoundation\Response;

class AdminController extends Controller
{
    /**
     * @return Response
     * @Route("/admin", name="admin")
     */
    public function indexAction()
    {
        $auteur = new Auteur();
		 return $this->render('LandingBundle:Admin:index.html.twig', [
		     'auteur' => $auteur
         ]);
    }



    /**
     * @param Request $request
     * @return Response
     * @Route(
     *     "/admin/voir/{type}/{fichier}",
     *      name="file_viewer",
     *     requirements={"type"="css|template", "fichier"="[a-z0-9-\.]+"},
     *     options={"utf8": true}
     *     )
     */
    public function viewerAction(Request $request)
    {
    	$type = $request->get('type');
    	$fichier = $request->get('fichier');
    	if ($this->get('landing.upload_'.$type)->fichierExist($fichier)) {
    		//service → fonction du service
    		$affichage = $this->get('landing.upload_'.$type)->afficheFichier($fichier);
		}
		else {
            $affichage = "aucun fichier";
        }
		return $this->render('LandingBundle:Admin:viewer.html.twig', [
		    'contenu' => $affichage
        ]);
    }
}
