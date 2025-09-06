<?php
declare(strict_types=1);

namespace App\Controller;

use App\Entity\Mark;
use App\Entity\Student;
use App\Service\StudentService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class StudentController extends AbstractController
{
    public function __construct(
        private readonly StudentService $studentService
    ) {}

    #[Route('/student', name: 'student', methods: ['GET'])]
    public function getView(): Response
    {
        return $this->render('newStudent.html.twig');
    }

    #[Route('/student', name: 'new_student', methods: ['POST'])]
    public function createStudent(Request $request): Response
    {
        $this->studentService->createStudent(
            $request->request->get('name'),
            $request->request->get('surname'),
            $request->request->get('patronymic')
        );

        return $this->redirectToRoute('table');
    }

    #[Route('/', name: 'table', methods: ['GET'])]
    public function getTable(): Response
    {
        $students = $this->studentService->getAllStudents();

        return $this->render('table.html.twig', [
            'students' => $students,
        ]);
    }

    #[Route('/mark/{id}', name: 'edit', methods: ['POST'])]
    public function editStudent(Request $request, Student $student): Response
    {
        $mark = (int)$request->request->get('mark');
        $this->studentService->addMark($student, $mark);

        return $this->redirectToRoute('table');
    }

    #[Route('/mark/delete/{id}', name: 'delete_mark', methods: ['POST'])]
    public function deleteMark(Mark $mark): Response
    {
        $this->studentService->deleteMark($mark);

        return $this->redirectToRoute('table');
    }
}
