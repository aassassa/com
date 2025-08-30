<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

final class UsersController extends Controller
{
    public function __construct()
    {
        // Vérifier que l'utilisateur est admin
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
            $this->redirect('/auth/login');
            return;
        }
    }
    
    public function index(): void
    {
        try {
            $userModel = new User();
            $users = $userModel->getAll();
            
            $this->view('users/index', ['users' => $users]);
        } catch (\Exception $e) {
            $this->view('users/index', ['users' => [], 'error' => 'Erreur lors du chargement des utilisateurs']);
        }
    }
    
    public function create(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $role = $_POST['role'] ?? 'agent';
            
            if (empty($name) || empty($email) || empty($password)) {
                $this->view('users/create', ['error' => 'Tous les champs sont requis']);
                return;
            }
            
            try {
                $userModel = new User();
                $userId = $userModel->create([
                    'name' => $name,
                    'email' => $email,
                    'password' => $password,
                    'role' => $role
                ]);
                
                if ($userId) {
                    $this->redirect('/users?success=created');
                } else {
                    $this->view('users/create', ['error' => 'Erreur lors de la création']);
                }
            } catch (\Exception $e) {
                $this->view('users/create', ['error' => 'Erreur lors de la création: ' . $e->getMessage()]);
            }
        } else {
            $this->view('users/create');
        }
    }
    
    public function edit(int $id): void
    {
        try {
            $userModel = new User();
            $user = $userModel->findById($id);
            
            if (!$user) {
                $this->redirect('/users?error=not_found');
                return;
            }
            
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $name = $_POST['name'] ?? '';
                $email = $_POST['email'] ?? '';
                $role = $_POST['role'] ?? 'agent';
                $isActive = isset($_POST['is_active']) ? 1 : 0;
                
                if (empty($name) || empty($email)) {
                    $this->view('users/edit', ['user' => $user, 'error' => 'Nom et email requis']);
                    return;
                }
                
                $success = $userModel->update($id, [
                    'name' => $name,
                    'email' => $email,
                    'role' => $role,
                    'is_active' => $isActive
                ]);
                
                if ($success) {
                    $this->redirect('/users?success=updated');
                } else {
                    $this->view('users/edit', ['user' => $user, 'error' => 'Erreur lors de la mise à jour']);
                }
            } else {
                $this->view('users/edit', ['user' => $user]);
            }
        } catch (\Exception $e) {
            $this->redirect('/users?error=error');
        }
    }
    
    public function delete(int $id): void
    {
        try {
            $userModel = new User();
            $success = $userModel->delete($id);
            
            if ($success) {
                $this->redirect('/users?success=deleted');
            } else {
                $this->redirect('/users?error=delete_failed');
            }
        } catch (\Exception $e) {
            $this->redirect('/users?error=error');
        }
    }
}
