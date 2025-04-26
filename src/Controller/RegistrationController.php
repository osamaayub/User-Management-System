<?php

namespace App\Controller;

use App\Entity\Person;
use App\Form\RegistrationFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;




class RegistrationController extends AbstractController
{
  private $em;

  public function __construct(EntityManagerInterface $em)
  {
    $this->em = $em;
  }
  #[Route(path: '/register', name: 'app_register')]
  public function register(Request $request, UserPasswordHasherInterface $passwordHasher): Response
  {
    $person = new Person();
    $form = $this->createForm(RegistrationFormType::class, $person);
    $form->handleRequest($request);
    //check if the form is submitted or not
    if ($form->isSubmitted() && $form->isValid()) {
      //get the plain password from the form
      $password = $form->get('password')->getData();
      //hash the password for security purposes
      $hashedPassword = $passwordHasher->hashPassword($person, $password);
      //set the hashedpassword
      $person->setPassword($hashedPassword);
      //set the default role of the user
      $person->setRoles(["ROLES_USER"]);
      $this->em->persist($person);
      $this->em->flush();
      //after sucessful registration redirect to the login page
      return $this->redirectToRoute('app_login');
    }
    return $this->render('register/index.html.twig', [
      'form' => $form->createView()
    ]);
  }
}






?>