<?php

namespace LandingBundle\Controller;

use LandingBundle\Entity\Landing;
use LandingBundle\Entity\Redactionnel;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Core\SecurityContext;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpFoundation\Response;

class DefaultController extends Controller
{
    /**
     * @return Response
     * @Route("/", name="landing_homepage")
     */
    public function indexAction()
    {
        $em = $this->getDoctrine()->getManager();
        $pages = $em->getRepository(Landing::class)->findBy(array('publie' => 1));

        return $this->render('LandingBundle:Default:index.html.twig', array(
            'pages' => $pages
        ));
    }


    /**
     * @param Request $request
     * @return Response
     * @Route("/voir/{url}.html", name="template_final")
     */
    public function affichageTemplateAction(Request $request)
    {
        $em = $this->getDoctrine()->getManager();
        $rp = $em->getRepository("LandingBundle:Landing");
        $url = $request->get("url");
        $id = $request->get("idLanding");

        $q = $em->createQueryBuilder()
            ->select("lp")
            ->from("LandingBundle:Landing", "lp")
            ->andWhere("lp.url = :url")
            ->andWhere("lp.publie = 1")
            ->orderBy("lp.id", "asc")
            ->setParameters(array("url" => $url));
        $page = $q->getQuery()->getOneOrNullResult();

        if ($page === null) {
            throw new NotFoundHttpException("Cette adresse est invalide");
        }

        //ne pas afficher les contenus masqués
        $q = $em->createQueryBuilder()
            ->select("rd")
            ->from("LandingBundle:Redactionnel", "rd")
            ->andWhere("rd.page = :page")
            ->andWhere("rd.masque = 0")
            ->orderBy("rd.ordre", "asc")
            ->setParameters(array("page" => $page));
        $contenus = $q->getQuery()->getResult();
        if ($contenus === null) {
            throw new NotFoundHttpException("ce contenus est invalide");
        }

        //ne pas afficher les liens masqués
        $q = $em->createQueryBuilder()
            ->select("ln")
            ->from("LandingBundle:Lien", "ln")
            ->andWhere("ln.page = :page")
            ->andWhere("ln.masque = 0")
            ->orderBy("ln.ordre", "asc")
            ->setParameters(array("page" => $page));
        $liens = $q->getQuery()->getResult();
        if ($liens === null) {
            throw new NotFoundHttpException("ce lien est invalide");
        }

        //check de la request pour templateadmin et cssadmin
        $templateadmin = $request->get("templateadmin");
        $cssadmin = $request->get("cssadmin");

        if ($templateadmin !== null && $cssadmin !== null) {
            //recupere les entités
            $template = $em->getRepository('LandingBundle:Template')->find($templateadmin);
            $css = $em->getRepository('LandingBundle:Css')->find($cssadmin);
            $page->setTemplate($template);
            $page->setCss($css);
        }

        // setFichier et setCss regarder s'il y a un template admin et un css admin
        return $this->render("@templates_landing/" . $page->getTemplate()->getFichier(), array(
            "page" => $page,
            "contenus" => $contenus,
            "liens" => $liens
        ));
    }


    public function verif($arg)
    {
        if ($arg !== "" && $arg !== null && $arg !== 0) {
            return $arg;
        } else {
            return null;
        }
    }

    /**
     * @param Request $request
     * @return Response
     * @Route("/contact", name="contacter")
     */
    public function ContactAction(Request $request)
    {
        $session = $request->getSession('session');

        $prf = "JMENVOIMSG";
        $fail = json_encode(array("statut" => "failure"));
        $nomprenom = $this->verif($request->get("nomprenom"));
        $email = $this->verif($request->get("email"));
        $message = $this->verif($request->get("msg"));
        $salt = $this->verif($request->get("salt"));
        if ($session->get($prf . "_envoye") === null && $session->get($prf . "_salt")) {
            if ($request->get('salt')) {
                if ($salt == md5($prf . "-" . $session->get($prf . "_salt"))) {
                    if ($nomprenom !== null && $email !== null && $message !== null) {
                        $sujet = "[EDENOLAM] Nouveau message de la part de {$nomprenom} - formulaire de contact";
                        $corps = "Nouveau message de la part de {$nomprenom} : Heure : " . date("d/m/Y H:i:s") . "IP : " . $_SERVER["REMOTE_ADDR"] . "---{$message}---";
                        $msg = \Swift_Message::newInstance();
                        $msg->setSubject($sujet)
                            ->setFrom(array($email => $nomprenom))
                            ->setTo('julien.basquin@fidesio.com')
                            ->setBody(nl2br($corps), "text/html");

                        //return new Response(json_encode(array("nomprenom"=>$nomprenom, "email"=>$email, "msg"=>$msg)));

                        // à travailler pour demain regler les probleme restant transfert de php vers symfony
                        if ($this->get('mailer')->send($msg)) {
                            //MAJ de la session
                            $session->remove($prf . "_salt"); //Supression de la clé random
                            //ON NE PEUT PAS FAIRE D OPERATION SUR DES METHODE!!!!!.
                            //SYNTAXE SUIVANTE A APPLIQUER!!!
                            $session->set($prf . "_envoye", "envoye"); //L'utilisateur a envoyé son message
                            $session->set($prf . "_time", time()); //timestamp unix de l'heure d'envoi
                            return new Response(json_encode(array("statut" => "success", "data" => array("msg" => "envoye")))); //retour succès
                        } else {
                            $session->remove($prf . "_envoye"); //au cas où
                            $session->remove($prf . "_time"); //idem
                            return new Response($this->jfail("envoi"));
                        }
                    } else {
                        return new Response($this->jfail("champs"));
                    }

                } else {
                    return new Response($this->jfail("salt"));
                }
            } else {
                return new Response($this->jfail("datas"));
            }
        } else {
            return new Response($this->jfail('autentif'));
        }

    }

    //Retourne fail avec raison
    public function jfail($what)
    {
        return json_encode(array("statut" => "failure", "data" => $what));
    }

    /**
     * @param Request $request
     * @return Response
     * @Route("/authentifier", name="authentifier")
     */
    //action authentication avant envoi email
    public function authentifierAction(Request $request)
    {
        $session = $request->getSession('session');
        $maxtime = 36;
        $prf = "JMENVOIMSG";
        $v = rand(15, 187);

        $salt = md5($prf . "-" . $v);
        if ($session->get($prf . "_envoye") == null) {
            $session->set($prf . "_salt", $v);
            return new Response(json_encode(array("statut" => "success", "salt" => $salt)));

        } else {
            if ($session->get($prf . "_time")) {
                $timer = time() - $session->get($prf . "_time");
                if ($timer > $maxtime) {
                    $session->remove($prf . "_envoye");
                    $session->set($prf . "_salt", $v);
                    return new Response(json_encode(array("statut" => "success", "salt" => $salt)));

                } else {

                    return new Response(json_encode(array("statut" => "failure", "data" => "time")));
                }
            } else {
                return new Response(json_encode(array("statut" => "failure", "data" => "notime")));
            }
        }
    }
}
 

