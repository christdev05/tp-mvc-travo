<?php

class ProjectController extends Controller {

    private Project $projectModel;
    private Media $mediaModel;
    private ProjectMember $projectMemberModel;
    private DecisionLog $decisionLogModel;
    private User $userModel;

    public function __construct()
    {
        $this->projectModel = new Project();
        $this->mediaModel = new Media();
        $this->projectMemberModel = new ProjectMember();
        $this->decisionLogModel = new DecisionLog();
        $this->userModel = new User();
    }

    public function index() {
        $userId = $this->requireAuth();
        $projects = $this->projectModel->getAllByUserId($userId);

        $this->view('projects/index', ['projects' => $projects]);
    }

    public function show($id): void
    {   
        $userId = $this->requireAuth();
        $project = $this->projectModel->getByIdForUser($id, $userId);

        if (!$project) {
            $this->notFound();
        }

        $photos = $this->mediaModel->getByEntity('project', (int) $id, 'photo');
        $documents = $this->mediaModel->getByEntity('project', (int) $id, 'document');
        $members = $this->projectMemberModel->getMembersByProjectId((int) $id);
        $recentActions = $this->decisionLogModel->getRecentByProjectId((int) $id, 12);
        $isOwner = (int) $project['user_id'] === $userId;
        $ownerUser = $this->userModel->findById((int) $project['user_id']);

        $this->view('projects/show', [
            'project' => $project,
            'photos' => $photos,
            'documents' => $documents,
            'members' => $members,
            'recentActions' => $recentActions,
            'isOwner' => $isOwner,
            'ownerUser' => $ownerUser,
        ]);
    }

    public function create(): void
    {   
        $userId = $this->requireAuth();
        $this->view('projects/create');
    }

    function store(): void{

        $userId = $this->requireAuth();
        $validator = Validator::make($_POST, [
            'title' => 'required|max:255',
            'status' => 'required|in:En cours,Terminé,En attente',
            'description' => 'required',
            'progress' => 'required|integer|between:0,100'
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors();
            Notification::setFlash('error', implode('<br>', $errors));
            $this->redirect('/projects/create');
        }

        $title = trim($_POST['title'] ?? '');
        $status = trim($_POST['status'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $progress = (int) ($_POST['progress'] ?? 0);

        if(!$this->projectModel->create([
            'title' => $title,
            'status' => $status,
            'description' => $description,
            'progress' => $progress,
            'user_id' => $userId
        ])) {
            Notification::setFlash('error', 'Une erreur est survenue lors de la création du projet.');
            $this->redirect('/projects/create');
        }

        Notification::setFlash('success', 'Projet créé avec succès.');
        $this->redirect('/projects');
        exit;
    }

    public function edit($id): void
    {   
        $userId = $this->requireAuth();
        $project = $this->projectModel->getByIdForUser((int) $id, $userId);

        if (!$project) {
            $this->notFound();
        }

        if ((int) $project['user_id'] !== $userId) {
            Notification::setFlash('error', 'Seul le createur peut modifier ce chantier.');
            $this->redirect('/projects/' . (int) $id);
        }

        $this->view('projects/edit', ['project' => $project]);
    }

    public function update($id): void
    {
        $userId = $this->requireAuth();
        $project = $this->projectModel->getByIdForUser((int) $id, $userId);

        if (!$project) {
            $this->notFound();
        }

        if ((int) $project['user_id'] !== $userId) {
            Notification::setFlash('error', 'Seul le createur peut modifier ce chantier.');
            $this->redirect('/projects/' . (int) $id);
        }

        $title = trim($_POST['title'] ?? '');
        $status = trim($_POST['status'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $progress = (int) ($_POST['progress'] ?? 0);

        $validator = Validator::make($_POST, [
            'title' => 'required|max:255',
            'status' => 'required|in:En cours,Terminé,En attente',
            'description' => 'required',
            'progress' => 'required|integer|between:0,100'
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors();
            Notification::setFlash('error', implode('<br>', $errors));
            $this->redirect('/projects/edit/' . (int) $id);
            exit;
        }

        $this->projectModel->update((int) $id, [
            'title' => $title,
            'status' => $status,
            'description' => $description,
            'progress' => $progress
        ]);

        Notification::setFlash('success', 'Projet mis à jour avec succès.');
        $this->redirect('/projects/' . (int) $id);
    }

    public function destroy($id): void
    {
        $userId = $this->requireAuth();
        $project = $this->projectModel->getByIdForUser((int) $id, $userId);

        if (!$project) {
            $this->notFound();
        }

        if ((int) $project['user_id'] !== $userId) {
            Notification::setFlash('error', 'Seul le createur peut supprimer ce chantier.');
            $this->redirect('/projects/' . (int) $id);
        }

        $this->projectModel->delete((int) $id);

        Notification::setFlash('success', 'Projet supprimé avec succès.');
        $this->redirect('/projects');
    }
}