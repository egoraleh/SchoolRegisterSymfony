<?php
declare(strict_types=1);

namespace App\Service;

use App\Entity\Mark;
use App\Entity\Student;
use App\Repository\StudentRepository;
use Doctrine\ORM\EntityManagerInterface;

readonly class StudentService
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private StudentRepository      $studentRepository,
    ) {}

    public function createStudent(string $name, string $surname, ?string $patronymic): Student
    {
        $student = new Student();
        $student->setName($name);
        $student->setSurname($surname);
        if ($patronymic !== '') {
            $student->setPatronymic($patronymic);
        }

        $this->entityManager->persist($student);
        $this->entityManager->flush();

        return $student;
    }

    public function getAllStudents(): array
    {
        return $this->studentRepository->findAll();
    }

    public function addMark(Student $student, int $value): Mark
    {
        $mark = new Mark();
        $mark->setValue($value);
        $mark->setStudent($student);

        $this->entityManager->persist($mark);
        $this->entityManager->flush();

        return $mark;
    }

    public function deleteMark(Mark $mark): void
    {
        $this->entityManager->remove($mark);
        $this->entityManager->flush();
    }
}
