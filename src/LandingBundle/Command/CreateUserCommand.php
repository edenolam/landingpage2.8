<?php

namespace LandingBundle\Command;

use LandingBundle\Entity\Auteur;
use Symfony\Bundle\FrameworkBundle\Command\ContainerAwareCommand;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Security\Core\Encoder\UserPasswordEncoderInterface;

class CreateUserCommand extends ContainerAwareCommand
{
    protected function configure()
    {
        $this
            ->setName('app:create-user') // Définit le nom de la commande
            ->setDescription('Creates a new user.')
            ->addArgument('username', InputArgument::REQUIRED, 'admin')
            ->addArgument('password', InputArgument::REQUIRED, 'admin');
    }

    public function __construct(UserPasswordEncoderInterface $passwordEncoder)
    {
        $this->passwordEncoder = $passwordEncoder;
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $username = $input->getArgument('username');
        $password = $input->getArgument('password');

        $user = new Auteur();
        $user->setNom('julien');
        $user->setUsername($username);
        $user->setEmail('julienbasquin.dev@gmail.com');
        $user->setSuperAdmin(true);
        $encodedPassword = $this->passwordEncoder->encodePassword($user, $password);
        $user->setPassword($encodedPassword);
        $user->setRoles(['ROLE_ADMIN']);

        $em = $this->getContainer()->get('doctrine')->getManager();
        $em->persist($user);
        $em->flush();

        $output->writeln('User created successfully!');
    }
}
