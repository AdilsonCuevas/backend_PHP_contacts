<?php
require_once './Services/ContactService.php';
require_once './Controllers/utils/response.php';

class ContactController
{
    private $contactService;

    public function __construct()
    {
        $this->contactService = new ContactService();
    }

    public function index()
    {
        try {
            $contacts = $this->contactService->getAll();
            Response::json($contacts);
        } catch (Exception $e) {
            Response::json(['error' => $e->getMessage()], 500);
        }
    }

    public function create()
    {
        $data = json_decode(file_get_contents('php://input'), true);
        try {
            $newContact = $this->contactService->create($data);
            Response::json($newContact, 201);
        } catch (Exception $e) {
            Response::json(['error' => $e->getMessage()], 500);
        }
    }

    public function update($id)
    {
        $data = json_decode(file_get_contents('php://input'), true);
        try {
            $updatedContact = $this->contactService->update($id, $data);
            Response::json($updatedContact, 201);
        } catch (Exception $e) {
            Response::json(['error' => $e->getMessage()], 500);
        }
    }

    public function delete($id)
    {
        try {
            $this->contactService->delete($id);
            Response::json(['message' => 'Contact deleted successfully']);
        } catch (Exception $e) {
            Response::json(['error' => $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        try {
            $contact = $this->contactService->getById($id);
            Response::json($contact);
        } catch (Exception $e) {
            Response::json(['error' => $e->getMessage()], 500);
        }
    }
}
