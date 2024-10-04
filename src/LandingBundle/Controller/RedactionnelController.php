<?php

namespace LandingBundle\Controller;


use Doctrine\ORM\NonUniqueResultException;
use Doctrine\ORM\NoResultException;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use LandingBundle\Form\RedactionnelType;
use LandingBundle\Entity\Redactionnel;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;


class RedactionnelController extends Controller
{
    /**
     * Récupère et retourne le contenu rédactionnel associé à une page spécifique.
     *
     * @param Request $request
     * @return Response
     * @Route("/admin/redactionnels/recuperer", name="recup_contenu_redac_landing")
     * @throws Exception
     */
    public function recupererAction(Request $request)
    {
        $em = $this->getDoctrine()->getManager();
        $rp = $em->getRepository("LandingBundle:Landing");

        $id = $request->query->get("id");
        if (!$id) {
            return new Response("ID de la page non spécifié", Response::HTTP_BAD_REQUEST);
        }

        $landing = $rp->find($id);
        if (!$landing) {
            return new Response("Page non trouvée", Response::HTTP_NOT_FOUND);
        }

        // Utilisation du repository personnalisé pour récupérer les contenus rédactionnels
        $redactionnels = $em->getRepository("LandingBundle:Redactionnel")->findByLanding($landing);

        $contenu = "";
        foreach ($redactionnels as $redactionnel) {
            $contenu .= $this->rendu($request, $redactionnel->getId());
        }

        if (empty($contenu)) {
            $contenu = "Aucun contenu rédactionnel associé";
        }

        return new Response($contenu);
    }

    /**
     * Génère et rend le formulaire de modification pour un contenu rédactionnel.
     *
     * @param Request $request
     * @param int|null $id
     * @return string
     * @throws Exception
     */
    public function rendu(Request $request, $id = null)
    {
        $em = $this->getDoctrine()->getManager();
        $rp = $em->getRepository("LandingBundle:Redactionnel");

        $id = $id ?: $request->query->get("id");
        if (!$id) {
            throw new Exception("ID du rédactionnel non spécifié");
        }

        $redactionnel = $rp->find($id);
        if (!$redactionnel) {
            throw new Exception("Rédactionnel non trouvé");
        }

        $form = $this->createForm(RedactionnelType::class, $redactionnel);
        $form->handleRequest($request);

        return $this->renderView('LandingBundle:Redactionnels:modifier.html.twig', [
            'redactionnel' => $redactionnel,
            'form' => $form->createView(),
        ]);
    }

    //modifier le titre et contenu issu de la bdd

