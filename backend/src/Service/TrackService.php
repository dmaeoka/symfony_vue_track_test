<?php

namespace App\Service;

use App\Entity\Track;
use App\Repository\TrackRepository;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;

class TrackService
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly TrackRepository $trackRepository,
        private readonly PaginatorInterface $paginator
    ) {
    }

    public function getPaginatedTracks(int $page, int $limit): array
    {
        $query = $this->trackRepository
            ->createQueryBuilder('t')
            ->orderBy('t.id', 'DESC')
            ->getQuery();

        $pagination = $this->paginator->paginate($query, $page, $limit);

        return [
            'items' => $pagination->getItems(),
            'pagination' => [
                'current_page' => $pagination->getCurrentPageNumber(),
                'total_items' => $pagination->getTotalItemCount(),
                'items_per_page' => $pagination->getItemNumberPerPage(),
                'total_pages' => ceil($pagination->getTotalItemCount() / $pagination->getItemNumberPerPage()),
            ]
        ];
    }

    public function save(Track $track): void
    {
        $this->em->persist($track);
        $this->em->flush();
    }

    public function delete(Track $track): void
    {
        $this->em->remove($track);
        $this->em->flush();
    }
}
