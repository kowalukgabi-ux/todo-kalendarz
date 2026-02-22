<?php

namespace App\Repository;

use App\Entity\Task;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Task>
 */
class TaskRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Task::class);
    }

    /**
     * Get tasks for a specific month (for calendar view)
     */
    public function findByMonth(int $year, int $month): array
    {
        $start = new \DateTime("$year-$month-01");
        $end = (clone $start)->modify('last day of this month')->setTime(23, 59, 59);

        return $this->createQueryBuilder('t')
            ->where('t.dueDate >= :start')
            ->andWhere('t.dueDate <= :end')
            ->setParameter('start', $start)
            ->setParameter('end', $end)
            ->orderBy('t.dueDate', 'ASC')
            ->addOrderBy('t.priority', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Get tasks for a specific date
     */
    public function findByDate(\DateTimeInterface $date): array
    {
        return $this->createQueryBuilder('t')
            ->where('t.dueDate = :date')
            ->setParameter('date', $date->format('Y-m-d'))
            ->orderBy('t.priority', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Get all tasks with optional filters
     */
    public function findFiltered(?string $status = null, ?string $priority = null, ?string $search = null): array
    {
        $qb = $this->createQueryBuilder('t');

        if ($status) {
            $qb->andWhere('t.status = :status')->setParameter('status', $status);
        }

        if ($priority) {
            $qb->andWhere('t.priority = :priority')->setParameter('priority', $priority);
        }

        if ($search) {
            $qb->andWhere('t.title LIKE :search OR t.description LIKE :search')
               ->setParameter('search', "%$search%");
        }

        return $qb->orderBy('t.dueDate', 'ASC')
            ->addOrderBy('t.priority', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Get upcoming tasks (next 7 days)
     */
    public function findUpcoming(int $days = 7): array
    {
        $today = new \DateTime('today');
        $end = (clone $today)->modify("+$days days");

        return $this->createQueryBuilder('t')
            ->where('t.dueDate >= :today')
            ->andWhere('t.dueDate <= :end')
            ->andWhere('t.status != :done')
            ->setParameter('today', $today)
            ->setParameter('end', $end)
            ->setParameter('done', Task::STATUS_DONE)
            ->orderBy('t.dueDate', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Get overdue tasks
     */
    public function findOverdue(): array
    {
        return $this->createQueryBuilder('t')
            ->where('t.dueDate < :today')
            ->andWhere('t.status != :done')
            ->setParameter('today', new \DateTime('today'))
            ->setParameter('done', Task::STATUS_DONE)
            ->orderBy('t.dueDate', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Count tasks by status
     */
    public function countByStatus(): array
    {
        $result = $this->createQueryBuilder('t')
            ->select('t.status, COUNT(t.id) as cnt')
            ->groupBy('t.status')
            ->getQuery()
            ->getResult();

        $counts = ['todo' => 0, 'in_progress' => 0, 'done' => 0];
        foreach ($result as $row) {
            $counts[$row['status']] = (int) $row['cnt'];
        }
        return $counts;
    }
}
