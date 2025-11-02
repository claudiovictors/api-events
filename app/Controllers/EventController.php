<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Categorie;
use App\Models\User;
use App\Models\Event;
use Slenix\Http\Message\Request;
use Slenix\Http\Message\Response;

class EventController
{

    /**
     * Lista todos os eventos publicados com relacionamentos
     * 
     * Endpoint - GET /api/events
     * 
     * @param \Slenix\Http\Message\Request $request
     * @param \Slenix\Http\Message\Response $response
     */
    public function index(Request $request, Response $response)
    {
        $events = Event::with(['user:id,full_name,email', 'category:id,name'])->get();

        if (empty($events)) {
            return $response->status(200)->json([
                'status' => 'warning',
                'message' => 'No events found.'
            ]);
        }

        $eventsArray = array_map(fn($event) => $event->toArray(), $events);

        return $response->json([
            'status' => 'success',
            'count' => count($events),
            'events' => $eventsArray
        ]);

    }

    /**
     * Cria um novo evento para usuário autenticado
     * 
     * Endpoint - POST /api/event
     * 
     * @param \Slenix\Http\Message\Request $request
     * @param \Slenix\Http\Message\Response $response
     */
    public function store(Request $request, Response $response)
    {
        $data = $request->getParsedBody();
        $payload = $request->getAttribute('jwt_payload');

        $requiredFields = ['title', 'description', 'location', 'image', 'start_date', 'end_date'];
        foreach ($requiredFields as $field) {
            if (!isset($data[$field])) {
                return $response->status(400)->json([
                    "status" => "warning",
                    "message" => "Field '{$field}' is required."
                ]);
            }
        }

        $user_id = (int) $payload["user_id"];
        $title = sanetize($data["title"]);
        $description = sanetize($data["description"]);
        $location = sanetize($data["location"]);
        $image = sanetize($data["image"]);
        $start_date = sanetize($data["start_date"]);
        $end_date = sanetize($data["end_date"]);
        $category_id = isset($data["category_id"]) ? (int) $data["category_id"] : null;

        if (empty($title) || empty($description) || empty($location) || empty($image) || empty($start_date) || empty($end_date)) {
            return $response->status(400)->json([
                "status" => "error",
                "message" => "Please fill in all required fields."
            ]);
        }

        $user = User::find($user_id);

        if (!$user) {
            return $response->status(404)->json([
                'status' => 'error',
                'message' => 'User not found.'
            ]);
        }

        if ($category_id) {
            $category = Categorie::find($category_id);
            if (!$category) {
                return $response->status(404)->json([
                    'status' => 'error',
                    'message' => 'Category not found.'
                ]);
            }
        }

        if (strtotime($start_date) > strtotime($end_date)) {
            return $response->status(400)->json([
                "status" => "error",
                "message" => "End date must be after start date."
            ]);
        }

        try {
            $createdEvent = Event::create([
                "user_id" => $user_id,
                "category_id" => $category_id,
                "title" => $title,
                "description" => $description,
                "location" => $location,
                "image" => $image,
                "start_date" => $start_date,
                "end_date" => $end_date,
            ]);

            return $response->status(201)->json([
                "status" => "success",
                "message" => "Event created successfully!",
                "event" => $createdEvent->toArray()
            ]);
        } catch (\Exception $e) {
            return $response->status(500)->json([
                "status" => "error",
                "message" => "Failed to create event.",
                "error" => $e->getMessage()
            ]);
        }
    }

    /**
     * Mostra um evento específico com relacionamentos
     * 
     * Endpoint - GET /api/event/{event_id}
     * 
     * @param \Slenix\Http\Message\Request $request
     * @param \Slenix\Http\Message\Response $response
     * @param array $params
     */
    public function show(Request $request, Response $response, array $params)
    {
        $id = $params['event_id'];

        $event = Event::with(['user:id,full_name,email', 'category:id,name'])
            ->where('id', $id)
            ->first();

        if (!$event) {
            return $response->status(404)->json([
                'status' => 'error',
                'message' => 'Event not found.'
            ]);
        }

        return $response->status(200)->json([
            'status' => 'success',
            'event' => $event->toArray()
        ]);
    }

