<?php

require_once __DIR__ . '/../Repository/ContactRepository.php';
require_once __DIR__ . '/../Services/Validators/ContactValidator.php';

class ContactService
{
    private $contactRepository;

    public function __construct()
    {
        $this->contactRepository = new ContactRepository();
    }

    public function getAll()
    {
        $contact = $this->contactRepository->getAll();
        return $contact;
    }

    public function create($data)
    {
        $error = ContactValidator::validate($data);
        if (!empty($error)) {
            throw new Exception(implode(", ", $error));
        }

        $contact = $this->contactRepository->create($data);
        if (!$contact) {
            throw new Exception("Failed to create contact");
        } else {
            return ["message" => "Contact created successfully"];
        }
    }

    public function update($id, $data)
    {
        $error = ContactValidator::validate($data);
        if (!empty($error)) {
            throw new Exception(implode(", ", $error));
        }

        $contact = $this->contactRepository->update($id, $data);
        if (!$contact) {
            throw new Exception("Failed to update contact");
        } else {
            return ["message" => "Contact update successfully"];
        }
    }

    public function delete($id)
    {
        $contact = $this->contactRepository->delete($id);
        return $contact;
    }

    public function getById($id)
    {
        $contact = $this->contactRepository->getById($id);
        if (!$contact) {
            throw new Exception("Contact not found");
        }
        return $contact;
    }
}
