<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Models\Profile;
use App\Models\Skill;
use App\Models\Project;
use App\Models\Experience;
use App\Models\Achievement;
use App\Models\SocialLink;

class HomeController extends Controller
{
    public function index(): void
    {
        // Admin diarahkan ke workspace editor.
        if (Auth::check()) {
            $this->view('admin/editor', [
                'title' => 'Visual Editor | NOOR',
                'admin' => Auth::user(),
                'csrfToken' => Csrf::token(),
            ], 'editor');

            return;
        }

        // Visitor mendapatkan website normal.
        $this->renderPublicWebsite();
    }

    public function preview(): void
    {
        // Preview hanya bisa diakses admin.
        if (!Auth::check()) {
            header('Location: /admin/login');
            exit;
        }

        $this->renderPublicWebsite();
    }

    private function renderPublicWebsite(): void
    {
        $data = [
            'title' => 'NOOR | Software Development',

            'profile' => (new Profile())->getProfile(),
            'skills' => (new Skill())->getAll(),
            'projects' => (new Project())->getPublished(),
            'experiences' => (new Experience())->getAll(),
            'achievements' => (new Achievement())->getAll(),
            'socialLinks' => (new SocialLink())->getVisible(),

            'isAdmin' => Auth::check(),
            'csrfToken' => Csrf::token(),
        ];

        $this->view('public/index', $data, 'app');
    }
}