    /**
     * @param Request $request
     * @param $id
     * @return Response
     * @Route("/admin/redactionnels/modifier/{id}", name="modif_contenu_redac_landing")
     */
    public function modifierAction(Request $request, $id)
    {
        $em = $this->getDoctrine()->getManager();
        $redactionnel = $em->getRepository(Redactionnel::class)->find($id);
        if (null === $redactionnel) {
            throw new NotFoundHttpException("Le redactionnel id " . $id . " n'existe pas");
        }
        $form = $this->createForm(RedactionnelType::class, $redactionnel);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();// execute pile d'instruction
            $this->addFlash('notice', 'contenu bien modifié');
        }
        return new Response(json_encode(array("retour" => true)));
    }


    /**
     * @param Request $request
     * @return Response
     * @throws NoResultException
     * @throws NonUniqueResultException
     * @Route("/admin/redactionnels/ajouter", name="ajouter_contenu_redac_landing")
     */
    public function ajouterAction(Request $request)
    {
        $redactionnel = new Redactionnel();
        $em = $this->getDoctrine()->getManager();
        $repRedactionnel = $em->getRepository("LandingBundle:Redactionnel");
        $repLanding = $em->getRepository("LandingBundle:Landing");
        $id = $request->get("id"); //id de la landing page
        $landing = $repLanding->find($id);

        $form = $this->createForm(RedactionnelType::class, $redactionnel);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $redactionnel = $form->getData();// appartient au form et non a redactionnel
            $redactionnel->setPage($landing);
            $prochainordre = $repRedactionnel->prochainOrdre($landing);
            $redactionnel->setOrdre($prochainordre);
            $redactionnel->setMasque(0);

            $em->persist($redactionnel);// garde en memoire
            $em->flush();// execute pile d'instruction

            $this->addFlash('notice', 'contenu bien ajouté');

            $contenufinal = $this->rendu($request, $redactionnel->getId()); //retourne contenu html du formulaire de modif du nouvel élément
            return new Response($contenufinal);
        }
        return new Response("echec"); //si ça passe là, c'est-ce que ça a foiré
    }



    //Supprime un contenu rédactionnel -- retourne un json

    /**
     * @param Request $request
     * @return Response
     * @Route("/admin/redactionnel/supprimer", name="supprimer_contenu_redac_landing")
     */
    public function supprimerAction(Request $request)
    {
        $em = $this->getDoctrine()->getManager();
        $rp = $em->getRepository("LandingBundle:Redactionnel");
        $id = $request->get("id");
        $redactionnel = $rp->find($id);

        $q = $em->createQuery("UPDATE LandingBundle:Redactionnel rd
							   SET rd.ordre = (rd.ordre - 1)
							   WHERE (rd.ordre > :ordre AND rd.page = :page)")
            ->setParameters(array(
                "ordre" => $redactionnel->getOrdre(),
                "page" => $redactionnel->getPage()
            ));
        $q->execute();
        $em->remove($redactionnel);
        $em->flush();
        $this->addFlash('notice', 'contenu bien supprimé');


        return new Response(json_encode(array("retour" => true, "id" => $id)));

    }
    // inversion du contenu

    /**
     * @param Request $request
     * @return Response
     * @Route("/admin/redactionnels/inverser", name="inverse_contenu_redac_landing")
     * @throws NonUniqueResultException
     */
    public function inverserAction(Request $request)
    {
        $idredac = $request->get('id');
        $direction = $request->get("direction");
        $em = $this->getDoctrine()->getManager();
        $repRedactionnel = $em->getRepository("LandingBundle:Redactionnel");
        $redac = $repRedactionnel->find($idredac);
        $currentOrdre = $redac->getOrdre();
        $nextOrdre = ($direction == "haut") ? $currentOrdre - 1 : $currentOrdre + 1;
        $q = $repRedactionnel->createQueryBuilder("redactionnel")
            ->where('redactionnel.ordre = :ordre')
            ->andWhere('redactionnel.idLanding = :landing')
            ->setParameters(array(
                "ordre" => $nextOrdre,
                "landing" => $redac->getPage()->getId(),
            ));
        $swap = $q->getQuery()->setMaxResults(1)->getOneOrNullResult();
        if ($swap !== null) {
            $redac->setOrdre($nextOrdre);
            $swap->setOrdre($currentOrdre);
            $em->flush();
            return new Response(json_encode(array("retour" => true, "old" => $currentOrdre, "next" => $nextOrdre)));
        }
        return new Response(json_encode(array("retour" => false)));


    }


    //AJAX ! modifie puis retourne le nouveau statut d'un document

    /**
     * @param Request $request
     * @return Response
     * @Route("/admin/redactionnels/masquer", name="masquer_contenu_redac_landing")
     */
    public function masquerAction(Request $request)
    {
        $em = $this->getDoctrine()->getManager();
        $rp = $em->getRepository("LandingBundle:Redactionnel");
        $id = $request->get("id");
        $response = array();
        if ($id !== null) {
            $redac = $rp->find($id);
            if ($redac !== null) {

                $redac->setMasque(abs($redac->getMasque() - 1));//valeur absolue
                $em->persist($redac);
                $em->flush();

                $response = array("retour" => true, "statut" => $redac->getMasque());
            } else {
                $response = array("retour" => false, "erreur" => "non masqué");
            }
        } else {
            $response = array("retour" => false, "erreur" => "Requête invalide");
        }
        return new Response(json_encode($response));
        //Retourne la représentation JSON d'une valeur

    }


}/*
$idlien=$request->get("idlien"); //id de l'objet à bouger
        $direction=$request->get("direction"); //direction
        $em=$this->getDoctrine()->getManager();
        $rp=$this->getDoctrine()->getRepository("VolGalerePublicBundle:MotifHasRequis"); //le repository

        $lien = $rp->find($idlien); //on récupere l'objet
        $oldordre = $lien->getOrdre(); //on récupere son rang actuel
        $newordre=($direction=="up")?$oldordre-1:$oldordre+1; //on calcule son nouveau rang en fonction de la direction
        $q=$rp->createQueryBuilder("mhr") //nouveau query builder sur le reposity pour récupérer l'objet qui occupe le rang désiré (le swap)
          ->where("mhr.ordre = :ordre") //rang désiré
          ->andWhere("mhr.idMotif = :motif") //sur parent désiré (la landing)
          ->setParameters(array(
            "ordre"=>$newordre, //
            "motif"=>$lien->getMotif()->getId(), //donner la bonne landing
          ))
        ;
        $swap=$q->getQuery()->setMaxResults(1)->getOneOrNullResult(); //on veut UN résultat
        if($swap !== null) { //si on a bien un swap
          $lien->setOrdre($newordre); //notre objet, nouveau rang
          $swap->setOrdre($oldordre); //le swap, ancien rang
          $em->persist($lien); //osef
          $em->persist($swap); //osef
          $em->flush(); //enregistrement
        }

        //retourne json d'un tableau : ancienrang, nouveaurang
        */
