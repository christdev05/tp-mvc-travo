<?php

class ProjectMemberController extends Controller
{
    private Project $projectModel;
    private User $userModel;
    private ProjectMember $projectMemberModel;

    public function __construct()
    {
        $this->projectModel = new Project();
        $this->userModel = new User();
        $this->projectMemberModel = new ProjectMember();
    }

    public function store($projectId): void
    {
        $userId = $this->requireAuth();
        $project = $this->projectModel->getById((int) $projectId);

        if (!$project) {
            $this->notFound();
        }

        if ((int) $project['user_id'] !== $userId) {
            Notification::setFlash('error', 'Seul le createur du chantier peut gerer les membres.');
            $this->redirect('/projects/' . (int) $projectId);
        }

        $email = trim($_POST['email'] ?? '');
        $memberRole = trim($_POST['member_role'] ?? 'member');
        $allowedRoles = ['member', 'validator', 'manager'];

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Notification::setFlash('error', 'Veuillez saisir un email valide.');
            $this->redirect('/projects/' . (int) $projectId);
        }

        if (!in_array($memberRole, $allowedRoles, true)) {
            Notification::setFlash('error', 'Role de membre invalide.');
            $this->redirect('/projects/' . (int) $projectId);
        }

        $member = $this->userModel->findByEmail($email);
        if (!$member) {
            Notification::setFlash('error', 'Aucun utilisateur trouve avec cet email.');
            $this->redirect('/projects/' . (int) $projectId);
        }

        if ((int) $member['id'] === (int) $project['user_id']) {
            Notification::setFlash('error', 'Le createur est deja proprietaire du chantier.');
            $this->redirect('/projects/' . (int) $projectId);
        }

        if ($this->projectMemberModel->isMember((int) $projectId, (int) $member['id'])) {
            $this->projectMemberModel->updateMemberRole((int) $projectId, (int) $member['id'], $memberRole);
            Notification::setFlash('success', 'Role du membre mis a jour.');
            $this->redirect('/projects/' . (int) $projectId);
        }

        $this->projectMemberModel->addMember((int) $projectId, (int) $member['id'], $memberRole);
        Notification::setFlash('success', 'Membre ajoute au chantier.');
        $this->redirect('/projects/' . (int) $projectId);
    }

    public function destroy($projectId, $memberUserId): void
    {
        $userId = $this->requireAuth();
        $project = $this->projectModel->getById((int) $projectId);

        if (!$project) {
            $this->notFound();
        }

        if ((int) $project['user_id'] !== $userId) {
            Notification::setFlash('error', 'Seul le createur du chantier peut gerer les membres.');
            $this->redirect('/projects/' . (int) $projectId);
        }

        $this->projectMemberModel->removeMember((int) $projectId, (int) $memberUserId);
        Notification::setFlash('success', 'Membre retire du chantier.');
        $this->redirect('/projects/' . (int) $projectId);
    }
}
