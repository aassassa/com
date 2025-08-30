<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Contact;
use App\Models\Conversation;

final class ContactsController extends Controller
{
    public function index(): void
    {
        $contacts = (new Contact())->all();
        $this->view('contacts/index', compact('contacts'));
    }

    public function create(): void
    {
        $this->view('contacts/create');
    }

    public function store(): void
    {
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        if ($name === '' || $phone === '') {
            $this->view('contacts/create', ['error' => 'Nom et téléphone requis']);
            return;
        }
        $contactModel = new Contact();
        $id = $contactModel->create($name, $phone);
        // Crée une conversation par défaut
        (new Conversation())->create($id, 'Conversation');
        $this->redirect('/contacts');
    }

    public function show(): void
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id <= 0) {
            $this->redirect('/contacts');
            return;
        }
        $contact = (new Contact())->find($id);
        if (!$contact) { $this->redirect('/contacts'); return; }
        $conversations = (new Conversation())->forContact($id);
        $this->view('contacts/show', compact('contact', 'conversations'));
    }
}


