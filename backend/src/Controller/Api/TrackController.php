<?php

namespace App\Controller\Api;

use App\Entity\Track;
use App\Form\TrackType;
use App\Repository\TrackRepository;
use App\Service\TrackService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;

#[Route('/api/tracks')]
class TrackController extends AbstractController
{
    public function __construct(
        private readonly TrackService $trackService,
        private readonly TrackRepository $trackRepository
    ) {
    }

    #[Route('', methods: ['GET'])]
    public function list(Request $request): JsonResponse
    {
        $page = $request->query->getInt('page', 1);
        $limit = $request->query->getInt('limit', 5);
        $paginatedData = $this->trackService->getPaginatedTracks($page, $limit);

        return $this->json(['data' => $paginatedData]);
    }

    #[Route('', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $track = new Track();
        $form = $this->createForm(TrackType::class, $track);
        $form->submit(json_decode($request->getContent(), true));

        if (!$form->isValid()) {
            return $this->json(['errors' => $this->getFormErrors($form)], Response::HTTP_BAD_REQUEST);
        }

        $this->trackService->save($track);

        return $this->json(['data' => $track], Response::HTTP_CREATED);
    }

    #[Route('/{id}', methods: ['PUT'])]
    public function update(Request $request, int $id): JsonResponse
    {
        $track = $this->trackRepository->find($id);
        if (!$track) {
            return $this->json(['error' => 'Track not found'], Response::HTTP_NOT_FOUND);
        }

        $form = $this->createForm(TrackType::class, $track);
        $form->submit(json_decode($request->getContent(), true));

        if (!$form->isValid()) {
            return $this->json(['errors' => $this->getFormErrors($form)], Response::HTTP_BAD_REQUEST);
        }

        $this->trackService->save($track);

        return $this->json(['data' => $track], Response::HTTP_OK);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $track = $this->trackRepository->find($id);
        if (!$track) {
            return $this->json(['error' => 'Track not found'], Response::HTTP_NOT_FOUND);
        }

        $this->trackService->delete($track);

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $track = $this->trackRepository->find($id);
        if (!$track) {
            return $this->json(['error' => 'Track not found'], Response::HTTP_NOT_FOUND);
        }

        return $this->json(['data' => $track]);
    }

    private function getFormErrors($form): array
    {
        $errors = [];
        foreach ($form->getErrors(true) as $error) {
            $field = $error->getOrigin()?->getName() ?? 'form';
            if (!isset($errors[$field])) {
                $errors[$field] = $error->getMessage();
            }
        }
        return $errors;
    }
}
