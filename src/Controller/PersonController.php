<?php

namespace App\Controller;

use App\Entity\Person;
use App\Form\UserFormType;
use App\Repository\PersonRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

 class PersonController extends AbstractController
{
   
    private $userRepository;
    private $em;
    public function __construct(EntityManagerInterface $em,PersonRepository $user){
        $this->userRepository=$user;
        $this->em=$em;
    }
    //show all the users
    #[Route('/person', name: 'show_person')]
    public function index(Request $request): Response
    {       //find the currentPage through the search params
           $page=max(1,$request->query->getInt('page',1));
           $PerPages=10;
           //limit of the users data
           $offset=($page-1)*$PerPages;

           //count the total users in person table
          $pagination=$this->userRepository->createQueryBuilder('p')
          ->select('COUNT(p.id)')
          ->getQuery()
          ->getSingleScalarResult();

          //find all the users 
        $users=$this->userRepository->createQueryBuilder('p')
        ->leftjoin('p.profile','profile')
        ->addSelect('profile')
        ->setFirstResult($offset)
        // show the limited users on one page
        ->setMaxResults($PerPages)
        ->getQuery()
        ->getResult();

        //calculate the total Number of Pages
        $totalPages=(int)ceil($pagination/$PerPages);
        
       return $this->render('show/user.html.twig',[
        'users'=>$users,
        'currentPage'=>$page,
        'totalPages'=>$totalPages
       ]);
       
    }
     //creating new User
    #[Route('/person/create',name:'create_user')]
    public function createNewUser(Request $request,UserPasswordHasherInterface $passwordHasher):Response{
      $person=new Person();
      $form=$this->createForm(UserFormType::class,$person);
      $form->handleRequest($request);
      //
      if($form->isSubmitted() &&$form->isValid()){
        //get the submitted form data
         $data=$form->getData();
         $password=$form->get('password')->getData();
         $hashedPassword=$passwordHasher->hashPassword($person,$password);
         $person->setPassword($hashedPassword);
         $this->em->persist($data);
         $this->em->flush();
         return $this->redirectToRoute('show_person');
      }
       return $this->render('create/form.html.twig',[
       'form'=>$form->createView()
      ]);
    }
    //route to edit the user 
    #[Route('/person/edit/{id}',name:'edit_user')]
    public function editUser(Request $request,$id,UserPasswordHasherInterface $passwordhasher):Response{
        $existingUser=$this->userRepository->createQueryBuilder('p')
        ->where('p.id=:id')
        ->setParameter('id',$id)
        ->getQuery()
        ->getOneOrNullResult();

         //check if the user 
        if(!$existingUser){
        throw new NotFoundHttpException('user not found!');
        }
        $form=$this->createForm(UserFormType::class,$existingUser);
        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid()){
            $password=$form->get('password')->getData();
            if($password){
            $hashedpassword=$passwordhasher->hashPassword($existingUser,$password);
            $existingUser->setPassword($hashedpassword);
            }
    
            $this->em->flush();
            return $this->redirectToRoute('show_person');
        }
        return $this->render('user/form.html.twig',[
          'form'=>$form->createView(),
          'user'=>$existingUser
        ]);
    }
    //show single user by id
    #[Route('/person/{id}',name:'single_user',requirements: ['id' => '\d+'])]
    public function showSingleUser( $id):Response{
        $user=$this->userRepository->createQueryBuilder('p')
        ->where('p.id=:id')
        ->setParameter('id',$id)
        ->getQuery()
        ->getOneOrNullResult();

        //if user does not exists
        if(!$user){
        throw new NotFoundHttpException('user is not found');
        }
        return $this->render('single/show.html.twig',[
            'user'=>$user
        ]);

    }
    //deleting user
    #[Route('/person/delete/{id}',name:'delete_user')]
    public function deletePerson(int $id):Response{
      $existingUser=$this->userRepository->createQueryBuilder('p')
      ->where('p.id=:id')
      ->setParameter('id',$id)
      ->getQuery()
      ->getOneOrNullResult();
      //check if the user exists or not in the database
      if(!$existingUser){
         throw new NotFoundHttpException('User does not exists');
      
        }
         $this->em->remove($existingUser);
         $this->em->flush();
         //redirect after deleting the user
         return $this->redirectToRoute('show_person');

    }
    //change password

    #[Route('/password/change/{id}',name:'password_change')]
    public function changePassword(int $id,Request $request,UserPasswordHasherInterface $passwordHasher):Response{
      $existingPassword=$this->userRepository->createQueryBuilder('p')
      ->where('p.id=:id')
      ->setParameter('id',$id)
      ->getQuery()
      ->getOneOrNullResult();
        
      //check if the password exists or not in the database
      if(!$existingPassword){
         throw new NotFoundHttpException('Password not found!');
      }
      $form=$this->createForm(UserFormType::class,$existingPassword);
      $form->handleRequest($request);
      if($form->isSubmitted() && $form->isValid()){
        $password=$form->get('password')->getData();
        $hashedPassword=$passwordHasher->hashPassword($existingPassword,$password);
        $existingPassword->setPassword($hashedPassword);
        $this->em->flush();
        return $this->redirectToRoute('show_person');
      }
      return $this->render('password/form.html.twig',[
        'form'=>$form->createView(),
        'user'=>$existingPassword
      ]);

    }
}
?>