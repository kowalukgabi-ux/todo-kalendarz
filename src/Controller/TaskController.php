<?php

namespace App\Controller;

use App\Entity\Task;
use App\Form\TaskType;
use App\Repository\TaskRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class TaskController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $em,
        private TaskRepository $taskRepo,
    ) {}

    #[Route('/', name: 'app_dashboard')]
    public function dashboard(): Response
    {
        $counts = $this->taskRepo->countByStatus();
        $overdue = $this->taskRepo->findOverdue();
        $upcoming = $this->taskRepo->findUpcoming(7);

        return $this->render('task/dashboard.html.twig', [
            'counts' => $counts,
            'overdue' => $overdue,
            'upcoming' => $upcoming,
        ]);
    }

    #[Route('/tasks', name: 'app_task_list')]
    public function list(Request $request): Response
    {
        $status = $request->query->get('status');
        $priority = $request->query->get('priority');
        $search = $request->query->get('search');

        $tasks = $this->taskRepo->findFiltered($status, $priority, $search);

        return $this->render('task/list.html.twig', [
            'tasks' => $tasks,
            'currentStatus' => $status,
            'currentPriority' => $priority,
            'search' => $search,
        ]);
    }

    #[Route('/tasks/new', name: 'app_task_new')]
    public function new(Request $request): Response
    {
        $task = new Task();

        // Pre-fill date if passed via query param
        if ($date = $request->query->get('date')) {
            try {
                $task->setDueDate(new \DateTime($date));
            } catch (\Exception) {}
        }

        $form = $this->createForm(TaskType::class, $task);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->em->persist($task);
            $this->em->flush();

            $this->addFlash('success', 'Zadanie zostało dodane!');
            return $this->redirectToRoute('app_task_list');
        }

        return $this->render('task/form.html.twig', [
            'form' => $form,
            'task' => $task,
            'isEdit' => false,
        ]);
    }

    #[Route('/tasks/{id}/edit', name: 'app_task_edit')]
    public function edit(Task $task, Request $request): Response
    {
        $form = $this->createForm(TaskType::class, $task);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->em->flush();

            $this->addFlash('success', 'Zadanie zostało zaktualizowane!');
            return $this->redirectToRoute('app_task_list');
        }

        return $this->render('task/form.html.twig', [
            'form' => $form,
            'task' => $task,
            'isEdit' => true,
        ]);
    }

    #[Route('/tasks/{id}/delete', name: 'app_task_delete', methods: ['POST'])]
    public function delete(Task $task, Request $request): Response
    {
        if ($this->isCsrfTokenValid('delete-' . $task->getId(), $request->request->get('_token'))) {
            $this->em->remove($task);
            $this->em->flush();
            $this->addFlash('success', 'Zadanie zostało usunięte.');
        }

        return $this->redirectToRoute('app_task_list');
    }

    #[Route('/tasks/{id}/toggle', name: 'app_task_toggle', methods: ['POST'])]
    public function toggle(Task $task): JsonResponse
    {
        if ($task->getStatus() === Task::STATUS_DONE) {
            $task->setStatus(Task::STATUS_TODO);
        } else {
            $task->setStatus(Task::STATUS_DONE);
        }

        $this->em->flush();

        return new JsonResponse([
            'status' => $task->getStatus(),
            'isDone' => $task->isDone(),
        ]);
    }

    #[Route('/calendar/{year}/{month}', name: 'app_calendar', defaults: ['year' => null, 'month' => null])]
    public function calendar(?int $year, ?int $month): Response
    {
        $now = new \DateTime();
        $year = $year ?? (int) $now->format('Y');
        $month = $month ?? (int) $now->format('n');

        // Clamp month
        if ($month < 1) { $month = 12; $year--; }
        if ($month > 12) { $month = 1; $year++; }

        $tasks = $this->taskRepo->findByMonth($year, $month);

        // Group tasks by day
        $tasksByDay = [];
        foreach ($tasks as $task) {
            $day = (int) $task->getDueDate()->format('j');
            $tasksByDay[$day][] = $task;
        }

        // Previous/Next month
        $prevMonth = $month - 1;
        $prevYear = $year;
        if ($prevMonth < 1) { $prevMonth = 12; $prevYear--; }

        $nextMonth = $month + 1;
        $nextYear = $year;
        if ($nextMonth > 12) { $nextMonth = 1; $nextYear++; }

        return $this->render('task/calendar.html.twig', [
            'year' => $year,
            'month' => $month,
            'tasksByDay' => $tasksByDay,
            'prevYear' => $prevYear,
            'prevMonth' => $prevMonth,
            'nextYear' => $nextYear,
            'nextMonth' => $nextMonth,
            'today' => (int) $now->format('j'),
            'todayMonth' => (int) $now->format('n'),
            'todayYear' => (int) $now->format('Y'),
        ]);
    }
}