    /**
     * Atualiza um evento
     * 
     * Endpoint - PUT /api/event/{event_id}
     * 
     * @param \Slenix\Http\Message\Request $request
     * @param \Slenix\Http\Message\Response $response
     * @param array $params
     */
    public function update(Request $request, Response $response, array $params)
    {
        $id = $params['event_id'];
        $event = Event::find($id);

        if (!$event) {
            return $response->status(404)->json([
                'status' => 'error',
                'message' => 'Event not found.'
            ]);
        }

        $data = $request->getParsedBody();
        $payload = $request->getAttribute('jwt_payload');

        if ($event->user_id !== (int) $payload['user_id']) {
            return $response->status(403)->json([
                'status' => 'error',
                'message' => 'You do not have permission to update this event.'
            ]);
        }

        $fieldsToUpdate = ['title', 'description', 'location', 'image', 'start_date', 'end_date', 'category_id'];
        foreach ($fieldsToUpdate as $field) {
            if (isset($data[$field])) {
                $event->$field = sanetize($data[$field]);
            }
        }

        $modifiedData = $event->getDirty();

        if (empty($modifiedData)) {
            return $response->status(200)->json([
                'status' => 'info',
                'message' => 'No changes detected.'
            ]);
        }

        if ($event->update()) {
            return $response->status(200)->json([
                'status' => 'success',
                'message' => 'Event updated successfully!',
                'updated_fields' => $modifiedData,
                'event' => $event->toArray()
            ]);
        }

        return $response->status(500)->json([
            'status' => 'error',
            'message' => 'Failed to update event.'
        ]);
    }

    /**
     * Deleta um evento
     * 
     * Endpoint - DELETE /api/event/{event_id}
     * 
     * @param \Slenix\Http\Message\Request $request
     * @param \Slenix\Http\Message\Response $response
     * @param array $params
     */
    public function destroy(Request $request, Response $response, array $params)
    {
        $id = $params['event_id'];
        $event = Event::find($id);

        if (!$event) {
            return $response->status(404)->json([
                'status' => 'error',
                'message' => 'Event not found.'
            ]);
        }

        $payload = $request->getAttribute('jwt_payload');

        if ($event->user_id !== (int) $payload['user_id']) {
            return $response->status(403)->json([
                'status' => 'error',
                'message' => 'You do not have permission to delete this event.'
            ]);
        }

        if ($event->delete()) {
            return $response->status(200)->json([
                'status' => 'success',
                'message' => 'Event deleted successfully!'
            ]);
        }

        return $response->status(500)->json([
            'status' => 'error',
            'message' => 'Failed to delete event.'
        ]);
    }

    public function search(Request $request, Response $response)
    {
        $data = $request->queryParams();

        if (!isset($data['query'])) {
            return $response->status(400)->json([
                'status' => 'error',
                'message' => 'Please provide the "query" parameter.'
            ]);
        }

        $query = trim($data['query']);

        if (empty($query)) {
            return $response->status(400)->json([
                'status' => 'error',
                'message' => 'The "query" field cannot be empty.'
            ]);
        }

        try {
            $events = Event::with(['user:id,full_name,email', 'category:id,name'])
                ->where('title', 'LIKE', "%{$query}%")
                ->orWhere('description', 'LIKE', "%{$query}%")
                ->orWhere('location', 'LIKE', "%{$query}%")
                ->get();

            if (empty($events)) {
                return $response->status(200)->json([
                    'status' => 'warning',
                    'message' => 'No events found for your search.'
                ]);
            }

            $eventsArray = array_map(fn($event) => $event->toArray(), $events);

            return $response->status(200)->json([
                'status' => 'success',
                'count' => count($events),
                'events' => $eventsArray
            ]);
        } catch (\Exception $e) {
            return $response->status(500)->json([
                'status' => 'error',
                'message' => 'An error occurred while searching for events.',
                'error' => $e->getMessage()
            ]);
        }
    }

}